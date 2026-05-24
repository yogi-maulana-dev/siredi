@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-users"></i> Manajemen User</h2>
</div>

<div class="card">
    <div class="card-header bg-light">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" 
                        placeholder="Cari user..." value="{{ request('search') }}">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Semua Role</option>
                        <option value="admin" @if(request('role') === 'admin') selected @endif>Admin</option>
                        <option value="lecturer" @if(request('role') === 'lecturer') selected @endif>Lecturer</option>
                        <option value="visitor" @if(request('role') === 'visitor') selected @endif>Visitor</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <small class="text-muted">Total: <strong>{{ $users->total() }}</strong> user</small>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><i class="fas fa-user"></i> Nama</th>
                    <th><i class="fas fa-envelope"></i> Email</th>
                    <th><i class="fas fa-phone"></i> No. Telp</th>
                    <th><i class="fas fa-shield"></i> Role</th>
                    <th><i class="fas fa-check"></i> Status</th>
                    <th><i class="fas fa-sign-in-alt"></i> Last Login</th>
                    <th class="text-center"><i class="fas fa-cog"></i> Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            @if($user->hasRole('admin'))
                                <span class="badge bg-danger"><i class="fas fa-crown"></i> Admin</span>
                            @elseif($user->hasRole('lecturer'))
                                <span class="badge bg-primary"><i class="fas fa-chalkboard-user"></i> Lecturer</span>
                            @else
                                <span class="badge bg-secondary">Visitor</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Active</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Inactive</span>
                            @endif
                        </td>
                        <td>
                            <small>{{ $user->last_login_at?->format('d M Y H:i') ?? 'Never' }}</small>
                            @if($user->last_login_ip)
                                <br><small class="text-muted">{{ $user->last_login_ip }}</small>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                data-bs-target="#roleModal" data-user-id="{{ $user->id }}" 
                                data-user-name="{{ $user->name }}" data-user-role="{{ $user->role }}">
                                <i class="fas fa-user-edit"></i> Edit Role
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox"></i> Tidak ada user ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="card-footer">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Role Change Modal -->
<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Role User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="roleForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p class="mb-3">
                        User: <strong id="userName"></strong>
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Pilih Role Baru</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="role" value="admin" id="roleAdmin">
                            <label class="form-check-label" for="roleAdmin">
                                <i class="fas fa-crown"></i> <strong>Admin</strong> - Akses penuh
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="role" value="lecturer" id="roleLecturer">
                            <label class="form-check-label" for="roleLecturer">
                                <i class="fas fa-chalkboard-user"></i> <strong>Lecturer</strong> - Upload dokumen
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="role" value="visitor" id="roleVisitor">
                            <label class="form-check-label" for="roleVisitor">
                                <i class="fas fa-user"></i> <strong>Visitor</strong> - Hanya baca
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ubah Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('roleModal').addEventListener('show.bs.modal', function(e) {
        const button = e.relatedTarget;
        const userId = button.dataset.userId;
        const userName = button.dataset.userName;
        const userRole = button.dataset.userRole;
        
        document.getElementById('userName').textContent = userName;
        document.getElementById('roleForm').action = `/admin/users/${userId}/role`;
        document.querySelector(`input[name="role"][value="${userRole}"]`).checked = true;
    });
</script>
@endsection
