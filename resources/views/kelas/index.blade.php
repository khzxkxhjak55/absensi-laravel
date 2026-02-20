<x-app-layout>
    <x-slot name="header">
        <h2>Data Kelas</h2>
    </x-slot>

    <div class="p-4">
        <a href="{{ route('kelas.create') }}">Tambah Kelas</a>

        <ul>
            @foreach($kelas as $k)
                <li>
                    {{ $k->nama_kelas }}
                    <a href="{{ route('kelas.edit', $k->id) }}">Edit</a>

                    <form action="{{ route('kelas.destroy', $k->id) }}"
                          method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
