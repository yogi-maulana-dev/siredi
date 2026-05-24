@extends('layouts.admin')
@section('title','Manajemen E-Book')
@section('breadcrumb')<a href="{{ route('admin.ebooks.index') }}" class="text-primary-600">E-Book</a>@endsection

@section('content')
<div class="space-y-5">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Manajemen E-Book</h1>
      <p class="text-sm text-gray-500 mt-0.5">Total: <span class="font-semibold">{{ $ebooks->total() }}</span> e-book</p>
    </div>
    <a href="{{ route('admin.ebooks.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-semibold hover:bg-primary-700 transition shadow-sm">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah E-Book
    </a>
  </div>

  {{-- Filters --}}
  <form method="GET" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-wrap gap-3">
    <div class="flex-1 min-w-[180px]">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis..."
             class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
    </div>
    <select name="category_id" class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
      <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
      @endforeach
    </select>
    <select name="status" class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white">
      <option value="">Semua Status</option>
      <option value="active"   {{ request('status')==='active'?'selected':'' }}>Aktif</option>
      <option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Nonaktif</option>
      <option value="archived" {{ request('status')==='archived'?'selected':'' }}>Arsip</option>
    </select>
    <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-medium hover:bg-primary-700 transition">Filter</button>
    <a href="{{ route('admin.ebooks.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">Reset</a>
  </form>

  {{-- Table --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-50 border-b border-gray-100">
            <th class="text-left px-6 py-4 font-semibold text-gray-600 whitespace-nowrap">E-Book</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Kategori</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Format</th>
            <th class="text-center px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Pinjam</th>
            <th class="text-center px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Status</th>
            <th class="text-right px-6 py-4 font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($ebooks as $eb)
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                @if($eb->cover_image)
                <img src="{{ asset('storage/'.$eb->cover_image) }}" class="w-10 h-14 object-cover rounded-lg flex-shrink-0 shadow-sm">
                @else
                <div class="w-10 h-14 bg-gradient-to-br from-primary-100 to-primary-200 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="text-lg">📚</span>
                </div>
                @endif
                <div class="min-w-0">
                  <p class="font-semibold text-gray-900 truncate max-w-[200px]">{{ $eb->title }}</p>
                  <p class="text-xs text-gray-400 truncate">{{ $eb->author }}</p>
                  @if($eb->isbn)<p class="text-xs text-gray-300 font-mono">{{ $eb->isbn }}</p>@endif
                </div>
              </div>
            </td>
            <td class="px-4 py-4">
              @if($eb->category)
              <span class="px-2.5 py-1 text-xs font-medium bg-primary-50 text-primary-700 rounded-full">{{ $eb->category->name }}</span>
              @else <span class="text-gray-300 text-xs">—</span> @endif
            </td>
            <td class="px-4 py-4">
              <span class="px-2.5 py-1 text-xs font-bold bg-gray-100 text-gray-600 rounded-full uppercase">{{ $eb->file_type }}</span>
            </td>
            <td class="px-4 py-4 text-center">
              <span class="font-semibold text-gray-900">{{ number_format($eb->loan_count) }}</span>
              <span class="text-gray-400 text-xs">×</span>
            </td>
            <td class="px-4 py-4 text-center">
              <form method="POST" action="{{ route('admin.ebooks.toggle', $eb) }}">
                @csrf
                <button type="submit"
                        class="px-3 py-1 text-xs font-semibold rounded-full transition
                        {{ $eb->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-red-100 text-red-600 hover:bg-red-200' }}">
                  {{ $eb->is_active ? '✓ Aktif' : '✗ Nonaktif' }}
                </button>
              </form>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('ebooks.show', $eb->slug) }}" target="_blank"
                   class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition" title="Lihat">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </a>
                <a href="{{ route('admin.ebooks.edit', $eb) }}"
                   class="p-2 text-blue-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form method="POST" action="{{ route('admin.ebooks.destroy', $eb) }}" class="inline"
                      onsubmit="return confirm('Hapus e-book ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center py-16 text-gray-400">
            <div class="text-4xl mb-2">📚</div>
            <p>Belum ada e-book. <a href="{{ route('admin.ebooks.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a></p>
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($ebooks->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $ebooks->links() }}</div>
    @endif
  </div>
</div>
@endsection
