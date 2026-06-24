<div>
  @if (isset($successMessage) && $successMessage)
    <div class="alert alert-success alert-dismissible" data-success-message>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
      {{ $successMessage }}
    </div>
  @endif

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <strong>Total pengguna:</strong>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahUser">
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahUserLabel">Tambah Data</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            <div class="form-group">
              <label for="createNama">Nama</label>
              <input id="createNama" type="text" class="form-control @error('nama') is-invalid @enderror" wire:model.defer="nama">
              @error('nama') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
              <label for="createEmail">Email</label>
              <input id="createEmail" type="email" class="form-control @error('email') is-invalid @enderror" wire:model.defer="email">
              @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
              <label for="createPassword">Password</label>
              <input id="createPassword" type="password" class="form-control @error('password') is-invalid @enderror" wire:model.defer="password">
              @error('password') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
            </div>

            <div class="form-group mb-0">
              <label for="createRole">Role</label>
              <select id="createRole" class="form-control @error('role') is-invalid @enderror" wire:model.defer="role">
                <option value="">Pilih role</option>
                <option value="owner">Owner</option>
                <option value="superadmin">Superadmin</option>
                <option value="admin">Admin</option>
                <option value="pimpinan">Pimpinan</option>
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
        @forelse($users ?? [] as $user)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user['nama'] }}</td>
            <td>{{ $user['email'] }}</td>
            <td>{{ ucfirst($user['role']) }}</td>
            <td>
              <button wire:click="edit({{ $user['id'] }})" class="btn btn-sm btn-warning mr-1">
                <i class="fas fa-edit"></i>
              </button>
              <button wire:click="delete({{ $user['id'] }})" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?');">
                <i class="fas fa-trash"></i>
              </button>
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

  @if (!empty($showEdit))
    <div class="card card-outline card-warning">
      <div class="card-header">
        <h3 class="card-title">Edit User</h3>
      </div>
      <div class="card-body">
        <form wire:submit.prevent="update">
          <div class="row">
            <div class="col-md-4 form-group">
              <label for="editNama">Nama</label>
              <input id="editNama" type="text" class="form-control @error('nama') is-invalid @enderror" wire:model.defer="nama">
              @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-4 form-group">
              <label for="editEmail">Email</label>
              <input id="editEmail" type="email" class="form-control @error('email') is-invalid @enderror" wire:model.defer="email">
              @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-4 form-group">
              <label for="editRole">Role</label>
              <select id="editRole" class="form-control @error('role') is-invalid @enderror" wire:model.defer="role">
                <option value="">Pilih role</option>
                <option value="owner">Owner</option>
                <option value="superadmin">Superadmin</option>
                <option value="admin">Admin</option>
                <option value="pimpinan">Pimpinan</option>
              </select>
              @error('role') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
          </div>
          <div class="mt-2">
            <button type="submit" class="btn btn-success btn-sm">
              <i class="fas fa-save mr-1"></i> Simpan Perubahan
            </button>
            <button type="button" wire:click="cancelEdit" class="btn btn-secondary btn-sm ml-1">
              <i class="fas fa-times mr-1"></i> Batal
            </button>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>

<script>
    document.addEventListener('livewire:load', function () {
        Livewire.hook('message.processed', function () {
            const successAlert = document.querySelector('[data-success-message]');

            if (successAlert && window.jQuery) {
                window.jQuery('#modalTambahUser').modal('hide');
            }
        });
    });
</script>
