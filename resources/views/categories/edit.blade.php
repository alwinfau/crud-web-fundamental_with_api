@extends('layout.app')

@section('title', 'Buat Kategori')

@section('content')
    <div class="mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Update Kategori</h1>
        <form action="{{ route('categories.update', $categories->id) }}" method="POST" class="max-w-md">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">Nama Kategori:</label>
                <input type="text" name="name" value="{{ $categories->name }}"
                    class="@error('name') is-validate ?? border-red-500  @enderror w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300">
                @error('name')
                    <div class="bg-red-400 text-white mt-2 p-1 rounded">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="is_active" class="block text-gray-700 font-bold mb-2">Status Aktif:</label>
                <select name="is_active"
                    class="@error('is_active') is-validate ?? border-red-500  @enderror w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300">
                    <option hidden selected value="{{ $categories->id }}">
                        {{ $categories->is_active == 1 ? 'Aktif' : 'Tidak Aktif' }}
                    </option>
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
                @error('is_active')
                    <div class="bg-red-400 text-white mt-2 p-1 rounded">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Simpan</button>
            <button type="reset" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
        </form>
    </div>
@endsection
