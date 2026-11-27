{{-- $account comes from Vendor\HubController@userSettings. Saving: PATCH /vendor/user-settings
     (users email, user_preferences notify_orders / notify_low_stock). --}}
<x-layouts.vendor :title="'User Settings'">
    <div
        x-data="{
            form: {
                email: @js($account['email']),
                notifyOrders: @js($account['notifyOrders']),
                notifyLowStock: @js($account['notifyLowStock']),
            },
            errors: {},
            saving: false,

            validEmail(value) {
                const email = String(value).trim();
                const at = email.indexOf('@');
                if (at < 1 || email.indexOf(' ') !== -1) return false;
                const domain = email.slice(at + 1);
                return domain.indexOf('.') > 0 && ! domain.endsWith('.');
            },
            validate() {
                const errors = {};

                if (! String(this.form.email).trim()) errors.email = 'Account email is required.';
                else if (! this.validEmail(this.form.email)) errors.email = 'Enter a valid email address.';

                this.errors = errors;
                return Object.keys(errors).length === 0;
            },
            saveAccount() {
                if (! this.validate()) return;
                this.saving = true;
                window.gcfyApi.send('PATCH', @js(route('vendor.user-settings.update')), {
                    email: this.form.email,
                    notifyOrders: !! this.form.notifyOrders,
                    notifyLowStock: !! this.form.notifyLowStock,
                })
                    .then((res) => {
                        this.errors = {};
                        this.$dispatch('toast', { message: res.message });
                        if (res.redirect) setTimeout(() => { window.location.href = res.redirect; }, 1200);
                    })
                    .catch((error) => {
                        const fe = error.errors || {};
                        this.errors = {
                            email: fe.email && fe.email[0],
                        };
                        if (! Object.values(this.errors).some(Boolean)) this.$dispatch('toast', { message: error.message });
                    })
                    .finally(() => { this.saving = false; });
            }
        }"
        class="space-y-6"
    >
        <x-seller.page-header
            title="User Account Settings"
            subtitle="Manage personal profile, security, and notifications."
        />

        <form method="POST" action="{{ route('profile.update') }}" @submit.prevent="saveAccount()" class="space-y-6">
            @csrf

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="account-profile-heading">
                <div class="border-b border-gray-100 px-6 py-5">
                    <x-seller.section-heading id="account-profile-heading" title="Account Profile" description="The personal details attached to your vendor sign-in." />
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="account-name" value="Full Name" />
                        <x-text-input id="account-name" type="text" class="mt-1 block w-full bg-gray-100 text-gray-500 cursor-not-allowed" :value="$account['name']" disabled />
                        <p class="mt-1.5 text-xs text-gray-400">Set at registration and cannot be changed. Contact support if your name needs correction.</p>
                    </div>
                    <div>
                        <x-input-label for="account-email" value="Account Email" />
                        <x-text-input id="account-email" type="email" class="mt-1 block w-full" x-model="form.email" autocomplete="email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        <p x-show="errors.email" x-cloak x-text="errors.email" role="alert" class="mt-2 text-sm text-red-600"></p>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="security-password-heading">
                <div class="border-b border-gray-100 px-6 py-5">
                    <x-seller.section-heading id="security-password-heading" title="Security & Password" description="Password resets are processed by the Gordon College MIS office." />
                </div>

                <div class="p-6">
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
                        <p class="font-semibold text-gray-900">Need a password reset?</p>
                        <p class="mt-1 leading-relaxed text-gray-600">
                            Passwords cannot be changed here. To request a password reset, email
                            <a href="mailto:webadmin@gordoncollege.edu.ph" class="font-semibold text-brand hover:underline">webadmin@gordoncollege.edu.ph</a>
                            using your registered email account, or visit the
                            <span class="font-semibold text-gray-800">Gordon College MIS office (3rd floor, Rm. 302)</span>.
                        </p>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="notification-preferences-heading">
                <div class="border-b border-gray-100 px-6 py-5">
                    <x-seller.section-heading id="notification-preferences-heading" title="Notification Preferences" description="Choose which account emails you want to receive." />
                </div>

                <div class="space-y-4 p-6">
                    <label for="notify-orders" class="flex items-start gap-3">
                        <input id="notify-orders" type="checkbox" x-model="form.notifyOrders" class="mt-1 h-4 w-4 rounded border-gray-300 text-brand shadow-sm focus:ring-brand">
                        <span>
                            <span class="block text-sm font-medium text-gray-900">Email notifications for new customer orders</span>
                            <span class="block text-xs text-gray-500">Get an email whenever a buyer places an order on your store.</span>
                        </span>
                    </label>

                    <label for="notify-low-stock" class="flex items-start gap-3">
                        <input id="notify-low-stock" type="checkbox" x-model="form.notifyLowStock" class="mt-1 h-4 w-4 rounded border-gray-300 text-brand shadow-sm focus:ring-brand">
                        <span>
                            <span class="block text-sm font-medium text-gray-900">Email alert when stock level falls below low threshold</span>
                            <span class="block text-xs text-gray-500">We will let you know when a listing is running low.</span>
                        </span>
                    </label>
                </div>
            </section>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2"
                >
                    Save Account Settings
                </button>
            </div>
        </form>
    </div>
</x-layouts.vendor>
