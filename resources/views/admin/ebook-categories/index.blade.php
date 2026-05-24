@extends('layouts.admin')
@section('title','Kategori E-Book')
@section('breadcrumb')<span class="text-gray-900 font-medium">Kategori E-Book</span>@endsection

@section('content')
<div class="space-y-5">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Kategori E-Book</h1>
      <p class="text-sm text-gray-500 mt-0.5">Kelola kategori untuk pengelompokan e-book</p>
    </div>
    <a href="{{ route('admin.ebook-categories.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-semibold hover:bg-primary-700 transition shadow-sm">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Kategori Baru
    </a>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($categories as $cat)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
      <div class="flex items-start justify-between mb-3">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center text-2xl">{{ $cat->icon ?: '📚' }}</div>
          <div>
            <h3 class="font-semibold text-gray-900">{{ $cat->name }}</h3>
            <p class="text-xs text-gray-400">{{ $cat->slug }}</p>
          </div>
        </div>
        @if($cat->is_active)
        <span class="px-2 py-0.5 text-xs font-medium bg-green-100 text-green-700 rounded-full">Aktif</span>
        @else
        <span class="px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">Nonaktif</span>
        @endif
      </div>
      @if($cat->description)
      <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $cat->description }}</p>
      @endif
      <div class="flex items-center justify-between pt-3 border-t border-gray-100">
        <span class="text-sm text-gray-500">{{ $cat->ebooks->count() }} e-book</span>
        <div class="flex gap-1">
          <a href="{{ route('admin.ebook-categories.edit', $cat) }}"
             class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          </a>
          <form method="POST" action="{{ route('admin.ebook-categories.destroy', $cat) }}" class="inline"
                onsubmit="return confirm('Hapus kategori ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          </form>
        </div>
      </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-gray-100">
      <div class="text-4xl mb-2">📂</div>
      <p class="text-gray-400">Belum ada kategori</p>
    </div>
    @endforelse
  </div>
</div>
@endsection
