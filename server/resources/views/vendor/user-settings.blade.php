{{-- $account comes from Vendor\HubController@userSettings. Saving: PATCH /vendor/user-settings
     (users name / email / password, user_preferences notify_orders / notify_low_stock). --}}
<x-layouts.vendor :title="'User Settings'">
    <div
        x-data="{
            form: {
                name: @js($account['name']),
                email: @js($account['email']),
                currentPassword: '',
                password: '',
                passwordConfirmation: '',
                notifyOrders: @js($account['notifyOrders']),
                notifyLowStock: @js($account['notifyLowStock']),
            },
            show: { current: false, password: false, confirmation: false },
            errors: {},
            saving: false,

            toggle(field) {
                this.show[field] = ! this.show[field];
            },
            validEmail(value) {
                const email = String(value).trim();
                const at = email.indexOf('@');
                if (at < 1 || email.indexOf(' ') !== -1) return false;
                const domain = email.slice(at + 1);
                return domain.indexOf('.') > 0 && ! domain.endsWith('.');
            },
            validate() {
                const errors = {};

                if (! String(this.form.name).trim()) errors.name = 'Full name is required.';
                if (! String(this.form.email).trim()) errors.email = 'Account email is required.';
                else if (! this.validEmail(this.form.email)) errors.email = 'Enter a valid email address.';

                const changingPassword = this.form.currentPassword !== '' || this.form.password !== '' || this.form.passwordConfirmation !== '';

                if (changingPassword) {
                    if (! this.form.currentPassword) errors.currentPassword = 'Current password is required.';
                    if (! this.form.password) errors.password = 'New password is required.';
                    else if (this.form.password.length < 8) errors.password = 'New password must be at least 8 characters.';
                    if (this.form.password !== this.form.passwordConfirmation) errors.passwordConfirmation = 'Passwords do not match.';
                }

                this.errors = errors;
                return Object.keys(errors).length === 0;
            },
            saveAccount() {
                if (! this.validate()) return;
                this.saving = true;
                window.gcfyApi.send('PATCH', @js(route('vendor.user-settings.update')), {
                    name: this.form.name,
                    email: this.form.email,
                    currentPassword: this.form.currentPassword,
                    password: this.form.password,
                    password_confirmation: this.form.passwordConfirmation,
                    notifyOrders: !! this.form.notifyOrders,
                    notifyLowStock: !! this.form.notifyLowStock,
                })
                    .then((res) => {
                        this.form.currentPassword = '';
                        this.form.password = '';
                        this.form.passwordConfirmation = '';
                        this.errors = {};
                        this.$dispatch('toast', { message: res.message });
                        if (res.redirect) setTimeout(() => { window.location.href = res.redirect; }, 1200);
                    })
                    .catch((error) => {
                        const fe = error.errors || {};
                        this.errors = {
                            name: fe.name && fe.name[0],
                            email: fe.email && fe.email[0],
                            currentPassword: fe.currentPassword && fe.currentPassword[0],
                            password: fe.password && fe.password[0],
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
                        <x-text-input id="account-name" type="text" class="mt-1 block w-full" x-model="form.name" autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        <p x-show="errors.name" x-cloak x-text="errors.name" role="alert" class="mt-2 text-sm text-red-600"></p>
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
                    <x-seller.section-heading id="security-password-heading" title="Security & Password" description="Leave the password fields blank to keep your current password." />
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-input-label for="current-password" value="Current Password" />
                        <div class="relative mt-1">
                            <x-text-input id="current-password" class="block w-full pr-11" x-bind:type="show.current ? 'text' : 'password'" x-model="form.currentPassword" autocomplete="current-password" />
                            <button
                                type="button"
                                @click="toggle('current')"
                                :aria-label="show.current ? 'Hide current password' : 'Show current password'"
                                :aria-pressed="show.current ? 'true' : 'false'"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 transition hover:text-gray-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                <svg x-show="! show.current" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show.current" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                        <p x-show="errors.currentPassword" x-cloak x-text="errors.currentPassword" role="alert" class="mt-2 text-sm text-red-600"></p>
                    </div>

                    <div>
                        <x-input-label for="new-password" value="New Password" />
                        <div class="relative mt-1">
                            <x-text-input id="new-password" class="block w-full pr-11" x-bind:type="show.password ? 'text' : 'password'" x-model="form.password" autocomplete="new-password" />
                            <button
                                type="button"
                                @click="toggle('password')"
                                :aria-label="show.password ? 'Hide new password' : 'Show new password'"
                                :aria-pressed="show.password ? 'true' : 'false'"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 transition hover:text-gray-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                <svg x-show="! show.password" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show.password" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        <p x-show="errors.password" x-cloak x-text="errors.password" role="alert" class="mt-2 text-sm text-red-600"></p>
                    </div>

                    <div>
                        <x-input-label for="confirm-password" value="Confirm New Password" />
                        <div class="relative mt-1">
                            <x-text-input id="confirm-password" class="block w-full pr-11" x-bind:type="show.confirmation ? 'text' : 'password'" x-model="form.passwordConfirmation" autocomplete="new-password" />
                            <button
                                type="button"
                                @click="toggle('confirmation')"
                                :aria-label="show.confirmation ? 'Hide password confirmation' : 'Show password confirmation'"
                                :aria-pressed="show.confirmation ? 'true' : 'false'"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 transition hover:text-gray-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                <svg x-show="! show.confirmation" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show.confirmation" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        <p x-show="errors.passwordConfirmation" x-cloak x-text="errors.passwordConfirmation" role="alert" class="mt-2 text-sm text-red-600"></p>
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
