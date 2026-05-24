@extends('layouts.admin')
@section('title','Edit Kategori')
@section('breadcrumb')
<a href="{{ route('admin.ebook-categories.index') }}" class="text-primary-600">Kategori</a>
<svg class="w-4 h-4 mx-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
<span class="text-gray-900">{{ $ebookCategory->name }}</span>
@endsection

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100">
  <div class="px-6 py-4 border-b border-gray-100">
    <h1 class="font-bold text-gray-900">Edit Kategori: {{ $ebookCategory->name }}</h1>
  </div>
  <form method="POST" action="{{ route('admin.ebook-categories.update', $ebookCategory) }}" class="p-6 space-y-4">
    @csrf @method('PUT')
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama <span class="text-red-500">*</span></label>
      <input type="text" name="name" value="{{ old('name', $ebookCategory->name) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori Induk</label>
      <select name="parent_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:ring-2 focus:ring-primary-500">
        <option value="">(Tanpa induk)</option>
        @foreach($parents as $p)
        <option value="{{ $p->id }}" {{ $ebookCategory->parent_id==$p->id?'selected':'' }}>{{ $p->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Icon</label>
        <input type="text" name="icon" value="{{ old('icon', $ebookCategory->icon) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Warna</label>
        <select name="color" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:ring-2 focus:ring-primary-500">
          @foreach(['emerald','blue','red','amber','purple','indigo','teal','pink'] as $c)
          <option value="{{ $c }}" {{ $ebookCategory->color===$c?'selected':'' }}>{{ ucfirst($c) }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
      <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 resize-none">{{ old('description', $ebookCategory->description) }}</textarea>
    </div>
    <label class="flex items-center gap-3 cursor-pointer">
      <input type="checkbox" name="is_active" value="1" {{ $ebookCategory->is_active?'checked':'' }} class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
      <span class="text-sm text-gray-700">Aktif</span>
    </label>
    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
      <a href="{{ route('admin.ebook-categories.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50">Batal</a>
      <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-semibold hover:bg-primary-700 shadow-sm">Simpan</button>
    </div>
  </form>
</div>
@endsection
