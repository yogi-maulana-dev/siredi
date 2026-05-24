@extends('layouts.admin')
@section('title','Manajemen Peminjaman')
@section('breadcrumb')<span class="text-gray-900 font-medium">Peminjaman E-Book</span>@endsection

@section('content')
<div class="space-y-5">
  <div>
    <h1 class="text-2xl font-bold text-gray-900">Manajemen Peminjaman</h1>
    <p class="text-sm text-gray-500 mt-0.5">Kelola peminjaman e-book mahasiswa</p>
  </div>

  {{-- Stat Cards --}}
  <div class="grid grid-cols-3 gap-4">
    @foreach([
      ['label'=>'Pinjam Aktif', 'val'=>$stats['active'],  'color'=>'text-green-600','bg'=>'bg-green-50'],
      ['label'=>'Terlambat',    'val'=>$stats['overdue'],  'color'=>'text-red-600',  'bg'=>'bg-red-50'],
      ['label'=>'Dikembalikan', 'val'=>$stats['returned'], 'color'=>'text-gray-600', 'bg'=>'bg-gray-50'],
    ] as $s)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center">
      <p class="text-3xl font-bold {{ $s['color'] }}">{{ number_format($s['val']) }}</p>
      <p class="text-sm text-gray-500 mt-1">{{ $s['label'] }}</p>
    </div>
    @endforeach
  </div>

  {{-- Filters --}}
  <form method="GET" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengguna atau e-book..."
           class="flex-1 min-w-[200px] px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
    <select name="status" class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-primary-500">
      <option value="">Semua Status</option>
      <option value="active"   {{ request('status')==='active'?'selected':'' }}>Aktif</option>
      <option value="overdue"  {{ request('status')==='overdue'?'selected':'' }}>Terlambat</option>
      <option value="returned" {{ request('status')==='returned'?'selected':'' }}>Dikembalikan</option>
    </select>
    <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-medium hover:bg-primary-700 transition">Filter</button>
    <a href="{{ route('admin.loans.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50 transition">Reset</a>
  </form>

  {{-- Table --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-50 border-b border-gray-100">
            <th class="text-left px-6 py-4 font-semibold text-gray-600">Peminjam</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600">E-Book</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Kode</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Dipinjam</th>
            <th class="text-left px-4 py-4 font-semibold text-gray-600 whitespace-nowrap">Jatuh Tempo</th>
            <th class="text-center px-4 py-4 font-semibold text-gray-600">Status</th>
            <th class="text-right px-6 py-4 font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($loans as $loan)
          @php
          $isOverdue = $loan->status === 'active' && $loan->due_date < now();
          $badge = match(true) {
            $loan->status === 'returned'  => 'bg-gray-100 text-gray-600',
            $loan->status === 'cancelled' => 'bg-slate-100 text-slate-600',
            $isOverdue                    => 'bg-red-100 text-red-700',
            default                       => 'bg-green-100 text-green-700',
          };
          $label = match(true) {
            $loan->status === 'returned'  => 'Dikembalikan',
            $loan->status === 'cancelled' => 'Dibatalkan',
            $isOverdue                    => '⚠ Terlambat',
            default                       => 'Aktif',
          };
          @endphp
          <tr class="{{ $isOverdue ? 'bg-red-50/30' : 'hover:bg-gray-50' }} transition">
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <img src="{{ $loan->user->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                <div>
                  <p class="font-medium text-gray-900 text-xs">{{ $loan->user->name }}</p>
                  <p class="text-xs text-gray-400">{{ $loan->user->nim ?? $loan->user->email }}</p>
                </div>
              </div>
            </td>
            <td class="px-4 py-4 max-w-[180px]">
              <p class="font-medium text-gray-900 truncate text-xs">{{ $loan->ebook->title }}</p>
              <p class="text-xs text-gray-400 truncate">{{ $loan->ebook->author }}</p>
            </td>
            <td class="px-4 py-4">
              <span class="font-mono text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded">{{ $loan->loan_code }}</span>
            </td>
            <td class="px-4 py-4 text-xs text-gray-600 whitespace-nowrap">{{ $loan->borrowed_at->format('d M Y') }}</td>
            <td class="px-4 py-4 text-xs whitespace-nowrap {{ $isOverdue ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
              {{ $loan->due_date->format('d M Y') }}
            </td>
            <td class="px-4 py-4 text-center">
              <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $badge }}">{{ $label }}</span>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center justify-end gap-2">
                @if($loan->status === 'active')
                <form method="POST" action="{{ route('admin.loans.return', $loan) }}" class="inline">
                  @csrf
                  <button type="submit" class="px-3 py-1.5 text-xs font-semibold bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition"
                          onclick="return confirm('Tandai sebagai dikembalikan?')">↩ Return</button>
                </form>
                <form method="POST" action="{{ route('admin.loans.extend', $loan) }}" class="inline flex items-center gap-1">
                  @csrf
                  <input type="number" name="days" value="7" min="1" max="30"
                         class="w-12 px-1.5 py-1 text-xs border border-gray-200 rounded-lg text-center">
                  <button type="submit" class="px-2 py-1.5 text-xs font-semibold bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">+hr</button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center py-16 text-gray-400">
            <div class="text-4xl mb-2">📋</div>
            <p>Belum ada data peminjaman</p>
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($loans->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $loans->links() }}</div>
    @endif
  </div>
</div>
@endsection
