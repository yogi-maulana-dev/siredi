@extends('layouts.admin')
@section('title','Approval Dokumen')
@section('breadcrumb')<span class="text-gray-900 font-medium">Approval Dokumen</span>@endsection

@section('content')
<div class="space-y-5">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Approval Dokumen</h1>
      <p class="text-sm text-gray-500 mt-0.5">
        <span class="font-semibold text-orange-600">{{ $documents->total() }}</span> dokumen menunggu persetujuan
      </p>
    </div>
    {{-- Bulk approve --}}
    <form method="POST" action="{{ route('admin.approvals.bulk-approve') }}" id="bulkForm">
      @csrf
      <button type="submit" id="bulkBtn" disabled
              onclick="return confirm('Approve semua dokumen yang dipilih?')"
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition disabled:opacity-40 disabled:cursor-not-allowed shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Approve Terpilih (<span id="selectedCount">0</span>)
      </button>
    </form>
  </div>

  {{-- Filters --}}
  <form method="GET" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..."
           class="flex-1 min-w-[200px] px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
    <select name="doc_type" class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-primary-500">
      <option value="">Semua Jenis</option>
      @foreach(['skripsi','tesis','disertasi','jurnal','laporan'] as $t)
      <option value="{{ $t }}" {{ request('doc_type')===$t?'selected':'' }}>{{ ucfirst($t) }}</option>
      @endforeach
    </select>
    <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-medium hover:bg-primary-700 transition">Filter</button>
    <a href="{{ route('admin.approvals.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">Reset</a>
  </form>

  {{-- Table --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-50 border-b border-gray-100">
            <th class="px-6 py-4 w-10">
              <input type="checkbox" id="checkAll" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
            </th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600">Dokumen</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Jenis</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Pengunggah</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Tanggal</th>
            <th class="text-right px-6 py-4 font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($documents as $doc)
          <tr class="hover:bg-orange-50/30 transition">
            <td class="px-6 py-4">
              <input type="checkbox" name="ids[]" form="bulkForm" value="{{ $doc->id }}"
                     class="doc-checkbox w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
            </td>
            <td class="px-4 py-4">
              <div class="flex items-center gap-3">
                @if($doc->cover_image)
                <img src="{{ asset('storage/'.$doc->cover_image) }}" class="w-10 h-14 object-cover rounded-lg flex-shrink-0 shadow-sm">
                @else
                <div class="w-10 h-14 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="text-lg">📄</span>
                </div>
                @endif
                <div class="min-w-0">
                  <p class="font-semibold text-gray-900 truncate max-w-[220px]">{{ $doc->title }}</p>
                  @if($doc->authors)<p class="text-xs text-gray-400 truncate">{{ $doc->authors }}</p>@endif
                </div>
              </div>
            </td>
            <td class="px-4 py-4">
              @if($doc->doc_type)
              <span class="px-2.5 py-1 text-xs font-semibold bg-orange-100 text-orange-700 rounded-full capitalize">{{ $doc->doc_type }}</span>
              @else <span class="text-gray-300 text-xs">—</span> @endif
            </td>
            <td class="px-4 py-4">
              <div class="flex items-center gap-2">
                <img src="{{ $doc->user->avatar_url ?? '' }}" class="w-7 h-7 rounded-full object-cover" onerror="this.style.display='none'">
                <div>
                  <p class="font-medium text-gray-900 text-xs">{{ $doc->user->name ?? '—' }}</p>
                  @if($doc->user?->study_program)<p class="text-xs text-gray-400">{{ $doc->user->study_program }}</p>@endif
                </div>
              </div>
            </td>
            <td class="px-4 py-4 whitespace-nowrap">
              <p class="text-xs font-medium text-gray-700">{{ $doc->created_at->format('d M Y') }}</p>
              <p class="text-xs text-gray-400">{{ $doc->created_at->diffForHumans() }}</p>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.approvals.show', $doc) }}"
                   class="px-3 py-1.5 text-xs font-semibold bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">Detail</a>
                <form method="POST" action="{{ route('admin.approvals.approve', $doc) }}" class="inline">
                  @csrf
                  <button type="submit" class="px-3 py-1.5 text-xs font-semibold bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">✓ Approve</button>
                </form>
                <a href="{{ route('admin.approvals.show', $doc) }}#reject"
                   class="px-3 py-1.5 text-xs font-semibold bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">✗ Tolak</a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center py-16 text-gray-400">
            <div class="text-4xl mb-2">🎉</div>
            <p class="font-medium">Tidak ada dokumen yang menunggu approval</p>
            <p class="text-xs mt-1">Semua sudah diproses!</p>
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($documents->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $documents->links() }}</div>
    @endif
  </div>
</div>

@section('scripts')
<script>
const checkAll = document.getElementById('checkAll');
const boxes    = document.querySelectorAll('.doc-checkbox');
const bulkBtn  = document.getElementById('bulkBtn');
const countEl  = document.getElementById('selectedCount');

function updateBulk() {
  const checked = [...boxes].filter(b => b.checked).length;
  countEl.textContent = checked;
  bulkBtn.disabled = checked === 0;
}

checkAll.addEventListener('change', () => { boxes.forEach(b => b.checked = checkAll.checked); updateBulk(); });
boxes.forEach(b => b.addEventListener('change', updateBulk));
</script>
@endsection
@endsection
