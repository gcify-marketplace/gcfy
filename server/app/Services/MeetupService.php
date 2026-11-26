<?php

namespace App\Services;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Logistics / last mile. GC Marketplace has no couriers: every order is handed over at a campus safe zone.
 * meetup_details holds WHERE (safe_zone_id) and WHEN (scheduled_at) plus a short note.
 *   - checkout: the buyer picks a safe zone and a preferred date + time
 *   - while the order is To Pay or To Meet Up, buyer or seller can reschedule (the other side gets a bell)
 *   - the hand-off is confirmed with "Order received" (buyer) or "Mark completed" (seller)
 */
class MeetupService
{
    /** Time slots in the meet-up hours (config/gcfy.php), e.g. ['07:00' => '7:00 AM', ...]. */
    public static function slots(): array
    {
        $hours = config('gcfy.meetup_hours');
        $t = CarbonImmutable::createFromFormat('H:i', $hours['from']);
        $end = CarbonImmutable::createFromFormat('H:i', $hours['to']);
        $slots = [];
        while ($t <= $end) {
            $slots[$t->format('H:i')] = $t->format('g:i A');
            $t = $t->addMinutes((int) $hours['step_minutes']);
        }

        return $slots;
    }

    /** Validation rules for the date / time / note fields (checkout and reschedule). */
    public static function rules(bool $required = false): array
    {
        $days = (int) config('gcfy.meetup_days_ahead');

        return [
            'meetup_date' => [$required ? 'required' : 'nullable', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays($days)->toDateString()],
            'meetup_time' => [$required ? 'required' : 'nullable', 'required_with:meetup_date', Rule::in(array_keys(self::slots()))],
            'meetup_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** "2026-11-27" + "14:30" -> datetime, refusing a time that already passed. */
    public static function when(?string $date, ?string $time): ?CarbonImmutable
    {
        if (! $date || ! $time) {
            return null;
        }

        $at = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$date} {$time}");
        if ($at->isPast()) {
            throw ValidationException::withMessages(['meetup_time' => 'Pick a meet-up time later than now.']);
        }

        return $at;
    }

    public static function canReschedule(User $user, Order $order): bool
    {
        if (! in_array($order->status, ['to_pay', 'pending_meetup'], true)) {
            return false;
        }

        return $user->isAdmin() || $order->buyer_id === $user->user_id || $order->store->owner_user_id === $user->user_id;
    }

    /** @throws ValidationException */
    public static function reschedule(User $user, Order $order, ?string $zoneName, string $date, string $time, ?string $note): Order
    {
        $order->loadMissing(['store', 'buyer', 'meetup']);
        if (! self::canReschedule($user, $order)) {
            throw ValidationException::withMessages(['meetup' => 'This meet-up can no longer be changed.']);
        }

        $at = self::when($date, $time);
        $meetup = $order->meetup ?? $order->meetup()->make(['premise_type' => 'school_premise']);
        if ($zoneName) {
            $zone = CampusSafeZone::where('name', $zoneName)->where('is_active', 1)->first();
            if ($zone === null) {
                throw ValidationException::withMessages(['meetup_location' => 'Choose one of the campus safe zones.']);
            }
            $meetup->safe_zone_id = $zone->safe_zone_id;
        }
        $meetup->scheduled_at = $at;
        if ($note !== null) {
            $meetup->notes = mb_substr($note, 0, 500);
        }
        $meetup->order_id = $order->order_id;
        $meetup->save();
        $order->setRelation('meetup', $meetup->fresh('safeZone'));

        $isBuyer = $user->user_id === $order->buyer_id;
        $recipient = $isBuyer ? $order->store->owner_user_id : $order->buyer_id;
        $place = $order->meetup->safeZone?->name ?? 'the agreed spot';
        $link = $isBuyer ? ($order->store->owner?->user_type === 'vendor' ? '/vendor/orders' : '/seller/orders') : '/profile?tab=purchases';
        if ($recipient !== $user->user_id) {
            NotificationService::notify($recipient, 'order', 'Meet-up rescheduled: '.$order->order_number,
                ($isBuyer ? $order->buyer->name : $order->store->store_name).' moved the meet-up to '.$at->format('M j, g:i A')." at {$place}.", $link);
        }

        return $order;
    }

    /** "Fri, Nov 27 · 2:30 PM" or null. */
    public static function label(?\DateTimeInterface $at): ?string
    {
        return $at ? CarbonImmutable::instance($at)->format('D, M j · g:i A') : null;
    }
}
