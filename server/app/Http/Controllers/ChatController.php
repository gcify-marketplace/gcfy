<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\Store;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Buyer <-> store chat (conversations, messages, user_blocks). Rules in App\Services\ChatService.
// Pages: /messages (unified inbox, buying + selling), Seller Hub / Vendor Hub "Messages" (store inbox)
// and the floating chat dock (buyer side).
class ChatController extends Controller
{
    /** Seller Hub "Messages" and Vendor Hub "Message Center" (same data, different layout). */
    public function inbox(Request $request): View
    {
        $conversations = ChatService::storeInbox($request->user());

        return view($request->routeIs('vendor.*') ? 'vendor.messages' : 'seller.messages', [
            'conversations' => $conversations,
            'totalConversations' => count($conversations),
        ]);
    }

    /**
     * GET /messages: one inbox for everything the user is in, tabs All / Buying / Selling.
     * A student who both buys and sells sees every chat in one place (Hub "Messages" pages still show the store side).
     */
    public function all(Request $request): View
    {
        $conversations = ChatService::allInbox($request->user());
        $sides = collect($conversations)->countBy('side');

        return view('messages.index', [
            'conversations' => $conversations,
            'totalConversations' => count($conversations),
            'buyingCount' => $sides->get('buying', 0),
            'sellingCount' => $sides->get('selling', 0),
            'hasStore' => $request->user()->store !== null,
        ]);
    }

    /** POST /messages/start { store_id, product_id? } -> the conversation row for the chat dock. */
    public function start(Request $request): JsonResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer', 'exists:stores,store_id'],
            'product_id' => ['nullable', 'integer'],
        ]);

        $conversation = ChatService::start($request->user(), Store::findOrFail($data['store_id']), $data['product_id'] ?? null);

        return response()->json(['conversation' => ChatService::row($conversation, $request->user())]);
    }

    /** POST /orders/{order}/contact-buyer -> open/create conversation with the order's buyer and redirect to inbox. */
    public function startWithBuyer(Request $request, Order $order): RedirectResponse
    {
        $conversation = ChatService::startWithBuyer($request->user(), $order);

        $inboxRoute = $request->user()->user_type === 'vendor' ? 'vendor.messages' : 'seller.messages';

        return redirect()->route($inboxRoute, ['conversation' => $conversation->conversation_id]);
    }

    /** GET /messages/{conversation}?after=ID -> new messages since ID (the open thread polls this). */
    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeConversation($request, $conversation);

        return response()->json([
            'messages' => ChatService::since($conversation, $request->user(), (int) $request->query('after', 0)),
        ]);
    }

    /** POST /messages/{conversation} { body } */
    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeConversation($request, $conversation);
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);

        $message = ChatService::send($request->user(), $conversation, $data['body']);

        return response()->json(['message' => ChatService::message($message, $request->user())], 201);
    }

    public function read(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeConversation($request, $conversation);
        ChatService::markRead($request->user(), $conversation);

        return response()->json(['ok' => true]);
    }

    public function unread(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeConversation($request, $conversation);
        ChatService::markUnread($request->user(), $conversation);

        return response()->json(['ok' => true]);
    }

    public function block(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeConversation($request, $conversation);
        ChatService::block($request->user(), $conversation);

        return response()->json(['message' => 'Blocked. They can no longer message you.']);
    }

    /** Only the buyer and the store owner may see a conversation (others get 404, not a hint). */
    private function authorizeConversation(Request $request, Conversation $conversation): void
    {
        abort_unless(ChatService::isParticipant($request->user(), $conversation), 404);
    }
}
