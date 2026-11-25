<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

// Sample bell items for the demo buyer (was app/Support/Mock/MockNotifications.php).
// New rows are added by NotificationService when orders and reviews change.
class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::where('email', 'buyer@test.com')->first();
        if ($buyer === null) {
            return;
        }

        // [type, title, message, link, minutes ago, read]
        $items = [
            ['order', 'Order ready for meet-up', 'EduStore Hub confirmed your Mechanical Pencil Set. Meet at the agreed spot.', '/profile?tab=purchases', 10, 0],
            ['order', 'Order completed', 'Uniform Center marked your Official School Blazer as handed over. You can now leave a review.', '/profile?tab=purchases', 120, 0],
            ['message', 'New message from Gadget World', 'Gadget World asked about the pickup time for your Wireless Optical Mouse.', '/profile?tab=messages', 240, 0],
            ['system', 'Flash deals are live', 'Textbooks and calculators are on sale for a few hours. Check the home page.', '/', 1440, 1],
            ['system', 'Welcome to GC Marketplace', 'Your Gordon College email is verified. Start browsing or post your first listing.', '/products', 4320, 1],
        ];

        foreach ($items as [$type, $title, $message, $link, $minutesAgo, $read]) {
            Notification::create([
                'user_id' => $buyer->user_id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'link_url' => $link,
                'is_read' => $read,
                'created_at' => now()->subMinutes($minutesAgo),
            ]);
        }
    }
}
