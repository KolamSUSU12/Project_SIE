<?php

use App\Models\Supir;
use Livewire\Volt\Component;

new class extends Component
{
    public $selectedSupirId = null;

    public $nama_supir = '';

    public $no_hp = '';

    public $alamat = '';

    public $nomor_polisi = '';

    public $kapasitas_truk = '';

    public $status = 'aktif';

    public $showEdit = false;

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'nama_supir' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'nomor_polisi' => ['nullable', 'string', 'max:20'],
            'kapasitas_truk' => ['nullable', 'integer', 'in:26,27,28,29,30'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    public function prepareCreate(): void
    {
        $this->resetForm();
    }

    public function create(): void
    {
        $this->validate();

        Supir::create([
            'nama_supir' => $this->nama_supir,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat,
            'nomor_polisi' => $this->nomor_polisi,
            'kapasitas_truk' => $this->kapasitas_truk,
            'status' => $this->status,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data supir berhasil ditambahkan.';
        $this->dispatch('hide-supir-modals');
    }

    public function edit(int $id): void
    {
        $supir = Supir::findOrFail($id);

        $this->selectedSupirId = $supir->id_supir;
        $this->nama_supir = $supir->nama_supir;
        $this->no_hp = $supir->no_hp ?? '';
        $this->alamat = $supir->alamat ?? '';
        $this->nomor_polisi = $supir->nomor_polisi ?? '';
        $this->kapasitas_truk = $supir->kapasitas_truk ?? '';
        $this->status = $supir->status;
        $this->showEdit = true;
        $this->successMessage = null;

        $this->dispatch('show-edit-supir-modal');
    }

    public function update(): void
    {
        $this->validate();

        $supir = Supir::findOrFail($this->selectedSupirId);
        $supir->update([
            'nama_supir' => $this->nama_supir,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat,
            'nomor_polisi' => $this->nomor_polisi,
          'kapasitas_truk' => $this->kapasitas_truk,
            'status' => $this->status,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data supir berhasil diperbarui.';
        $this->dispatch('hide-supir-modals');
    }

    public function delete(int $id): void
    {
        $supir = Supir::findOrFail($id);

        if ($supir->trips()->exists()) {
            $this->addError('delete', 'Supir tidak dapat dihapus karena masih digunakan pada data trip.');

            return;
        }

        $supir->delete();

        $this->successMessage = 'Data supir berhasil dihapus.';

        if ($this->selectedSupirId === $id) {
            $this->resetForm();
            $this->dispatch('hide-supir-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-supir-modals');
    }

    protected function resetForm(): void
    {
        $this->selectedSupirId = null;
        $this->nama_supir = '';
        $this->no_hp = '';
        $this->alamat = '';
        $this->nomor_polisi = '';
        $this->kapasitas_truk = '';
        $this->status = 'aktif';
        $this->showEdit = false;
        $this->resetErrorBag();
    }

    public function with(): array
    {
        return [
            'supirs' => Supir::query()
                ->orderBy('nama_supir')
                ->get(),
        ];
    }
};

?>

<div>
  @if ($successMessage)
    <div class="alert alert-success alert-dismissible" data-success-message>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
      {{ $successMessage }}
    </div>
  @endif

  @error('delete')
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
      {{ $message }}
    </div>
  @enderror

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
      <strong>Total supir:</strong> {{ $supirs->count() }}
    </div>
    <button
      type="button"
      class="btn btn-primary btn-sm"
      data-toggle="modal"
      data-target="#modalTambahSupir"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahSupir" tabindex="-1" role="dialog" aria-labelledby="modalTambahSupirLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahSupirLabel">Tambah Supir</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.superadmin.supir._form-fields')
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
              <i class="fas fa-times mr-1"></i> Batal
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              <i class="fas fa-save mr-1"></i> Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditSupir" tabindex="-1" role="dialog" aria-labelledby="modalEditSupirLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditSupirLabel">Edit Supir</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.superadmin.supir._form-fields')
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" wire:click="cancelEdit">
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

  <div class="table-responsive">
    <table class="table table-sm table-bordered">
      <thead>
        <tr>
          <th style="width: 50px">No</th>
          <th>Nama Supir</th>
          <th>No. HP</th>
            <th>Nomor Polisi</th>
          <th>Kapasitas Truk</th>
          <th>Alamat</th>
          <th>Status</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($supirs as $supir)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $supir->nama_supir }}</td>
            <td>{{ $supir->no_hp ?: '-' }}</td>
            <td>{{ $supir->nomor_polisi ?: '-' }}</td>
            <td>
              @php
                $kapasitasMap = [
                  26 => '26 - 27 ton',
                  27 => '27 - 28 ton',
                  28 => '28 - 29 ton',
                  29 => '29 - 30 ton',
                  30 => '30 - 31 ton',
                ];
              @endphp
              {{ $kapasitasMap[$supir->kapasitas_truk] ?? '-' }}
            </td>
            <td>{{ $supir->alamat ?: '-' }}</td>
            <td>
              <span class="badge badge-{{ $supir->status === 'aktif' ? 'success' : 'secondary' }}">
                {{ ucfirst($supir->status) }}
              </span>
            </td>
            <td>
              <button type="button" wire:click="edit({{ $supir->id_supir }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $supir->id_supir }})"
                wire:confirm="Yakin ingin menghapus supir ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center">Belum ada data supir</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@script
<script>
  $wire.on('show-edit-supir-modal', () => {
    $('#modalEditSupir').modal('show');
  });

  $wire.on('hide-supir-modals', () => {
    $('#modalTambahSupir').modal('hide');
    $('#modalEditSupir').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditSupir').modal('show');
    }
  });
</script>
@endscript
