<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\UserBlock;
use App\Support\Avatar;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Chat between a buyer and a store (conversations + messages + user_blocks).
 *
 *   one conversation per buyer + store (product_id = the listing it started from)
 *   participants = the buyer and the store owner; nobody else can read or post
 *   read = messages.read_at; blocking (user_blocks) stops messages in both directions
 *
 * Rows are in the shape the frontend chat components use (components/chat/inbox, messaging/messenger):
 * id, name, initials, tone, subtitle, subject, preview, date, unread, messages[{id, from: me|them, body, time}].
 */
class ChatService
{
    private const TONES = ['bg-blue-50 text-blue-700', 'bg-amber-50 text-amber-700', 'bg-rose-50 text-rose-700', 'bg-emerald-50 text-emerald-700', 'bg-violet-50 text-violet-700', 'bg-cyan-50 text-cyan-700'];

    /** Messages loaded per thread (newest N). */
    private const THREAD_LIMIT = 100;

    // ---------------------------------------------------------------- who can see what

    public static function isParticipant(User $user, Conversation $c): bool
    {
        return $c->buyer_id === $user->user_id || $c->store?->owner_user_id === $user->user_id;
    }

    /** The other person in the conversation (store owner for the buyer, buyer for the store). */
    public static function otherUser(User $user, Conversation $c): ?User
    {
        return $c->buyer_id === $user->user_id ? $c->store?->owner : $c->buyer;
    }

    public static function blockedBetween(int $a, int $b): bool
    {
        return UserBlock::where(fn ($q) => $q->where('blocker_id', $a)->where('blocked_id', $b))
            ->orWhere(fn ($q) => $q->where('blocker_id', $b)->where('blocked_id', $a))
            ->exists();
    }

    /** Users this user blocked (their conversations are hidden from the lists). */
    private static function blockedIds(User $user): array
    {
        return UserBlock::where('blocker_id', $user->user_id)->pluck('blocked_id')->all();
    }

    // ---------------------------------------------------------------- lists

    /** Store inbox (Seller Hub / Vendor Hub "Messages"): conversations with buyers of the user's store. */
    public static function storeInbox(User $user): array
    {
        $store = $user->store;
        if ($store === null) {
            return [];
        }

        return self::rows(Conversation::where('store_id', $store->store_id), $user);
    }

    /** Messenger dock: the user's conversations as a buyer, keyed "c{id}" (the dock's chat keys). */
    public static function buyerDock(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        return collect(self::rows(Conversation::where('buyer_id', $user->user_id), $user))
            ->keyBy(fn ($row) => 'c'.$row['id'])->all();
    }

    /**
     * Unified inbox (/messages): every conversation the user is in, as a buyer (with stores) AND as a
     * store owner (with buyers). Each row carries side = buying | selling for the All / Buying / Selling tabs,
     * like the single inbox of C2C marketplaces (Carousell, Facebook Marketplace) where one account both buys and sells.
     */
    public static function allInbox(User $user): array
    {
        $storeId = $user->store?->store_id;

        return self::rows(Conversation::where(function (Builder $q) use ($user, $storeId) {
            $q->where('buyer_id', $user->user_id);
            if ($storeId !== null) {
                $q->orWhere('store_id', $storeId);
            }
        }), $user);
    }

    /**
     * Messages tab of the header bell (on every page, so kept light: no thread bodies, three queries).
     * The newest $limit conversations (buying and selling) with their last message, plus how many
     * conversations in total have unread messages for the badge.
     *
     * @return array{rows: array<int, array<string, mixed>>, unread: int}
     */
    public static function recent(User $user, int $limit = 8): array
    {
        $storeId = $user->store?->store_id;
        $blocked = self::blockedIds($user);

        $conversations = Conversation::where(function (Builder $q) use ($user, $storeId) {
            $q->where('buyer_id', $user->user_id);
            if ($storeId !== null) {
                $q->orWhere('store_id', $storeId);
            }
        })
            ->with(['store.owner', 'store.vendorProfile', 'store.storeImages', 'buyer'])
            ->withMax('messages', 'message_id')
            ->get()
            ->reject(fn (Conversation $c) => in_array(self::otherUser($user, $c)?->user_id, $blocked, true))
            ->filter(fn (Conversation $c) => $c->messages_max_message_id !== null) // no empty chats in the bell
            ->sortByDesc('messages_max_message_id')
            ->values();

        $unreadIds = Message::whereIn('conversation_id', $conversations->pluck('conversation_id'))
            ->where('sender_id', '!=', $user->user_id)->whereNull('read_at')
            ->distinct()->pluck('conversation_id')->map(fn ($id) => (int) $id)->all();

        $shown = $conversations->take($limit);
        $last = Message::whereIn('message_id', $shown->pluck('messages_max_message_id'))->get()->keyBy('message_id');

        $rows = $shown->map(function (Conversation $c) use ($user, $last, $unreadIds) {
            $asBuyer = $c->buyer_id === $user->user_id;
            $name = $asBuyer ? $c->store->store_name : $c->buyer->name;
            $message = $last->get($c->messages_max_message_id);

            return [
                'id' => $c->conversation_id,
                'name' => $name,
                'initials' => Avatar::initials($name),
                'avatar' => $asBuyer ? Avatar::store($c->store) : Avatar::user($c->buyer),
                'tone' => self::TONES[$c->conversation_id % count(self::TONES)],
                'side' => $asBuyer ? 'buying' : 'selling',
                'preview' => $message ? (($message->sender_id === $user->user_id ? 'You: ' : '').mb_strimwidth($message->body, 0, 80, '...')) : '',
                'date' => self::when($message?->sent_at),
                'unread' => in_array($c->conversation_id, $unreadIds, true),
                'href' => route('messages.index', ['conversation' => $c->conversation_id]),
            ];
        })->all();

        return ['rows' => $rows, 'unread' => count($unreadIds)];
    }

