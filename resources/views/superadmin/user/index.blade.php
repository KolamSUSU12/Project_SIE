@extends('layouts.app')

@section('menuSuperadminUser', 'active')

@php
    $title = 'Daftar User';
@endphp

@section('content')
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>
            <i class="fas fa-user mr-2"></i> {{ $title }}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">
              <i class="fas fa-home mr-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item active"> <i class="fas fa-user mr-1"></i> {{ $title }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-body">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
            {{ session('success') }}
          </div>
        @endif

        <div class="mb-3 d-flex justify-content-between align-items-center">
          <div>
            <strong>Total pengguna:</strong> {{ $users->count() }}
          </div>
          <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahUser">
            <i class="fas fa-plus mr-1"></i> Tambah Data
          </button>
        </div>

        <div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalTambahUserLabel">Tambah User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form method="POST" action="{{ route('superadmin.user.store') }}">
                @csrf
                <div class="modal-body">
                  <div class="form-group">
                    <label for="nama">Nama</label>
                    <input id="nama" type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                    @error('nama') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group mb-0">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-control @error('role') is-invalid @enderror">
                      <option value="">Pilih role</option>
                      <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner</option>
                      <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                      <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                      <option value="pimpinan" {{ old('role') === 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                    </select>
                    @error('role') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                  </button>
                  <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-save mr-1"></i> Simpan User
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog" aria-labelledby="modalEditUserLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditUserLabel">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form id="formEditUser" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="_user_id" id="editUserId" value="{{ old('_user_id') }}">
                <div class="modal-body">
                  <div class="form-group">
                    <label for="editNama">Nama</label>
                    <input id="editNama" type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                    @error('nama') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input id="editEmail" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group mb-0">
                    <label for="editRole">Role</label>
                    <select id="editRole" name="role" class="form-control @error('role') is-invalid @enderror">
                      <option value="">Pilih role</option>
                        <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner</option>
                      <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                      <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                      <option value="pimpinan" {{ old('role') === 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                    </select>
                    @error('role') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                  </button>
                  <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="table-responsive mb-4">
          <table class="table table-sm table-bordered">
            <thead>
              <tr>
                <th style="width: 50px">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th style="width: 180px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $user->nama }}</td>
                  <td>{{ $user->email }}</td>
                  <td>{{ ucfirst($user->role) }}</td>
                  <td>
                    <button
                      type="button"
                      class="btn btn-sm btn-warning mr-1"
                      data-toggle="modal"
                      data-target="#modalEditUser"
                      data-id="{{ $user->id }}"
                      data-nama="{{ e($user->nama) }}"
                      data-email="{{ e($user->email) }}"
                      data-role="{{ e($user->role) }}"
                      data-url="{{ route('superadmin.user.update', $user) }}"
                    >
                      <i class="fas fa-edit"></i>
                    </button>
                    <form method="POST" action="{{ route('superadmin.user.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center">Tidak ada data user</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </section>
</div>

@endsection

<div id="user-form-data" style="display:none;"
     data-has-errors="{{ $errors->any() ? '1' : '0' }}"
     data-is-update="{{ old('_method') === 'PUT' ? '1' : '0' }}"
     data-user-id="{{ old('_user_id') }}"
     data-nama="{{ old('nama') }}"
     data-email="{{ old('email') }}"
     data-role="{{ old('role') }}"
     data-update-url="{{ old('_user_id') ? route('superadmin.user.update', old('_user_id')) : '' }}">
</div>

@push('scripts')
<script>
  $(function () {
    const formData = document.getElementById('user-form-data');

    if (! formData) {
      return;
    }

    const hasErrors = formData.dataset.hasErrors === '1';
    const isUpdate = formData.dataset.isUpdate === '1';
    const editUserId = formData.dataset.userId;
    const editNama = formData.dataset.nama;
    const editEmail = formData.dataset.email;
    const editRole = formData.dataset.role;
    const updateUrl = formData.dataset.updateUrl;

    if (hasErrors && isUpdate && editUserId && updateUrl) {
      $('#formEditUser').attr('action', updateUrl);
      $('#editUserId').val(editUserId);
      $('#editNama').val(editNama);
      $('#editEmail').val(editEmail);
      $('#editRole').val(editRole);
      $('#modalEditUser').modal('show');
    } else if (hasErrors) {
      $('#modalTambahUser').modal('show');
    }
  });
</script>
@endpush