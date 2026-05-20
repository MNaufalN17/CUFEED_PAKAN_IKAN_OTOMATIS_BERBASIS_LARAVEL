<x-layouts::auth :title="__('Masuk')">
    <div class="w-full max-w-md">
        <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-[0_24px_70px_rgba(15,23,42,0.10)] sm:p-10">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-5 inline-flex items-center rounded-full bg-gradient-to-r from-blue-600 to-violet-600 px-5 py-2 text-xs font-bold tracking-[0.28em] text-white shadow-lg shadow-blue-200/70">
                    CUFEED
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                    Masuk
                </h1>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Masukkan email dan kata sandi untuk masuk ke sistem.
                </p>
            </div>

            <x-auth-session-status
                class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm text-emerald-700"
                :status="session('status')"
            />

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-slate-700">
                        Email
                    </label>

                    <flux:input
                        id="email"
                        name="email"
                        :value="old('email')"
                        type="email"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="email@example.com"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm"
                    />
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-3">
                        <label for="password" class="block text-sm font-semibold text-slate-700">
                            Kata sandi
                        </label>

                        @if (Route::has('password.request'))
                            <flux:link
                                class="text-sm font-medium text-blue-600 hover:text-violet-600"
                                :href="route('password.request')"
                                wire:navigate
                            >
                                {{ __('Lupa kata sandi?') }}
                            </flux:link>
                        @endif
                    </div>

                    <flux:input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        :placeholder="__('Masukkan kata sandi')"
                        viewable
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm"
                    />
                </div>

                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                    >
                    <span class="text-sm font-medium text-slate-700">
                        Ingat saya
                    </span>
                </label>

                <div class="pt-2">
                    <flux:button
                        variant="primary"
                        type="submit"
                        class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-violet-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-200/70"
                        data-test="login-button"
                    >
                        {{ __('Masuk') }}
                    </flux:button>
                </div>
            </form>

           
        </div>
    </div>
</x-layouts::auth>