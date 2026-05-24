@extends('layouts.admin')
@section('title','Review Dokumen')
@section('breadcrumb')
<a href="{{ route('admin.approvals.index') }}" class="text-primary-600">Approval</a>
<svg class="w-4 h-4 mx-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
<span class="text-gray-900 truncate max-w-[200px]">{{ $document->title }}</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

  {{-- Document Info --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex items-start justify-between gap-4">
      <div>
        <span class="inline-flex px-2.5 py-1 text-xs font-semibold bg-orange-100 text-orange-700 rounded-full mb-2 capitalize">
          {{ $document->doc_type ?? 'Dokumen' }}
        </span>
        <h1 class="text-xl font-bold text-gray-900 leading-snug">{{ $document->title }}</h1>
        @if($document->authors)<p class="text-gray-500 text-sm mt-1">Oleh: {{ $document->authors }}</p>@endif
      </div>
      <div class="flex items-center gap-2 flex-shrink-0">
        <a href="/document/{{ $document->slug }}" target="_blank"
           class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition" title="Pratinjau">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
      </div>
    </div>

    <div class="p-6">
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
        @foreach([
          ['label'=>'Pengunggah', 'val'=>$document->user->name??'—'],
          ['label'=>'Program Studi', 'val'=>$document->study_program??'—'],
          ['label'=>'Fakultas', 'val'=>$document->faculty??'—'],
          ['label'=>'Tahun', 'val'=>$document->publication_year??'—'],
          ['label'=>'Dosen Pembimbing', 'val'=>$document->supervisor??'—'],
          ['label'=>'Diupload', 'val'=>$document->created_at->format('d M Y')],
        ] as $info)
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 mb-1">{{ $info['label'] }}</p>
          <p class="font-semibold text-gray-900 text-sm">{{ $info['val'] }}</p>
        </div>
        @endforeach
      </div>

      @if($document->abstract)
      <div class="mb-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-2">Abstrak</h3>
        <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed">{{ $document->abstract }}</div>
      </div>
      @endif

      @if($document->keywords)
      <div class="mb-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-2">Kata Kunci</h3>
        <div class="flex flex-wrap gap-2">
          @foreach(explode(',', $document->keywords) as $kw)
          <span class="px-3 py-1 text-xs bg-blue-50 text-blue-700 rounded-full">{{ trim($kw) }}</span>
          @endforeach
        </div>
      </div>
      @endif
    </div>
  </div>

  {{-- Approve / Reject --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

    {{-- Approve --}}
    <div class="bg-white rounded-2xl shadow-sm border border-green-100 p-6">
      <div class="flex items-center gap-2 mb-4">
        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">✓</div>
        <h2 class="font-semibold text-gray-900">Approve & Publish</h2>
      </div>
      <p class="text-sm text-gray-500 mb-4">Dokumen akan langsung dipublish dan dapat diakses publik.</p>
      <form method="POST" action="{{ route('admin.approvals.approve', $document) }}">
        @csrf
        <textarea name="notes" rows="2" placeholder="Catatan (opsional)..."
                  class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none mb-3"></textarea>
        <button type="submit"
                class="w-full py-2.5 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition shadow-sm">
          ✓ Approve & Publish
        </button>
      </form>
    </div>

    {{-- Reject --}}
    <div id="reject" class="bg-white rounded-2xl shadow-sm border border-red-100 p-6">
      <div class="flex items-center gap-2 mb-4">
        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">✗</div>
        <h2 class="font-semibold text-gray-900">Tolak Dokumen</h2>
      </div>
      <p class="text-sm text-gray-500 mb-4">Pengunggah akan mendapat notifikasi alasan penolakan.</p>
      <form method="POST" action="{{ route('admin.approvals.reject', $document) }}">
        @csrf
        <textarea name="rejection_reason" rows="3" placeholder="Alasan penolakan (wajib diisi)..." required
                  class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none mb-3"></textarea>
        <button type="submit"
                class="w-full py-2.5 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition shadow-sm">
          ✗ Tolak Dokumen
        </button>
      </form>
    </div>
  </div>

</div>
@endsection
