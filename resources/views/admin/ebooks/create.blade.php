@extends('layouts.admin')
@section('title','Tambah E-Book')
@section('breadcrumb')
<a href="{{ route('admin.ebooks.index') }}" class="text-primary-600">E-Book</a>
<svg class="w-4 h-4 mx-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
<span class="text-gray-900">Tambah</span>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
      <h1 class="text-lg font-bold text-gray-900">Tambah E-Book Baru</h1>
      <p class="text-sm text-gray-500 mt-0.5">Upload file PDF/EPUB ke koleksi e-library</p>
    </div>
    <form method="POST" action="{{ route('admin.ebooks.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
      @csrf

      {{-- Informasi Utama --}}
      <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">📋 Informasi Utama</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul E-Book <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Masukkan judul lengkap e-book">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Penulis <span class="text-red-500">*</span></label>
            <input type="text" name="author" value="{{ old('author') }}" required
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama penulis">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Penerbit</label>
            <input type="text" name="publisher" value="{{ old('publisher') }}"
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama penerbit">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn') }}"
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent font-mono" placeholder="978-xxx-xxx-xxx-x">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tahun Terbit</label>
            <input type="number" name="publication_year" value="{{ old('publication_year', date('Y')) }}"
                   min="1900" max="{{ date('Y') }}"
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
            <select name="category_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white">
              <option value="">Pilih kategori...</option>
              @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Bahasa</label>
            <select name="language" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 bg-white">
              <option value="id" {{ old('language','id')==='id'?'selected':'' }}>Indonesia</option>
              <option value="en" {{ old('language')==='en'?'selected':'' }}>English</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah Halaman</label>
            <input type="number" name="total_pages" value="{{ old('total_pages') }}" min="1"
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
          </div>
          <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" placeholder="Deskripsi singkat tentang e-book...">{{ old('description') }}</textarea>
          </div>
        </div>
      </div>

      {{-- File Upload --}}
      <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">📁 File & Cover</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">File E-Book <span class="text-red-500">*</span></label>
            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-primary-400 hover:bg-primary-50 transition">
              <div class="text-center">
                <span class="text-2xl">📄</span>
                <p class="text-sm text-gray-500 mt-1">PDF atau EPUB</p>
                <p class="text-xs text-gray-400">Maks. 50 MB</p>
              </div>
              <input type="file" name="file" accept=".pdf,.epub" required class="hidden"
                     onchange="this.previousElementSibling.querySelector('p').textContent = this.files[0]?.name || 'PDF atau EPUB'">
            </label>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Cover Buku</label>
            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-primary-400 hover:bg-primary-50 transition">
              <div class="text-center">
                <span class="text-2xl">🖼️</span>
                <p class="text-sm text-gray-500 mt-1">JPG, PNG, WebP</p>
                <p class="text-xs text-gray-400">Maks. 2 MB</p>
              </div>
              <input type="file" name="cover_image" accept="image/*" class="hidden"
                     onchange="this.previousElementSibling.querySelector('p').textContent = this.files[0]?.name || 'JPG, PNG, WebP'">
            </label>
          </div>
        </div>
      </div>

      {{-- Pengaturan --}}
      <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">⚙️ Pengaturan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Durasi Pinjam (hari)</label>
            <input type="number" name="loan_duration_days" value="{{ old('loan_duration_days', 7) }}" min="1" max="365"
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
          </div>
          <div class="space-y-3 pt-6">
            @foreach([
              ['name'=>'require_loan','label'=>'Wajib Pinjam Sebelum Baca','checked'=>true],
              ['name'=>'watermark_enabled','label'=>'Aktifkan Watermark PDF','checked'=>true],
              ['name'=>'allow_download','label'=>'Izinkan Download','checked'=>false],
              ['name'=>'is_featured','label'=>'Tandai Sebagai Unggulan','checked'=>false],
            ] as $opt)
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="checkbox" name="{{ $opt['name'] }}" value="1"
                     {{ old($opt['name'], $opt['checked'])?'checked':'' }}
                     class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
              <span class="text-sm text-gray-700">{{ $opt['label'] }}</span>
            </label>
            @endforeach
          </div>
        </div>
      </div>

      {{-- Buttons --}}
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
        <a href="{{ route('admin.ebooks.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-semibold hover:bg-primary-700 transition shadow-sm">
          📚 Upload E-Book
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
