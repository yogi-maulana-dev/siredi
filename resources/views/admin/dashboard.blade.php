@extends('layouts.admin')
@section('title','Dashboard')
@section('breadcrumb')<span class="text-gray-900 font-medium">Dashboard</span>@endsection
@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
      <p class="text-sm text-gray-500 mt-0.5">Selamat datang, <span class="font-semibold text-primary-600">{{ auth()->user()->name }}</span> 👋</p>
    </div>
    <a href="{{ route('admin.approvals.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-semibold hover:bg-primary-700 transition shadow-sm">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      Review Dokumen
      @if($stats['pending_approval']>0)<span class="bg-white/25 px-1.5 py-0.5 rounded-full text-xs font-bold">{{ $stats['pending_approval'] }}</span>@endif
    </a>
  </div>

  {{-- Stat Cards --}}
  @php
  $cards=[
    ['label'=>'Total Pengguna',   'val'=>number_format($stats['total_users']),    'sub'=>'+'.$stats['new_users_month'].' bulan ini','e'=>'👥','bg'=>'bg-blue-50',  'tx'=>'text-blue-600'],
    ['label'=>'Dokumen',          'val'=>number_format($stats['total_documents']),'sub'=>$stats['pending_approval'].' pending',       'e'=>'📄','bg'=>'bg-indigo-50','tx'=>'text-indigo-600'],
    ['label'=>'E-Book',           'val'=>number_format($stats['total_ebooks']),   'sub'=>'Total koleksi',                            'e'=>'📚','bg'=>'bg-emerald-50','tx'=>'text-emerald-600'],
    ['label'=>'Pinjam Aktif',     'val'=>number_format($stats['active_loans']),   'sub'=>$stats['overdue_loans'].' terlambat',       'e'=>'🔖','bg'=>'bg-amber-50', 'tx'=>'text-amber-600'],
    ['label'=>'Total Views',      'val'=>number_format($stats['total_views']),    'sub'=>'Semua konten',                             'e'=>'👁️','bg'=>'bg-purple-50','tx'=>'text-purple-600'],
    ['label'=>'Total Unduhan',    'val'=>number_format($stats['total_downloads']),'sub'=>'Semua konten',                             'e'=>'⬇️','bg'=>'bg-teal-50',  'tx'=>'text-teal-600'],
    ['label'=>'Terlambat',        'val'=>number_format($stats['overdue_loans']),  'sub'=>'Perlu tindakan',                           'e'=>'⚠️','bg'=>'bg-red-50',   'tx'=>'text-red-600'],
    ['label'=>'User Baru',        'val'=>number_format($stats['new_users_month']),'sub'=>'Bulan ini',                                'e'=>'✨','bg'=>'bg-pink-50',  'tx'=>'text-pink-600'],
  ];
  @endphp
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
      <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
          <p class="text-xs text-gray-500 font-medium">{{ $c['label'] }}</p>
          <p class="text-2xl font-bold text-gray-900 mt-1">{{ $c['val'] }}</p>
          <p class="text-xs text-gray-400 mt-1">{{ $c['sub'] }}</p>
        </div>
        <div class="{{ $c['bg'] }} w-11 h-11 rounded-xl flex items-center justify-center text-xl flex-shrink-0">{{ $c['e'] }}</div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- Charts --}}
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
      <h2 class="font-semibold text-gray-900 mb-1">Aktivitas 6 Bulan Terakhir</h2>
      <p class="text-xs text-gray-400 mb-4">Dokumen diupload vs peminjaman e-book</p>
      <canvas id="actChart" class="max-h-64"></canvas>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
      <h2 class="font-semibold text-gray-900 mb-1">Distribusi Pengguna</h2>
      <p class="text-xs text-gray-400 mb-4">Berdasarkan role</p>
      <canvas id="roleChart" class="max-h-48"></canvas>
      @php $rc=['admin'=>'#ef4444','librarian'=>'#3b82f6','lecturer'=>'#8b5cf6','mahasiswa'=>'#16a34a','visitor'=>'#f59e0b'] @endphp
      <div class="mt-4 space-y-2">
        @foreach($usersByRole as $role => $cnt)
        <div class="flex items-center justify-between text-sm">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" style="background:{{ $rc[$role]??'#6b7280' }}"></span>
            <span class="text-gray-600 capitalize">{{ $role }}</span>
          </div>
          <span class="font-semibold text-gray-900">{{ number_format($cnt) }}</span>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Tables --}}
  <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Pending Approval --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-900">Menunggu Approval</h2>
        <a href="{{ route('admin.approvals.index') }}" class="text-xs text-primary-600 font-medium hover:text-primary-700">Lihat semua →</a>
      </div>
      @forelse($pendingDocs as $doc)
      <div class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 border-b border-gray-50 last:border-0 transition">
        <div class="w-9 h-9 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
          <span class="text-orange-600 text-xs font-bold">{{ strtoupper(substr($doc->doc_type??'DOC',0,3)) }}</span>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-gray-900 truncate">{{ $doc->title }}</p>
          <p class="text-xs text-gray-400">{{ $doc->user->name??'-' }} · {{ $doc->created_at->diffForHumans() }}</p>
        </div>
        <a href="{{ route('admin.approvals.show',$doc) }}"
           class="px-3 py-1 text-xs font-medium bg-primary-50 text-primary-700 rounded-lg hover:bg-primary-100 transition flex-shrink-0">Review</a>
      </div>
      @empty
      <div class="py-12 text-center"><div class="text-3xl mb-2">🎉</div><p class="text-sm text-gray-400">Tidak ada yang perlu direview</p></div>
      @endforelse
    </div>

    {{-- Popular E-Books --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-900">E-Book Terpopuler</h2>
        <a href="{{ route('admin.ebooks.index') }}" class="text-xs text-primary-600 font-medium hover:text-primary-700">Kelola →</a>
      </div>
      @forelse($popularEbooks as $i => $eb)
      <div class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 border-b border-gray-50 last:border-0 transition">
        <span class="w-7 h-7 flex items-center justify-center text-sm font-bold rounded-full flex-shrink-0
          {{ $i===0?'bg-amber-100 text-amber-700':($i===1?'bg-slate-100 text-slate-600':'bg-gray-50 text-gray-400') }}">{{ $i+1 }}</span>
        @if($eb->cover_image)
          <img src="{{ asset('storage/'.$eb->cover_image) }}" class="w-8 h-11 object-cover rounded flex-shrink-0">
        @else
          <div class="w-8 h-11 bg-gradient-to-br from-primary-400 to-primary-700 rounded flex items-center justify-center flex-shrink-0 text-xs text-white">📚</div>
        @endif
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-gray-900 truncate">{{ $eb->title }}</p>
          <p class="text-xs text-gray-400 truncate">{{ $eb->author }}</p>
        </div>
        <div class="text-right flex-shrink-0">
          <p class="text-sm font-bold text-gray-900">{{ $eb->loan_count }}</p>
          <p class="text-xs text-gray-400">pinjam</p>
        </div>
      </div>
      @empty
      <div class="py-12 text-center"><div class="text-3xl mb-2">📚</div><p class="text-sm text-gray-400">Belum ada e-book</p></div>
      @endforelse
    </div>
  </div>

  {{-- Activity Log --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
      <h2 class="font-semibold text-gray-900">Log Aktivitas Terbaru</h2>
      <span class="text-xs text-gray-400">10 terakhir</span>
    </div>
    <div class="divide-y divide-gray-50">
      @forelse($recentActivities as $log)
      @php $ic=['login'=>'🔑','logout'=>'🚪','upload'=>'⬆️','download'=>'⬇️','view'=>'👁️','approve'=>'✅','reject'=>'❌','borrow'=>'📖','return'=>'↩️','update'=>'✏️','delete'=>'🗑️'] @endphp
      <div class="flex items-start gap-3 px-6 py-3 hover:bg-gray-50 transition">
        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm flex-shrink-0 mt-0.5">{{ $ic[$log->action]??'📋' }}</div>
        <div class="flex-1 min-w-0">
          <p class="text-sm text-gray-700"><span class="font-medium">{{ $log->user->name??'Guest' }}</span> · {{ $log->description??$log->action }}</p>
          <p class="text-xs text-gray-400 mt-0.5">{{ $log->created_at->diffForHumans() }} · {{ $log->ip_address }}</p>
        </div>
        <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600 capitalize flex-shrink-0">{{ $log->action }}</span>
      </div>
      @empty
      <div class="py-12 text-center"><p class="text-sm text-gray-400">Belum ada aktivitas</p></div>
      @endforelse
    </div>
  </div>

</div>
@endsection

@section('scripts')
<script>
new Chart(document.getElementById('actChart'),{type:'line',data:{labels:@json($chartLabels),datasets:[
  {label:'Dokumen',data:@json($monthlyDocs),borderColor:'#16a34a',backgroundColor:'rgba(22,163,74,.08)',tension:.4,fill:true,pointRadius:4,pointBackgroundColor:'#16a34a'},
  {label:'Peminjaman',data:@json($monthlyLoans),borderColor:'#3b82f6',backgroundColor:'rgba(59,130,246,.08)',tension:.4,fill:true,pointRadius:4,pointBackgroundColor:'#3b82f6'}
]},options:{responsive:true,interaction:{mode:'index',intersect:false},
  plugins:{legend:{position:'top',labels:{usePointStyle:true,pointStyleWidth:8}}},
  scales:{y:{beginAtZero:true,grid:{color:'#f3f4f6'},ticks:{precision:0}},x:{grid:{display:false}}}}});

const rd=@json($usersByRole);
new Chart(document.getElementById('roleChart'),{type:'doughnut',data:{
  labels:Object.keys(rd).map(r=>r.charAt(0).toUpperCase()+r.slice(1)),
  datasets:[{data:Object.values(rd),backgroundColor:['#ef4444','#3b82f6','#8b5cf6','#16a34a','#f59e0b'],borderWidth:0,hoverOffset:4}]
},options:{responsive:true,cutout:'65%',plugins:{legend:{display:false}}}});
</script>
@endsection
