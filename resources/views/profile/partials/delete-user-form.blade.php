<section class="space-y-6">
    <header class="mb-8">
        <h3 class="text-xl font-black text-red-500 tracking-tight">
            {{ __('Hapus Akun') }}
        </h3>
        <p class="text-xs text-gray-400 mt-1 leading-relaxed">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Mohon unduh data yang ingin Anda simpan terlebih dahulu.') }}
        </p>
    </header>

    <div class="p-6 bg-red-50 rounded-4xl border border-red-100">
        <p class="text-xs text-red-800 font-bold mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            {{ __('Tindakan ini tidak dapat dibatalkan.') }}
        </p>
        
        <x-danger-button
            class="bg-red-500 px-8 py-3.5 rounded-2xl shadow-lg shadow-red-500/20 hover:bg-red-600 transition-all font-black text-xs uppercase tracking-widest border-none"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >{{ __('Hapus Akun Permanen') }}</x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-gray-800 tracking-tight mb-4">
                {{ __('Apakah Anda yakin ingin menghapus akun?') }}
            </h2>

            <p class="text-sm text-gray-400 leading-relaxed mb-8">
                {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun Anda secara permanen.') }}
            </p>

            <div class="mb-8">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-5 py-3 rounded-2xl border-gray-50 bg-gray-50/50 focus:bg-white focus:border-red-500 focus:ring-0 transition-all font-bold text-gray-800"
                    placeholder="{{ __('Password') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end space-x-4">
                <x-secondary-button x-on:click="$dispatch('close')" class="px-6 py-3 rounded-2x border-none bg-gray-50 hover:bg-gray-100 font-bold text-gray-500 transition-all">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="bg-red-500 px-8 py-3 rounded-2xl shadow-lg shadow-red-500/20 hover:bg-red-600 transition-all font-black text-xs uppercase tracking-widest border-none">
                    {{ __('Hapus Segera') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
