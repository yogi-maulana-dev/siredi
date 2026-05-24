@extends('layouts.app-modern')
@section('title', 'Baca: '.$ebook->title)

@section('head')
<style>
  #pdf-container { position: relative; background: #1e1e2e; }
  #pdf-canvas    { display: block; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,.5); }
  .reader-toolbar{ background: rgba(15,23,42,.95); backdrop-filter: blur(8px); }
  .page-input    { background: rgba(255,255,255,.1); color: #fff; border: 1px solid rgba(255,255,255,.2); }
  .page-input:focus { outline: none; background: rgba(255,255,255,.15); }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gray-900" x-data="pdfReader()" x-init="init()">

  {{-- Reader Toolbar --}}
  <div class="reader-toolbar sticky top-16 z-40 px-4 py-2.5 flex items-center gap-3 text-white">
    {{-- Back --}}
    <a href="{{ route('ebooks.show', $ebook->slug) }}"
       class="p-2 hover:bg-white/10 rounded-lg transition" title="Kembali">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
      </svg>
    </a>

    {{-- Title --}}
    <div class="flex-1 min-w-0 hidden sm:block">
      <p class="text-sm font-semibold truncate text-white/90">{{ $ebook->title }}</p>
      <p class="text-xs text-white/50">{{ $ebook->author }}</p>
    </div>

    {{-- Navigation --}}
    <div class="flex items-center gap-2">
      <button @click="prevPage" :disabled="currentPage <= 1"
              class="p-2 hover:bg-white/10 rounded-lg transition disabled:opacity-30">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </button>
      <div class="flex items-center gap-1.5 text-sm">
        <input type="number" class="page-input w-14 text-center rounded-lg py-1 text-sm"
               x-model="inputPage" @change="goToPage(inputPage)" min="1" :max="totalPages">
        <span class="text-white/40">/</span>
        <span x-text="totalPages" class="text-white/70"></span>
      </div>
      <button @click="nextPage" :disabled="currentPage >= totalPages"
              class="p-2 hover:bg-white/10 rounded-lg transition disabled:opacity-30">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
    </div>

    {{-- Zoom --}}
    <div class="flex items-center gap-1.5">
      <button @click="zoomOut" class="p-2 hover:bg-white/10 rounded-lg transition text-sm font-bold">−</button>
      <span x-text="Math.round(scale*100)+'%'" class="text-xs text-white/70 w-10 text-center"></span>
      <button @click="zoomIn"  class="p-2 hover:bg-white/10 rounded-lg transition text-sm font-bold">+</button>
    </div>

    {{-- Progress --}}
    <div class="hidden md:flex items-center gap-2">
      <div class="w-24 h-1.5 bg-white/20 rounded-full overflow-hidden">
        <div class="h-full bg-primary-400 rounded-full transition-all duration-300"
             :style="'width:'+progress+'%'"></div>
      </div>
      <span x-text="progress+'%'" class="text-xs text-white/50 w-8 text-right"></span>
    </div>

    {{-- Fullscreen --}}
    <button @click="toggleFullscreen" class="p-2 hover:bg-white/10 rounded-lg transition" title="Fullscreen">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
      </svg>
    </button>
  </div>

  {{-- PDF Container --}}
  <div id="pdf-container" class="min-h-screen py-6 flex flex-col items-center">
    <div x-show="loading" class="text-white/50 py-20 text-center">
      <div class="inline-block w-10 h-10 border-4 border-white/20 border-t-primary-400 rounded-full animate-spin mb-4"></div>
      <p class="text-sm">Memuat dokumen...</p>
    </div>
    <canvas id="pdf-canvas" x-show="!loading"></canvas>
  </div>

</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" crossorigin="anonymous"></script>
<script>
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

function pdfReader() {
  return {
    pdfDoc: null,
    currentPage: {{ $history?->last_page ?? 1 }},
    totalPages: 0,
    scale: 1.2,
    loading: true,
    inputPage: {{ $history?->last_page ?? 1 }},
    saveTimer: null,

    get progress() {
      return this.totalPages ? Math.round(this.currentPage / this.totalPages * 100) : 0;
    },

    async init() {
      try {
        const loadingTask = pdfjsLib.getDocument({
          url: '{{ route("ebooks.pdf", $ebook->slug) }}',
          withCredentials: true,
        });
        this.pdfDoc = await loadingTask.promise;
        this.totalPages = this.pdfDoc.numPages;
        this.loading = false;
        await this.renderPage(this.currentPage);
      } catch(e) {
        console.error('PDF load error:', e);
        this.loading = false;
        document.getElementById('pdf-container').innerHTML =
          '<div class="text-center py-20 text-white/50"><div class="text-5xl mb-4">⚠️</div><p>Gagal memuat PDF. Pastikan Anda memiliki akses peminjaman.</p><a href="{{ route("ebooks.show", $ebook->slug) }}" class="mt-4 inline-block text-primary-400 hover:text-primary-300">← Kembali ke detail</a></div>';
      }
    },

    async renderPage(num) {
      const page    = await this.pdfDoc.getPage(num);
      const vp      = page.getViewport({ scale: this.scale });
      const canvas  = document.getElementById('pdf-canvas');
      canvas.height = vp.height;
      canvas.width  = vp.width;
      await page.render({ canvasContext: canvas.getContext('2d'), viewport: vp }).promise;
      this.currentPage = num;
      this.inputPage   = num;
      this.scheduleProgressSave();
    },

    async prevPage() {
      if (this.currentPage <= 1) return;
      await this.renderPage(this.currentPage - 1);
    },

    async nextPage() {
      if (this.currentPage >= this.totalPages) return;
      await this.renderPage(this.currentPage + 1);
    },

    async goToPage(p) {
      p = parseInt(p);
      if (p >= 1 && p <= this.totalPages) await this.renderPage(p);
    },

    async zoomIn()  { this.scale = Math.min(3, this.scale + 0.2); await this.renderPage(this.currentPage); },
    async zoomOut() { this.scale = Math.max(0.5, this.scale - 0.2); await this.renderPage(this.currentPage); },

    toggleFullscreen() {
      if (!document.fullscreenElement) document.getElementById('pdf-container').requestFullscreen();
      else document.exitFullscreen();
    },

    scheduleProgressSave() {
      clearTimeout(this.saveTimer);
      this.saveTimer = setTimeout(() => this.saveProgress(), 3000);
    },

    async saveProgress() {
      @auth
      try {
        await fetch('{{ route("ebooks.progress", $ebook) }}', {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
          body: JSON.stringify({ page: this.currentPage, total_pages: this.totalPages }),
        });
      } catch(e) {}
      @endauth
    }
  }
}

// Keyboard shortcuts
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight' || e.key === 'ArrowDown') document.querySelector('[x-data]').__x.$data.nextPage();
  if (e.key === 'ArrowLeft'  || e.key === 'ArrowUp')   document.querySelector('[x-data]').__x.$data.prevPage();
});
</script>
@endsection
