@extends('layouts.app-modern')
@section('title', $ebook->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

  {{-- Breadcrumb --}}
  <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
    <span>›</span>
    <a href="{{ route('ebooks.index') }}" class="hover:text-primary-600">E-Library</a>
    <span>›</span>
    <span class="text-gray-900 font-medium truncate max-w-xs">{{ $ebook->title }}</span>
  </nav>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

    {{-- Left: Cover + Actions --}}
    <div class="lg:col-span-1 space-y-4">
      {{-- Cover --}}
      <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-xl bg-gradient-to-br from-primary-50 to-primary-100">
        @if($ebook->cover_image)
        <img src="{{ asset('storage/'.$ebook->cover_image) }}" alt="{{ $ebook->title }}" class="w-full h-full object-cover">
        @else
        <div class="w-full h-full flex flex-col items-center justify-center">
          <span class="text-7xl">📚</span>
          <p class="text-primary-400 text-sm mt-3 font-medium">{{ strtoupper($ebook->file_type) }}</p>
        </div>
        @endif
      </div>

      {{-- Action Buttons --}}
      <div class="space-y-2" x-data="{ favorited: {{ $isFavorited ? 'true' : 'false' }} }">

        @auth
          @if($activeLoan)
          {{-- Sudah pinjam → bisa baca --}}
          <a href="{{ route('ebooks.reader', $ebook->slug) }}"
             class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            Baca Sekarang
          </a>
          <p class="text-center text-xs text-gray-500">
            Berlaku hingga <span class="font-semibold text-gray-700">{{ $activeLoan->due_date->format('d M Y') }}</span>
            ({{ $activeLoan->days_remaining }} hari lagi)
          </p>
          @elseif($ebook->require_loan)
          {{-- Perlu pinjam --}}
          <form method="POST" action="{{ route('ebooks.borrow', $ebook) }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
              Pinjam E-Book
            </button>
          </form>
          <p class="text-center text-xs text-gray-500">Durasi pinjam: <span class="font-medium">{{ $ebook->loan_duration_days }} hari</span></p>
          @else
          {{-- Langsung baca --}}
          <a href="{{ route('ebooks.reader', $ebook->slug) }}"
             class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition shadow-sm">
            Baca Langsung
          </a>
          @endif

          {{-- Favorite button --}}
          <button @click="
              fetch('{{ route('ebooks.favorite', $ebook) }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': document.querySelector('[name=csrf-token]').content,'Content-Type':'application/json'}
              }).then(r=>r.json()).then(d=>{ favorited = d.favorited })
            "
            class="w-full flex items-center justify-center gap-2 px-4 py-3 border-2 font-semibold rounded-xl transition text-sm"
            :class="favorited ? 'border-red-200 bg-red-50 text-red-600' : 'border-gray-200 bg-white text-gray-700 hover:border-red-200 hover:text-red-500'">
            <svg class="w-5 h-5 transition" :class="favorited ? 'fill-current' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <span x-text="favorited ? 'Hapus Favorit' : 'Tambah Favorit'"></span>
          </button>
        @else
        <a href="{{ route('login') }}"
           class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition shadow-sm">
          Login untuk Membaca
        </a>
        @endauth
      </div>

      {{-- Metadata mini --}}
      <div class="bg-gray-50 rounded-xl p-4 space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-gray-500">Format</span><span class="font-medium uppercase">{{ $ebook->file_type }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Ukuran</span><span class="font-medium">{{ $ebook->file_size_human }}</span></div>
        @if($ebook->total_pages)
        <div class="flex justify-between"><span class="text-gray-500">Halaman</span><span class="font-medium">{{ number_format($ebook->total_pages) }}</span></div>
        @endif
        <div class="flex justify-between"><span class="text-gray-500">Bahasa</span><span class="font-medium uppercase">{{ $ebook->language }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Views</span><span class="font-medium">{{ number_format($ebook->view_count) }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Dipinjam</span><span class="font-medium">{{ number_format($ebook->loan_count) }}×</span></div>
      </div>
    </div>

    {{-- Right: Detail --}}
    <div class="lg:col-span-2 space-y-6">
      {{-- Title & badges --}}
      <div>
        <div class="flex flex-wrap gap-2 mb-3">
          @if($ebook->category)
          <span class="px-3 py-1 text-xs font-medium bg-primary-100 text-primary-700 rounded-full">
            {{ $ebook->category->name }}
          </span>
          @endif
          @if($ebook->is_featured)
          <span class="px-3 py-1 text-xs font-medium bg-amber-100 text-amber-700 rounded-full">⭐ Unggulan</span>
          @endif
          @if(!$ebook->require_loan)
          <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Akses Bebas</span>
          @endif
        </div>
        <h1 class="text-3xl font-bold text-gray-900 leading-tight">{{ $ebook->title }}</h1>
        <p class="text-lg text-gray-600 mt-2">oleh <span class="font-semibold text-gray-800">{{ $ebook->author }}</span></p>
      </div>

      {{-- Info grid --}}
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        @if($ebook->publisher)
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 mb-1">Penerbit</p>
          <p class="font-semibold text-gray-900 text-sm">{{ $ebook->publisher }}</p>
        </div>
        @endif
        @if($ebook->publication_year)
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 mb-1">Tahun Terbit</p>
          <p class="font-semibold text-gray-900 text-sm">{{ $ebook->publication_year }}</p>
        </div>
        @endif
        @if($ebook->isbn)
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 mb-1">ISBN</p>
          <p class="font-semibold text-gray-900 text-sm font-mono">{{ $ebook->isbn }}</p>
        </div>
        @endif
      </div>

      {{-- Description --}}
      @if($ebook->description)
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h2>
        <div class="prose prose-sm text-gray-600 leading-relaxed" x-data="{ expanded: false }">
          <div :class="expanded ? '' : 'line-clamp-3'">{{ $ebook->description }}</div>
          <button @click="expanded = !expanded" class="text-primary-600 hover:text-primary-700 text-sm font-medium mt-2">
            <span x-text="expanded ? 'Tampilkan lebih sedikit ↑' : 'Baca selengkapnya ↓'"></span>
          </button>
        </div>
      </div>
      @endif

      {{-- Related --}}
      @if($related->count())
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">E-Book Terkait</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          @foreach($related as $rb)
          <a href="{{ route('ebooks.show', $rb->slug) }}"
             class="group text-center">
            <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gray-100 mb-2">
              @if($rb->cover_image)
              <img src="{{ asset('storage/'.$rb->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition">
              @else
              <div class="w-full h-full flex items-center justify-center"><span class="text-3xl">📖</span></div>
              @endif
            </div>
            <p class="text-xs font-medium text-gray-800 group-hover:text-primary-600 line-clamp-2 transition">{{ $rb->title }}</p>
          </a>
          @endforeach
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection
