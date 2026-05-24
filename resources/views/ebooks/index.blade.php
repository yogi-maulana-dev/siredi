@extends('layouts.app-modern')
@section('title','E-Library')
@section('content')

{{-- Hero --}}
<div class="bg-gradient-to-br from-primary-700 via-primary-600 to-emerald-500">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-10">
      <h1 class="text-4xl font-extrabold text-white tracking-tight">📚 E-Library SIREDI</h1>
      <p class="mt-3 text-primary-100 text-lg max-w-2xl mx-auto">Koleksi e-book digital Universitas Muhammadiyah Lampung. Baca, pinjam, dan kelola buku favorit Anda.</p>
    </div>
    {{-- Search --}}
    <form method="GET" action="{{ route('ebooks.index') }}" class="flex gap-2 max-w-2xl mx-auto">
      <div class="flex-1 relative">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, ISBN..."
               class="w-full pl-12 pr-4 py-3.5 rounded-xl border-0 focus:ring-2 focus:ring-white/50 bg-white/95 text-gray-900 placeholder-gray-400 text-sm shadow-lg">
      </div>
      <button type="submit" class="px-6 py-3.5 bg-white text-primary-700 font-semibold rounded-xl hover:bg-primary-50 transition shadow-lg text-sm">
        Cari
      </button>
    </form>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

  {{-- Featured --}}
  @if($featured->count() && !request('search') && !request('category'))
  <div class="mb-10">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-bold text-gray-900">⭐ E-Book Unggulan</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      @foreach($featured as $fb)
      <a href="{{ route('ebooks.show', $fb->slug) }}"
         class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
        <div class="aspect-[3/4] bg-gradient-to-br from-primary-100 to-primary-200 relative overflow-hidden">
          @if($fb->cover_image)
          <img src="{{ asset('storage/'.$fb->cover_image) }}" alt="{{ $fb->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
          @else
          <div class="w-full h-full flex items-center justify-center">
            <span class="text-5xl">📚</span>
          </div>
          @endif
          <div class="absolute top-2 left-2">
            <span class="bg-amber-400 text-amber-900 text-xs font-bold px-2 py-0.5 rounded-full">⭐ Unggulan</span>
          </div>
        </div>
        <div class="p-3">
          <p class="text-sm font-semibold text-gray-900 line-clamp-2 group-hover:text-primary-600 transition">{{ $fb->title }}</p>
          <p class="text-xs text-gray-500 mt-1 truncate">{{ $fb->author }}</p>
        </div>
      </a>
      @endforeach
    </div>
  </div>
  @endif

  <div class="flex flex-col lg:flex-row gap-8">

    {{-- Sidebar categories --}}
    <aside class="lg:w-56 flex-shrink-0">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sticky top-20">
        <h3 class="font-semibold text-gray-900 mb-3 text-sm">📂 Kategori</h3>
        <div class="space-y-1">
          <a href="{{ route('ebooks.index', request()->except('category')) }}"
             class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
             {{ !request('category') ? 'bg-primary-50 text-primary-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
            <span>Semua</span>
            <span class="text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">{{ $ebooks->total() }}</span>
          </a>
          @foreach($categories as $cat)
          <a href="{{ route('ebooks.index', array_merge(request()->except('page'), ['category'=>$cat->slug])) }}"
             class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
             {{ request('category')===$cat->slug ? 'bg-primary-50 text-primary-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
            <span class="flex items-center gap-1.5">
              @if($cat->icon)<span>{{ $cat->icon }}</span>@endif
              {{ $cat->name }}
            </span>
            <span class="text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">{{ $cat->ebooks_count }}</span>
          </a>
          @endforeach
        </div>
      </div>
    </aside>

    {{-- Books grid --}}
    <div class="flex-1">
      <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-600">
          <span class="font-semibold text-gray-900">{{ number_format($ebooks->total()) }}</span> e-book ditemukan
          @if(request('search'))<span class="text-gray-400"> untuk "<strong>{{ request('search') }}</strong>"</span>@endif
        </p>
        {{-- Sort --}}
        <select onchange="window.location=this.value"
                class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent">
          <option value="{{ route('ebooks.index', array_merge(request()->all(), ['sort'=>'latest'])) }}">Terbaru</option>
          <option value="{{ route('ebooks.index', array_merge(request()->all(), ['sort'=>'popular'])) }}">Terpopuler</option>
        </select>
      </div>

      @if($ebooks->isEmpty())
      <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
        <div class="text-6xl mb-4">🔍</div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ditemukan</h3>
        <p class="text-gray-400 text-sm">Coba kata kunci lain atau pilih kategori berbeda</p>
        <a href="{{ route('ebooks.index') }}" class="mt-4 inline-flex text-sm text-primary-600 hover:text-primary-700">Lihat semua e-book →</a>
      </div>
      @else
      <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($ebooks as $eb)
        <a href="{{ route('ebooks.show', $eb->slug) }}"
           class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition duration-200">
          {{-- Cover --}}
          <div class="aspect-[3/4] bg-gradient-to-br from-gray-100 to-gray-200 relative overflow-hidden">
            @if($eb->cover_image)
            <img src="{{ asset('storage/'.$eb->cover_image) }}" alt="{{ $eb->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            @else
            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-primary-50 to-primary-100">
              <span class="text-4xl">📖</span>
              <span class="text-xs text-primary-400 mt-2 px-2 text-center font-medium">{{ strtoupper($eb->file_type) }}</span>
            </div>
            @endif
            @if($eb->is_featured)
            <div class="absolute top-1.5 left-1.5">
              <span class="bg-amber-400 text-amber-900 text-xs font-bold px-1.5 py-0.5 rounded-full">⭐</span>
            </div>
            @endif
            @if(!$eb->require_loan)
            <div class="absolute top-1.5 right-1.5">
              <span class="bg-green-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">Free</span>
            </div>
            @endif
          </div>
          {{-- Info --}}
          <div class="p-3">
            <p class="text-sm font-semibold text-gray-900 line-clamp-2 group-hover:text-primary-600 transition leading-snug">{{ $eb->title }}</p>
            <p class="text-xs text-gray-500 mt-1 truncate">{{ $eb->author }}</p>
            <div class="flex items-center justify-between mt-2">
              <span class="text-xs text-gray-400">{{ $eb->publication_year ?? '-' }}</span>
              <div class="flex items-center gap-1 text-xs text-gray-400">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($eb->view_count) }}
              </div>
            </div>
          </div>
        </a>
        @endforeach
      </div>
      {{-- Pagination --}}
      <div class="mt-6">{{ $ebooks->links() }}</div>
      @endif
    </div>
  </div>
</div>
@endsection
