@extends('layouts.app-modern')
@section('title','Favorit Saya')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">❤️ Favorit Saya</h1>
      <p class="text-sm text-gray-500 mt-0.5">E-book yang Anda tandai sebagai favorit</p>
    </div>
    <a href="{{ route('ebooks.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">← Ke E-Library</a>
  </div>

  @if($ebooks->isEmpty())
  <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
    <div class="text-6xl mb-4">💔</div>
    <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada favorit</h3>
    <p class="text-gray-400 text-sm mb-6">Tambahkan e-book favorit dengan klik ikon hati di halaman detail</p>
    <a href="{{ route('ebooks.index') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 text-white font-medium rounded-xl hover:bg-primary-700 transition text-sm">
      Jelajahi E-Library
    </a>
  </div>
  @else
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
    @foreach($ebooks as $eb)
    <a href="{{ route('ebooks.show', $eb->slug) }}"
       class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition duration-200">
      <div class="aspect-[3/4] bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
        @if($eb->cover_image)
        <img src="{{ asset('storage/'.$eb->cover_image) }}" alt="{{ $eb->title }}"
             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-primary-100">
          <span class="text-4xl">📖</span>
        </div>
        @endif
      </div>
      <div class="p-3">
        <p class="text-sm font-semibold text-gray-900 line-clamp-2 group-hover:text-primary-600 transition leading-snug">{{ $eb->title }}</p>
        <p class="text-xs text-gray-500 mt-1 truncate">{{ $eb->author }}</p>
        @if($eb->category)
        <span class="inline-block mt-2 text-xs bg-primary-50 text-primary-600 px-2 py-0.5 rounded-full">{{ $eb->category->name }}</span>
        @endif
      </div>
    </a>
    @endforeach
  </div>
  <div class="mt-6">{{ $ebooks->links() }}</div>
  @endif
</div>
@endsection
