<x-about.layout active="cookie-settings" eyebrow="COOKIE PREFERENCES" title="Manage Cookies." subtitle="Control how GCfy uses cookies to improve your experience." meta="Customize your privacy settings">
    <div x-data="{ prefs: { performance: true, marketing: false }, saved: false, save() { try { localStorage.setItem('gcfy_cookie_prefs', JSON.stringify(this.prefs)); } catch (e) {} this.saved = true; setTimeout(() => this.saved = false, 2500); } }" @toggle-changed.window="prefs[$event.detail.name] = $event.detail.value">
        <div class="space-y-4">
            <x-ui.toggle name="necessary" label="Strictly Necessary Cookies" description="Required for the website to function (login, security). These cannot be disabled." :checked="true" :locked="true" />
            <x-ui.toggle name="performance" label="Performance Cookies" description="Help us understand how visitors interact with the platform so we can improve it." :checked="true" />
            <x-ui.toggle name="marketing" label="Marketing Cookies" description="Used to deliver relevant campus promotions and advertisements to you." :checked="false" />
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="button" @click="save()" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold rounded-lg px-5 py-2.5 transition">Save Preferences</button>
            <span x-show="saved" x-cloak x-transition.opacity.duration.300ms class="text-sm text-gray-500">Preferences saved</span>
        </div>
        <p class="text-xs text-gray-400 mt-4">{{-- TODO: persist server-side (backend team) --}}</p>
    </div>
</x-about.layout>
{{-- TODO(manual): confirm placeholder copy with the team --}}
