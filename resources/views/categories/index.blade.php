@extends('layout.app')

@section('title', 'Kategori')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold mb-6">Daftar Kategori</h1>
            <a href={{ route('categories.create') }} class="outline-1 outline-gray-600 p-1.5 rounded-md">
                Add Categori
            </a>
        </div>
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">No.</th>
                    <th class="py-2 px-4 border-b">Nama</th>
                    <th class="py-2 px-4 border-b">Slug</th>
                    <th class="py-2 px-4 border-b">Status</th>
                    <th class="py-2 px-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($datas as $item)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $item->id }}</td>
                        <td class="py-2 px-4 border-b">{{ $item->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $item->slug }}</td>
                        <td class="py-2 px-4 border-b">
                            @if ($item->is_active)
                                <span class="bg-green-500 text-white py-1 px-3 rounded text-xs">Aktif</span>
                            @else
                                <span class="bg-red-500 text-white py-1 px-3 rounded text-xs">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b flex items-center gap-x-1.5">
                            <a href="{{ route('categories.edit', $item->id) }}"
                                class="bg-blue-500 text-white p-1 rounded-md">Edit</a>
                            <form action="{{ route('categories.destroy', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white p-1 rounded-md">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-2 px-4 border-b text-center">Tidak ada data kategori yang diambil dari
                            database.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $datas->links() }}
        </div>
    </div>


    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold mb-6">Historis Hapus</h1>

            <div class="item-center flex">
                <a href="{{ route('categories.restore-all') }}" class="bg-blue-500 text-white p-1">Restore All</a>
                <a href="{{ route('categories.force-delete-all') }}" class="bg-red-500 text-white p-1">Delete All</a>
            </div>
        </div>
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">No.</th>
                    <th class="py-2 px-4 border-b">Nama</th>
                    <th class="py-2 px-4 border-b">Slug</th>
                    <th class="py-2 px-4 border-b">Status</th>
                    <th class="py-2 px-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($item_trash as $item)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $item->id }}</td>
                        <td class="py-2 px-4 border-b">{{ $item->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $item->slug }}</td>
                        <td class="py-2 px-4 border-b">
                            @if ($item->is_active)
                                <span class="bg-green-500 text-white py-1 px-3 rounded text-xs">Aktif</span>
                            @else
                                <span class="bg-red-500 text-white py-1 px-3 rounded text-xs">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b flex items-center gap-x-1.5">
                            <a href="{{ route('categories.restore', $item->id) }}"
                                class="bg-blue-500 text-white p-1 rounded-md">
                                Restore
                            </a>

                            <a href="{{ route('categories.force-delete', $item->id) }}"
                                class="bg-red-500 text-white p-1 rounded-md">
                                Hapus Permanen Link
                            </a>

                            <form action="{{ route('categories.force-delete', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white p-1 rounded-md">
                                    Hapus Permanen Button
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-2 px-4 border-b text-center">
                            Tidak ada data kategori yang dihapus dari database.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $item_trash->links() }}
        </div>
    </div>
@endsection
