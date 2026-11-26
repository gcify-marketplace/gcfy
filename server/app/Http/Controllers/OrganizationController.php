<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrganizationRequest;
use App\Repositories\OrganizationRepository;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class OrganizationController extends Controller
{
    public function __construct(private OrganizationRepository $organizations) {}

    public function index()
    {
        return view('organization.index');
    }

    public function show(string $slug)
    {
        $all = $this->organizations->all();
        $org = $this->organizations->findBySlug($slug);

        if ($org === null) {
            abort(404);
        }

        // Normalize events to a consistent shape for the view/modal.
        $rawEvents = $org['events'] ?? [];
        $orgEvents = [];
        foreach (array_values($rawEvents) as $i => $ev) {
            if (is_string($ev)) {
                $orgEvents[] = ['id' => $i + 1, 'name' => $ev, 'description' => '', 'thumbnail' => null];
            } elseif (is_array($ev)) {
                $orgEvents[] = [
                    'id' => $ev['id'] ?? ($i + 1),
                    'name' => $ev['name'] ?? '',
                    'description' => $ev['description'] ?? '',
                    'thumbnail' => $ev['thumbnail'] ?? null,
                ];
            }
        }

        $collegeLabels = [
            'CTHM' => 'CTHM',
            'CBA' => 'CBA',
            'CCS' => 'CCS',
            'CAHS' => 'CAHS',
            'CEAS' => 'CEAS',
            'OTHER' => 'OTHER GC',
        ];

        $collegeFirstSlug = [];
        foreach ($all as $orgSlug => $item) {
            $collegeFirstSlug[$item['college']] ??= $orgSlug;
        }

        $tabs = array_map(
            fn ($item) => $item['tab'],
            array_filter($all, fn ($item) => $item['college'] === $org['college'])
        );

        return view('organization.show', [
            'slug' => $slug,
            'org' => $org,
            'orgEvents' => $orgEvents,
            'organizations' => $all,
            'collegeServices' => OrganizationRepository::collegeServices(),
            'collegeLabels' => $collegeLabels,
            'collegeFirstSlug' => $collegeFirstSlug,
            'tabs' => $tabs,
        ]);
    }

    public function update(UpdateOrganizationRequest $request, string $organization)
    {
        Gate::authorize('manage-organizations');

        $org = $this->organizations->findBySlug($organization);

        if ($org === null) {
            abort(404);
        }

        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if (! empty($org['cover_image'])) {
                Storage::disk('public')->delete($org['cover_image']);
            }

            $data['cover_image'] = $request->file('cover')->store('organizations', 'public');
        } else {
            unset($data['cover']);
        }

        unset($data['cover']);
        $this->organizations->update($organization, $data);

        // Save events if submitted.
        if ($request->has('events')) {
            $files = $request->file('events', []);
            $existing = $org['events'] ?? [];
            $events = [];
            foreach ($request->input('events', []) as $i => $ev) {
                $thumb = null;
                if (isset($files[$i]['thumbnail']) && $files[$i]['thumbnail'] instanceof UploadedFile) {
                    $thumb = $files[$i]['thumbnail']->store('organizations/events', 'public');
                } elseif (isset($existing[$i]['thumbnail'])) {
                    $thumb = $existing[$i]['thumbnail'];
                } elseif (isset($existing[$i]) && is_string($existing[$i])) {
                    $thumb = null;
                }
                $events[] = [
                    'id' => $ev['id'] ?? ($existing[$i]['id'] ?? ($i + 1)),
                    'name' => $ev['name'] ?? '',
                    'description' => $ev['description'] ?? null,
                    'thumbnail' => $thumb,
                ];
            }
            $this->organizations->saveEvents($organization, $events);
        }

        return back()->with('success', 'Organization updated.');
    }

    /** Adds one event row (organization_events). */
    public function storeEvent(Request $request, string $organization)
    {
        Gate::authorize('manage-organizations');
        abort_if($this->organizations->findBySlug($organization) === null, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'event_date' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->organizations->addEvent($organization, $data['name'], $data['description'] ?? null, $data['event_date'] ?? null,
            $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('organizations/events', 'public') : null);

        return back()->with('success', 'Event created.');
    }
}
