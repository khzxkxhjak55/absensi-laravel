<x-app-layout>
    <div class="p-4">
        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf
            <input type="text" name="nama_kelas" placeholder="Nama Kelas">
            <button type="submit">Simpan</button>
        </form>
    </div>
</x-app-layout>
