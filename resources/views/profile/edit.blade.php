<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil') }}
        </h2>
    </x-slot>

    <div class="animate-slide-up">
        <div class="mb-10">
            <h2 class="text-3xl font-black text-gray-800 tracking-tight">{{ __('Pengaturan Profil') }}</h2>
            <p class="text-xs text-gray-400 mt-1">{{ __('Perbarui informasi akun dan keamanan Anda.') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-8">
                <div class="p-8 bg-white shadow-premium rounded-[2.5rem] border border-white animate-slide-up stagger-1">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-8 bg-white shadow-premium rounded-[2.5rem] border border-white animate-slide-up stagger-2">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="p-8 bg-white shadow-premium rounded-[2.5rem] border border-red-50 animate-slide-up stagger-3">
                    <div class="max-w-xl">
                        <h3 class="text-lg font-black text-red-500 mb-4">{{ __('Hapus Akun') }}</h3>
                        <p class="text-xs text-gray-400 mb-6 leading-relaxed">{{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.') }}</p>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