    private static function rows(Builder $query, User $viewer): array
    {
        $blocked = self::blockedIds($viewer);

        return $query->with(['store.owner', 'store.vendorProfile', 'store.storeImages', 'buyer', 'product'])
            ->withMax('messages', 'message_id')
            ->get()
            ->reject(fn (Conversation $c) => in_array(self::otherUser($viewer, $c)?->user_id, $blocked, true))
            ->sortByDesc(fn (Conversation $c) => $c->messages_max_message_id ?? 0)
            ->map(fn (Conversation $c) => self::row($c, $viewer))
            ->values()->all();
    }

    public static function row(Conversation $c, User $viewer): array
    {
        $c->loadMissing(['store.owner', 'store.vendorProfile', 'store.storeImages', 'buyer', 'product']);
        $asBuyer = $c->buyer_id === $viewer->user_id;
        $name = $asBuyer ? $c->store->store_name : $c->buyer->name;

        $messages = $c->messages()->orderByDesc('message_id')->limit(self::THREAD_LIMIT)->get()->reverse()->values();
        $last = $messages->last();
        $unread = $messages->contains(fn (Message $m) => $m->sender_id !== $viewer->user_id && $m->read_at === null);
        $words = preg_split('/\s+/', trim($name)) ?: [''];

        return [
            'id' => $c->conversation_id,
            'conversationId' => $c->conversation_id,
            'storeId' => $c->store_id,
            // buying = I am the buyer (chat with a store); selling = I own the store (chat with a buyer).
            'side' => $asBuyer ? 'buying' : 'selling',
            // The other side's public page: the store for a buyer, the buyer's member profile for the store.
            'profileUrl' => $asBuyer
                ? ($c->store->vendorProfile ? route('vendor.show', $c->store_id) : route('profile.show', $c->store_id))
                : route('people.show', $c->buyer_id),
            'name' => $name,
            'initials' => mb_strtoupper(mb_substr($words[0], 0, 1).(isset($words[1]) ? mb_substr($words[1], 0, 1) : '')),
            // The other side's picture: the store's (vendor logo / owner photo) for a buyer, the buyer's photo for the store.
            'avatar' => $asBuyer ? Avatar::store($c->store) : Avatar::user($c->buyer),
            'tone' => self::TONES[$c->conversation_id % count(self::TONES)],
            'subtitle' => $asBuyer
                ? ($c->product ? 'Seller — '.$c->product->name : 'Seller')
                : ($c->product ? $c->product->name.' buyer' : 'Buyer'),
            'subject' => $c->product ? 'About: '.$c->product->name : 'General inquiry',
            'preview' => $last?->body ?? 'No messages yet',
            'date' => self::when($last?->sent_at ?? $c->created_at),
            'unread' => $unread,
            'messages' => $messages->map(fn (Message $m) => self::message($m, $viewer))->all(),
        ];
    }

    public static function message(Message $m, User $viewer): array
    {
        return [
            'id' => $m->message_id,
            'from' => $m->sender_id === $viewer->user_id ? 'me' : 'them',
            'body' => $m->body,
            // Clock time on every bubble; the day goes on the divider above the first message of each day.
            'time' => self::local($m->sent_at)?->format('g:i A') ?? '',
            'day' => self::day($m->sent_at),
        ];
    }

    /** A stored (UTC) time in the people's timezone (config gcfy.display_timezone), so "Today" and 9:14 AM are local. */
    private static function local(?CarbonInterface $at): ?CarbonInterface
    {
        return $at?->copy()->setTimezone((string) config('gcfy.display_timezone', 'Asia/Manila'));
    }

    /** Day divider label: "Today", "Yesterday", "Nov 27" (this year) or "Nov 27, 2025". */
    public static function day(?CarbonInterface $at): string
    {
        $at = self::local($at);
        if ($at === null) {
            return '';
        }

        return match (true) {
            $at->isToday() => 'Today',
            $at->isYesterday() => 'Yesterday',
            $at->isCurrentYear() => $at->format('M j'),
            default => $at->format('M j, Y'),
        };
    }

