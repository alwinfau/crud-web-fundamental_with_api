@extends('layout.app')

@section('title', 'Berita')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Daftar Kategori Berita</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($datas as $item)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2">{{ $item['title'] }}</h2>
                        <p class="text-gray-600 text-sm mb-4">{{ $item['description'] }}</p>
                        <a class="text-blue-500 hover:underline">Baca
                            Selengkapnya</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
