@extends('layouts.app-modern')
@section('title','Peminjaman Saya')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Peminjaman Saya</h1>
      <p class="text-sm text-gray-500 mt-0.5">Riwayat dan status pinjam e-book Anda</p>
    </div>
    <a href="{{ route('ebooks.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">← Ke E-Library</a>
  </div>

  @if($loans->isEmpty())
  <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
    <div class="text-6xl mb-4">📖</div>
    <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada peminjaman</h3>
    <p class="text-gray-400 text-sm mb-6">Jelajahi e-library dan pinjam buku favorit Anda</p>
    <a href="{{ route('ebooks.index') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 text-white font-medium rounded-xl hover:bg-primary-700 transition text-sm">
      Jelajahi E-Library
    </a>
  </div>
  @else
  <div class="space-y-4">
    @foreach($loans as $loan)
    @php
    $statusColor = match($loan->status) {
      'active'    => 'bg-green-100 text-green-700',
      'returned'  => 'bg-gray-100 text-gray-600',
      'overdue'   => 'bg-red-100 text-red-700',
      'cancelled' => 'bg-slate-100 text-slate-600',
      default     => 'bg-gray-100 text-gray-600',
    };
    $statusLabel = match($loan->status) {
      'active'    => 'Aktif',
      'returned'  => 'Dikembalikan',
      'overdue'   => 'Terlambat',
      'cancelled' => 'Dibatalkan',
      default     => ucfirst($loan->status),
    };
    @endphp
    <div class="bg-white rounded-2xl shadow-sm border {{ $loan->isOverdue() ? 'border-red-200' : 'border-gray-100' }} overflow-hidden">
      <div class="flex gap-4 p-5">
        {{-- Cover --}}
        <div class="flex-shrink-0">
          @if($loan->ebook->cover_image)
          <img src="{{ asset('storage/'.$loan->ebook->cover_image) }}" alt="{{ $loan->ebook->title }}"
               class="w-16 h-22 object-cover rounded-xl shadow-sm">
          @else
          <div class="w-16 h-22 bg-gradient-to-br from-primary-100 to-primary-200 rounded-xl flex items-center justify-center">
            <span class="text-2xl">📚</span>
          </div>
          @endif
        </div>
        {{-- Info --}}
        <div class="flex-1 min-w-0">
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <h3 class="font-semibold text-gray-900 truncate">{{ $loan->ebook->title }}</h3>
              <p class="text-sm text-gray-500">{{ $loan->ebook->author }}</p>
            </div>
            <span class="flex-shrink-0 px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusColor }}">{{ $statusLabel }}</span>
          </div>
          <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-x-4 gap-y-2 text-xs text-gray-500">
            <div><span class="text-gray-400">Dipinjam:</span> <span class="font-medium text-gray-700">{{ $loan->borrowed_at->format('d M Y') }}</span></div>
            <div><span class="text-gray-400">Kode:</span> <span class="font-mono font-medium text-gray-700">{{ $loan->loan_code }}</span></div>
            @if($loan->status === 'active')
            <div><span class="text-gray-400">Jatuh tempo:</span>
              <span class="font-medium {{ $loan->isOverdue() ? 'text-red-600' : 'text-gray-700' }}">
                {{ $loan->due_date->format('d M Y') }}
                @if(!$loan->isOverdue()) <span class="text-gray-400">({{ $loan->days_remaining }} hari)</span> @else <span class="text-red-500">(terlambat!)</span> @endif
              </span>
            </div>
            @elseif($loan->returned_at)
            <div><span class="text-gray-400">Dikembalikan:</span> <span class="font-medium text-gray-700">{{ $loan->returned_at->format('d M Y') }}</span></div>
            @endif
          </div>
          @if($loan->isActive())
          <div class="mt-3 flex flex-wrap gap-2">
            <a href="{{ route('ebooks.reader', $loan->ebook->slug) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary-600 text-white text-xs font-semibold rounded-lg hover:bg-primary-700 transition">
              📖 Baca Sekarang
            </a>
            <form method="POST" action="{{ route('ebooks.return', $loan) }}" class="inline">
              @csrf
              <button type="submit"
                      class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50 transition"
                      onclick="return confirm('Kembalikan e-book ini?')">
                ↩️ Kembalikan
              </button>
            </form>
          </div>
          @elseif($loan->isOverdue())
          <div class="mt-3 flex flex-wrap gap-2">
            <form method="POST" action="{{ route('ebooks.return', $loan) }}" class="inline">
              @csrf
              <button type="submit"
                      class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700 transition">
                ↩️ Kembalikan Sekarang
              </button>
            </form>
          </div>
          @endif
        </div>
      </div>
    </div>
    @endforeach
    <div class="mt-4">{{ $loans->links() }}</div>
  </div>
  @endif
</div>
@endsection
