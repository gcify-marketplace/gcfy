<?php

namespace App\Support;

use App\Models\Store;
use App\Models\User;

/**
 * One place that turns a person or a store into the picture shown next to their name.
 *
 *   person -> users.profile_photo_path (Profile > photo, saved on the public disk as "avatars/...")
 *   store  -> partner vendor: its logo (store_images, image_type = logo, a public path like "storage/stores/..."
 *             or "images/...");  student store, or a vendor without a logo: the owner's profile photo
 *
 * Returns a full URL, or null when there is no picture (the views then show initials).
 */
class Avatar
{
    public static function user(?User $user): ?string
    {
        return self::disk($user?->profile_photo_path);
    }

    public static function store(?Store $store): ?string
    {
        if ($store === null) {
            return null;
        }

        if ($store->relationLoaded('vendorProfile') ? $store->vendorProfile : $store->vendorProfile()->exists()) {
            $logo = $store->relationLoaded('storeImages')
                ? $store->storeImages->firstWhere('image_type', 'logo')?->path
                : $store->storeImages()->where('image_type', 'logo')->value('path');
            if ($logo && ! str_contains($logo, 'placeholder')) {
                return self::publicPath($logo);
            }
        }

        return self::user($store->owner);
    }

    /** "AB" from "Ana Bautista" (one letter for one word). */
    public static function initials(?string $name): string
    {
        $words = preg_split('/\s+/', trim((string) $name)) ?: [];
        $first = mb_substr($words[0] ?? '?', 0, 1);
        $second = isset($words[1]) ? mb_substr($words[1], 0, 1) : '';

        return mb_strtoupper($first.$second) ?: '?';
    }

    /** A path on the public disk (storage/app/public) -> /storage/... URL. */
    private static function disk(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return asset('storage/'.ltrim(preg_replace('#^/?storage/#', '', $path), '/'));
    }

    /** A path under public/ ("storage/stores/x.jpg", "images/x.png") -> URL. */
    private static function publicPath(string $path): string
    {
        return preg_match('#^https?://#i', $path) ? $path : asset(ltrim($path, '/'));
    }
}
