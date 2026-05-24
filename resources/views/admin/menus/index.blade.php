@extends('layouts.app')

@section('title', 'Manajemen Menu')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h2><i class="fas fa-bars"></i> Manajemen Menu</h2>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Menu
    </a>
</div>

<div class="card">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <span>Total: <strong>{{ $menus->count() }}</strong> menu items</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><i class="fas fa-heading"></i> Label</th>
                    <th><i class="fas fa-icons"></i> Icon</th>
                    <th><i class="fas fa-route"></i> Route</th>
                    <th><i class="fas fa-lock"></i> Permission</th>
                    <th><i class="fas fa-arrows-alt-v"></i> Order</th>
                    <th><i class="fas fa-check"></i> Status</th>
                    <th class="text-center"><i class="fas fa-cog"></i> Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr @if($menu->parent_id) class="table-light" @endif>
                        <td>
                            @if($menu->parent_id)
                                <span class="badge badge-light me-2">└─</span>
                            @endif
                            <strong>{{ $menu->label }}</strong>
                        </td>
                        <td>
                            @if($menu->icon)
                                <i class="{{ $menu->icon }}"></i> {{ $menu->icon }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($menu->route)
                                <code>{{ $menu->route }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($menu->permission)
                                <span class="badge bg-info">{{ $menu->permission }}</span>
                            @else
                                <span class="text-muted">Public</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $menu->order }}</span>
                        </td>
                        <td>
                            @if($menu->is_active)
                                <span class="badge bg-success"><i class="fas fa-check"></i> Aktif</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-times"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger delete-menu-btn" data-menu-id="{{ $menu->id }}" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    {{-- Display children --}}
                    @if($menu->children->count() > 0)
                        @foreach($menu->children as $child)
                            <tr style="background-color: #f9f9f9;">
                                <td style="padding-left: 40px;">
                                    <span class="badge badge-light me-2">└─</span>
                                    <strong>{{ $child->label }}</strong>
                                </td>
                                <td>
                                    @if($child->icon)
                                        <i class="{{ $child->icon }}"></i> {{ $child->icon }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($child->route)
                                        <code>{{ $child->route }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($child->permission)
                                        <span class="badge bg-info">{{ $child->permission }}</span>
                                    @else
                                        <span class="text-muted">Public</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $child->order }}</span>
                                </td>
                                <td>
                                    @if($child->is_active)
                                        <span class="badge bg-success"><i class="fas fa-check"></i> Aktif</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.menus.edit', $child) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger delete-menu-btn" data-menu-id="{{ $child->id }}" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox"></i> Belum ada menu items
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<script>
// Delete menu with confirmation using event delegation
document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-menu-btn')) {
        const menuId = e.target.closest('.delete-menu-btn').getAttribute('data-menu-id');
        if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
            const form = document.getElementById('deleteForm');
            form.action = '/admin/menus/' + menuId;
            form.submit();
        }
    }
});
</script>
@endsection
