<?php

namespace App\Repositories;

use App\Models\CollegeService;
use App\Models\Organization;
use App\Models\OrganizationEvent;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Student organizations, read from the database (was storage/app/private/organizations.json):
 *   organizations (+ cover_path, Part C)   organization_events (+ description, thumbnail_path, Part C)
 *   college_services (per college)         products of the org's store (organizations.store_id)
 * Returns the same array shape the /organizations/{slug} page was built for, keyed by slug.
 */
class OrganizationRepository
{
    /** colleges.code => the college tab key the page uses (the page spells CHTM as CTHM). */
    private const VIEW_COLLEGE = ['CCS' => 'CCS', 'CBA' => 'CBA', 'CAHS' => 'CAHS', 'CEAS' => 'CEAS', 'CHTM' => 'CTHM'];

    /** Services for organizations without a college (college_services needs a college). */
    private const GENERAL_SERVICES = ['Leadership Training', 'Community Service', 'Civic Engagement', 'Peer Counseling', 'Values Formation'];

    /** Page college key => service names. */
    public static function collegeServices(): array
    {
        $byCollege = CollegeService::with('college')->orderBy('service_id')->get()
            ->groupBy(fn ($s) => self::VIEW_COLLEGE[$s->college?->code] ?? 'OTHER')
            ->map(fn ($rows) => $rows->pluck('name')->all())
            ->all();

        return $byCollege + ['OTHER' => self::GENERAL_SERVICES];
    }

    public function all(): array
    {
        return Organization::with(['college', 'events', 'store'])->orderBy('organization_id')->get()
            ->mapWithKeys(fn (Organization $o) => [$o->slug => $this->present($o)])
            ->all();
    }

    public function findBySlug(string $slug): ?array
    {
        $org = Organization::with(['college', 'events', 'store'])->where('slug', $slug)->first();

        return $org ? $this->present($org) : null;
    }

    /** Edit modal: name, description, adviser, member_count, cover_image. */
    public function update(string $slug, array $data): void
    {
        $org = Organization::where('slug', $slug)->firstOrFail();

        if (isset($data['name'])) {
            $org->short_name = mb_substr($data['name'], 0, 100);
        }
        if (array_key_exists('description', $data)) {
            $org->description = $data['description'];
        }
        if (array_key_exists('adviser', $data)) {
            $org->adviser_name = $data['adviser'] !== null ? mb_substr($data['adviser'], 0, 150) : null;
        }
        if (isset($data['member_count'])) {
            $org->members_note = (int) $data['member_count'].' members';
        }
        if (! empty($data['cover_image'])) {
            $org->cover_path = $data['cover_image'];
        }

        $org->save();
    }

    /** Replaces the org's events with the edited list (nothing else points to organization_events). */
    public function saveEvents(string $slug, array $events): void
    {
        $org = Organization::where('slug', $slug)->firstOrFail();

        DB::transaction(function () use ($org, $events) {
            $keep = [];
            foreach ($events as $ev) {
                $row = OrganizationEvent::where('organization_id', $org->organization_id)->find((int) ($ev['id'] ?? 0))
                    ?? new OrganizationEvent(['organization_id' => $org->organization_id]);
                $row->name = mb_substr((string) ($ev['name'] ?? ''), 0, 150);
                $row->description = isset($ev['description']) ? mb_substr((string) $ev['description'], 0, 500) : null;
                $row->thumbnail_path = $ev['thumbnail'] ?? $row->thumbnail_path;
                $row->save();
                $keep[] = $row->event_id;
            }
            OrganizationEvent::where('organization_id', $org->organization_id)->whereNotIn('event_id', $keep ?: [0])->delete();
        });
    }

    public function addEvent(string $slug, string $name, ?string $description, ?string $date, ?string $thumbnail): OrganizationEvent
    {
        $org = Organization::where('slug', $slug)->firstOrFail();

        return OrganizationEvent::create([
            'organization_id' => $org->organization_id,
            'name' => mb_substr($name, 0, 150),
            'description' => $description ? mb_substr($description, 0, 500) : null,
            'event_date' => $date,
            'thumbnail_path' => $thumbnail,
        ]);
    }

    private function present(Organization $o): array
    {
        $college = self::VIEW_COLLEGE[$o->college?->code] ?? 'OTHER';
        $services = self::collegeServicesCached()[$college] ?? self::GENERAL_SERVICES;

        // The org's shop: active products of organizations.store_id.
        $products = $o->store_id
            ? Product::where('store_id', $o->store_id)->where('status', 'active')->orderByDesc('posted_at')->limit(9)->get()
                ->map(fn (Product $p) => [
                    'id' => $p->product_id,
                    'name' => $p->name,
                    'date' => $p->posted_at?->format('F j, Y'),
                    'price' => number_format((float) $p->price, 2),
                    'url' => route('products.show', $p->product_id),
                ])->all()
            : [];

        return [
            'id' => $o->organization_id,
            'college' => $college,
            'tab' => $o->short_name,
            'heading' => mb_strtoupper(str_starts_with(mb_strtoupper($o->full_name), 'GORDON COLLEGE') ? $o->full_name : 'Gordon College - '.$o->full_name),
            'description' => $o->description,
            'adviser' => 'Organization Adviser: '.($o->adviser_name ?: 'To be announced'),
            'adviser_name' => $o->adviser_name,
            'members' => 'Members : '.($o->members_note ?: 'To be updated'),
            'events' => $o->events->sortBy('event_id')->values()->map(fn (OrganizationEvent $e) => [
                'id' => $e->event_id,
                'name' => $e->name,
                'description' => $e->description ?? ($e->event_date ? 'On '.$e->event_date->format('F j, Y') : ''),
                'thumbnail' => $e->thumbnail_path,
            ])->all(),
            'products' => $products,
            'store_id' => $o->store_id,
            'services' => $services,
            'cover_image' => $o->cover_path,
        ];
    }

    private static function collegeServicesCached(): array
    {
        return once(fn () => self::collegeServices());
    }
}
