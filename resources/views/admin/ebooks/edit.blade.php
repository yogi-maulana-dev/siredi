@extends('layouts.admin')
@section('title','Edit E-Book')
@section('breadcrumb')
<a href="{{ route('admin.ebooks.index') }}" class="text-primary-600">E-Book</a>
<svg class="w-4 h-4 mx-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
<span class="text-gray-900">Edit</span>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <div>
        <h1 class="text-lg font-bold text-gray-900">Edit: {{ $ebook->title }}</h1>
        <p class="text-sm text-gray-500 mt-0.5">UUID: <span class="font-mono">{{ $ebook->uuid }}</span></p>
      </div>
      <a href="{{ route('ebooks.show', $ebook->slug) }}" target="_blank"
         class="text-sm text-primary-600 hover:text-primary-700 font-medium">Pratinjau →</a>
    </div>

    <form method="POST" action="{{ route('admin.ebooks.update', $ebook) }}" enctype="multipart/form-data" class="p-6 space-y-6">
      @csrf @method('PUT')

      {{-- Cover Preview --}}
      <div class="flex gap-4 items-start pb-6 border-b border-gray-100">
        @if($ebook->cover_image)
        <img src="{{ asset('storage/'.$ebook->cover_image) }}" class="w-20 h-28 object-cover rounded-xl shadow">
        @else
        <div class="w-20 h-28 bg-gradient-to-br from-primary-100 to-primary-200 rounded-xl flex items-center justify-center"><span class="text-3xl">📚</span></div>
        @endif
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Cover Buku (opsional - kosongkan jika tidak ingin ubah)</label>
          <input type="file" name="cover_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-50 file:text-primary-700 file:font-medium hover:file:bg-primary-100">
        </div>
      </div>

      {{-- Informasi --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul <span class="text-red-500">*</span></label>
          <input type="text" name="title" value="{{ old('title', $ebook->title) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Penulis <span class="text-red-500">*</span></label>
          <input type="text" name="author" value="{{ old('author', $ebook->author) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Penerbit</label>
          <input type="text" name="publisher" value="{{ old('publisher', $ebook->publisher) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">ISBN</label>
          <input type="text" name="isbn" value="{{ old('isbn', $ebook->isbn) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 font-mono">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Tahun</label>
          <input type="number" name="publication_year" value="{{ old('publication_year', $ebook->publication_year) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
          <select name="category_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:ring-2 focus:ring-primary-500">
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $ebook->category_id)==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Halaman</label>
          <input type="number" name="total_pages" value="{{ old('total_pages', $ebook->total_pages) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
        </div>
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
          <textarea name="description" rows="4" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 resize-none">{{ old('description', $ebook->description) }}</textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Durasi Pinjam (hari)</label>
          <input type="number" name="loan_duration_days" value="{{ old('loan_duration_days', $ebook->loan_duration_days) }}" min="1" max="365" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
        </div>
      </div>

      {{-- Switches --}}
      <div class="pt-4 border-t border-gray-100 space-y-2.5">
        @foreach([
          ['name'=>'is_active','label'=>'E-Book Aktif (tampil di publik)'],
          ['name'=>'is_featured','label'=>'Tandai Sebagai Unggulan'],
          ['name'=>'require_loan','label'=>'Wajib Pinjam Sebelum Baca'],
          ['name'=>'watermark_enabled','label'=>'Aktifkan Watermark PDF'],
          ['name'=>'allow_download','label'=>'Izinkan Download'],
        ] as $opt)
        <label class="flex items-center gap-3 cursor-pointer">
          <input type="checkbox" name="{{ $opt['name'] }}" value="1" {{ old($opt['name'], $ebook->{$opt['name']})?'checked':'' }} class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
          <span class="text-sm text-gray-700">{{ $opt['label'] }}</span>
        </label>
        @endforeach
      </div>

      <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
        <a href="{{ route('admin.ebooks.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-semibold hover:bg-primary-700 transition shadow-sm">Simpan Perubahan</button>
      </div>
    </form>
  </div>

  {{-- File Info --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h3 class="font-semibold text-gray-900 mb-3 text-sm">📁 Informasi File</h3>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
      <div><p class="text-xs text-gray-500">Format</p><p class="font-semibold uppercase">{{ $ebook->file_type }}</p></div>
      <div><p class="text-xs text-gray-500">Ukuran</p><p class="font-semibold">{{ $ebook->file_size_human }}</p></div>
      <div><p class="text-xs text-gray-500">Views</p><p class="font-semibold">{{ number_format($ebook->view_count) }}</p></div>
      <div><p class="text-xs text-gray-500">Pinjam</p><p class="font-semibold">{{ number_format($ebook->loan_count) }}×</p></div>
    </div>
    <p class="text-xs text-gray-400 mt-3 font-mono break-all">SHA-256: {{ $ebook->file_hash }}</p>
  </div>
</div>
@endsection
