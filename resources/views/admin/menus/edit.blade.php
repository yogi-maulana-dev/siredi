@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-edit"></i> Edit Menu</h2>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.update', $menu) }}">
                    @csrf
                    @method('PUT')

                    <!-- Label -->
                    <div class="mb-3">
                        <label for="label" class="form-label">
                            <i class="fas fa-heading"></i> Label Menu <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('label') is-invalid @enderror" 
                               id="label" name="label" placeholder="Contoh: Beranda, Dokumen, dll"
                               value="{{ old('label', $menu->label) }}" required>
                        @error('label')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Icon -->
                    <div class="mb-3">
                        <label for="icon" class="form-label">
                            <i class="fas fa-icons"></i> Icon (Font Awesome)
                        </label>
                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                               id="icon" name="icon" placeholder="Contoh: fas fa-home"
                               value="{{ old('icon', $menu->icon) }}">
                        <small class="form-text text-muted">
                            Lihat <a href="https://fontawesome.com/icons" target="_blank">Font Awesome Icons</a>
                        </small>
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Route -->
                    <div class="mb-3">
                        <label for="route" class="form-label">
                            <i class="fas fa-route"></i> Route Name
                        </label>
                        <input type="text" class="form-control @error('route') is-invalid @enderror" 
                               id="route" name="route" placeholder="Contoh: home, admin.documents.index"
                               value="{{ old('route', $menu->route) }}">
                        <small class="form-text text-muted">
                            Kosongkan jika menu hanya untuk separator/header
                        </small>
                        @error('route')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Permission -->
                    <div class="mb-3">
                        <label for="permission" class="form-label">
                            <i class="fas fa-lock"></i> Permission/Role
                        </label>
                        <input type="text" class="form-control @error('permission') is-invalid @enderror" 
                               id="permission" name="permission" placeholder="Contoh: admin, lecturer, view_documents"
                               value="{{ old('permission', $menu->permission) }}">
                        <small class="form-text text-muted">
                            Kosongkan untuk public (semua orang bisa lihat). Format: role atau permission name
                        </small>
                        @error('permission')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Parent Menu -->
                    <div class="mb-3">
                        <label for="parent_id" class="form-label">
                            <i class="fas fa-sitemap"></i> Parent Menu (Submenu)
                        </label>
                        <select class="form-select @error('parent_id') is-invalid @enderror" 
                                id="parent_id" name="parent_id">
                            <option value="">-- Tidak ada (Menu utama) --</option>
                            @foreach($parentMenus as $parentMenu)
                                <option value="{{ $parentMenu->id }}" 
                                        {{ old('parent_id', $menu->parent_id) == $parentMenu->id ? 'selected' : '' }}>
                                    {{ $parentMenu->label }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Order -->
                    <div class="mb-3">
                        <label for="order" class="form-label">
                            <i class="fas fa-arrows-alt-v"></i> Urutan <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror" 
                               id="order" name="order" value="{{ old('order', $menu->order) }}" min="0" required>
                        <small class="form-text text-muted">
                            Nomor lebih kecil muncul di awal
                        </small>
                        @error('order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" 
                                   name="is_active" value="1" {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                <i class="fas fa-check"></i> Aktif (Tampilkan di menu)
                            </label>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui Menu
                        </button>
                        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Sidebar -->
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Info Menu</h5>
            </div>
            <div class="card-body small">
                <p><strong>Dibuat:</strong> {{ $menu->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Diperbarui:</strong> {{ $menu->updated_at->format('d/m/Y H:i') }}</p>
                
                @if($menu->children->count() > 0)
                    <div class="mt-3">
                        <h6>Submenus:</h6>
                        <ul class="small">
                            @foreach($menu->children as $child)
                                <li>{{ $child->label }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
