<section>
    <header class="mb-8">
        <h3 class="text-xl font-black text-gray-800 tracking-tight">
            {{ __('Perbarui Kata Sandi') }}
        </h3>
        <p class="text-xs text-gray-400 mt-1 leading-relaxed">
            {{ __('Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="space-y-6">
            <div>
                <x-input-label for="update_password_current_password" :value="__('Kata Sandi Saat Ini')" class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1" />
                <x-text-input id="update_password_current_password" name="current_password" type="password" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password" :value="__('Kata Sandi Baru')" class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1" />
                <x-text-input id="update_password_password" name="password" type="password" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Kata Sandi')" class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 px-1" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-brand-purple focus:ring-0 transition-all font-bold text-gray-800" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center space-x-4 pt-6 border-t border-gray-50">
            <x-primary-button class="bg-brand-purple px-8 py-3.5 rounded-2xl shadow-lg shadow-brand-purple/20 hover:bg-brand-purple/90 transition-all font-black text-xs uppercase tracking-widest">
                {{ __('Ubah Kata Sandi') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-1000"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-green-500 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ __('Berhasil diubah.') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>