    /** "9:14 AM" today, "Yesterday", otherwise "Oct 24". */
    public static function when(?CarbonInterface $at): string
    {
        $at = self::local($at);
        if ($at === null) {
            return '';
        }

        return match (true) {
            $at->isToday() => $at->format('g:i A'),
            $at->isYesterday() => 'Yesterday',
            default => $at->format('M j'),
        };
    }

    // ---------------------------------------------------------------- actions

    /** "Message Seller": open the buyer's conversation with this store (created on first use). */
    public static function start(User $buyer, Store $store, ?int $productId = null): Conversation
    {
        if ($store->owner_user_id === $buyer->user_id) {
            throw ValidationException::withMessages(['store_id' => "This is your own store, so there's no one to message."]);
        }

        $product = $productId ? Product::where('store_id', $store->store_id)->find($productId) : null;

        $conversation = Conversation::firstOrCreate(
            ['buyer_id' => $buyer->user_id, 'store_id' => $store->store_id],
            ['product_id' => $product?->product_id],
        );

        // Asking about another listing of the same store: the thread now shows that listing.
        if ($product && $conversation->product_id !== $product->product_id) {
            $conversation->forceFill(['product_id' => $product->product_id])->save();
        }

        return $conversation;
    }

    /** "Contact Buyer" from Seller/Vendor Orders: open or create the store's conversation with that order's buyer. */
    public static function startWithBuyer(User $seller, Order $order): Conversation
    {
        $order->loadMissing(['store', 'buyer', 'items']);

        abort_unless($order->store?->owner_user_id === $seller->user_id, 403);
        abort_unless($order->buyer !== null, 404);

        $primaryProductId = $order->items->first()?->product_id;

        $conversation = Conversation::firstOrCreate(
            ['buyer_id' => $order->buyer_id, 'store_id' => $order->store_id],
            ['product_id' => $primaryProductId],
        );

        if ($primaryProductId !== null && $conversation->product_id === null) {
            $conversation->forceFill(['product_id' => $primaryProductId])->save();
        }

        return $conversation;
    }

    public static function send(User $sender, Conversation $c, string $body): Message
    {
        $other = self::otherUser($sender, $c);
        if ($other && self::blockedBetween($sender->user_id, $other->user_id)) {
            throw ValidationException::withMessages(['body' => "You can't message this person."]);
        }

        $body = self::clean($body);
        if ($body === '') {
            throw ValidationException::withMessages(['body' => 'Write a message first.']);
        }

        $message = Message::create([
            'conversation_id' => $c->conversation_id,
            'sender_id' => $sender->user_id,
            'body' => $body,
            'sent_at' => now(),
        ]);

        if ($other) {
            // The store owner opens the inbox with this thread selected; the buyer opens the floating chat dock.
            $link = $c->buyer_id === $sender->user_id
                ? route($other->user_type === 'vendor' ? 'vendor.messages' : 'seller.messages', ['conversation' => $c->conversation_id])
                : ($c->store->vendorProfile
                    ? route('vendor.show', ['id' => $c->store_id, 'open_chat' => $c->conversation_id])
                    : route('profile.show', ['id' => $c->store_id, 'open_chat' => $c->conversation_id]));
            NotificationService::notify($other->user_id, 'message', 'New message from '.($c->buyer_id === $sender->user_id ? $sender->name : $c->store->store_name),
                mb_strimwidth($message->body, 0, 120, '...'), $link);
        }

        return $message;
    }

    /**
     * Message text as stored: Windows line breaks become "\n", invisible control characters are removed
     * (emoji, accents and ñ are kept: the database is utf8mb4), at most one blank line in a row, trimmed.
     */
    public static function clean(string $body): string
    {
        $body = str_replace(["\r\n", "\r"], "\n", $body);
        $body = (string) preg_replace('/[\x{0000}-\x{0008}\x{000B}\x{000C}\x{000E}-\x{001F}\x{007F}]/u', '', $body);
        $body = (string) preg_replace('/\n{3,}/', "\n\n", $body);

        return trim($body);
    }

    /** Messages after $afterId (the open thread asks for new ones every few seconds). */
    public static function since(Conversation $c, User $viewer, int $afterId): Collection
    {
        return $c->messages()->where('message_id', '>', $afterId)->orderBy('message_id')->get()
            ->map(fn (Message $m) => self::message($m, $viewer));
    }

    public static function markRead(User $user, Conversation $c): void
    {
        $c->messages()->where('sender_id', '!=', $user->user_id)->whereNull('read_at')->update(['read_at' => now()]);
    }

    public static function markUnread(User $user, Conversation $c): void
    {
        $c->messages()->where('sender_id', '!=', $user->user_id)->orderByDesc('message_id')->limit(1)->update(['read_at' => null]);
    }

    public static function block(User $user, Conversation $c): void
    {
        $other = self::otherUser($user, $c);
        if ($other) {
            UserBlock::firstOrCreate(['blocker_id' => $user->user_id, 'blocked_id' => $other->user_id]);
        }
    }
}
