<?php

use App\Models\BiayaOperasional;
use App\Models\Trip;
use Livewire\Volt\Component;

new class extends Component
{
    public $selectedBiayaId = null;

    public $id_trip = '';

    public $tanggal = '';

    public $jenis_biaya = '';

    public $nominal = '';

    public $keterangan = '';

    public $showEdit = false;

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'id_trip' => ['required', 'exists:trip,id_trip'],
            'tanggal' => ['required', 'date'],
            'jenis_biaya' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function prepareCreate(): void
    {
        $this->resetForm();
    }

    public function create(): void
    {
        $this->validate();

        BiayaOperasional::create([
            'id_trip' => $this->id_trip,
            'tanggal' => $this->tanggal,
            'jenis_biaya' => $this->jenis_biaya,
            'nominal' => $this->nominal,
            'keterangan' => $this->keterangan,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data biaya operasional berhasil ditambahkan.';
        $this->dispatch('hide-biaya-modals');
    }

    public function edit(int $id): void
    {
        $biaya = BiayaOperasional::findOrFail($id);

        $this->selectedBiayaId = $biaya->id_biaya;
        $this->id_trip = (string) $biaya->id_trip;
        $this->tanggal = $biaya->tanggal->format('Y-m-d');
        $this->jenis_biaya = $biaya->jenis_biaya;
        $this->nominal = (string) $biaya->nominal;
        $this->keterangan = $biaya->keterangan ?? '';
        $this->showEdit = true;
        $this->successMessage = null;

        $this->dispatch('show-edit-biaya-modal');
    }

    public function update(): void
    {
        $this->validate();

        $biaya = BiayaOperasional::findOrFail($this->selectedBiayaId);
        $biaya->update([
            'id_trip' => $this->id_trip,
            'tanggal' => $this->tanggal,
            'jenis_biaya' => $this->jenis_biaya,
            'nominal' => $this->nominal,
            'keterangan' => $this->keterangan,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data biaya operasional berhasil diperbarui.';
        $this->dispatch('hide-biaya-modals');
    }

    public function delete(int $id): void
    {
        $biaya = BiayaOperasional::findOrFail($id);
        $biaya->delete();

        $this->successMessage = 'Data biaya operasional berhasil dihapus.';

        if ($this->selectedBiayaId === $id) {
            $this->resetForm();
            $this->dispatch('hide-biaya-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-biaya-modals');
    }

    protected function resetForm(): void
    {
        $this->selectedBiayaId = null;
        $this->id_trip = '';
        $this->tanggal = '';
        $this->jenis_biaya = '';
        $this->nominal = '';
        $this->keterangan = '';
        $this->showEdit = false;
    }

    public function with(): array
    {
        return [
            'biayas' => BiayaOperasional::query()
                ->with(['trip.supir', 'trip.tarif'])
                ->orderByDesc('tanggal')
                ->get(),
            'trips' => Trip::query()
                ->with(['supir'])
                ->orderByDesc('tanggal_trip')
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

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
      <strong>Total biaya operasional:</strong> {{ $biayas->count() }}
    </div>
    <button
      type="button"
      class="btn btn-primary btn-sm"
      data-toggle="modal"
      data-target="#modalTambahBiaya"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahBiaya" tabindex="-1" role="dialog" aria-labelledby="modalTambahBiayaLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahBiayaLabel">Tambah Biaya Operasional</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.admin.operasional._form-fields')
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

  <div class="modal fade" id="modalEditBiaya" tabindex="-1" role="dialog" aria-labelledby="modalEditBiayaLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditBiayaLabel">Edit Biaya Operasional</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.admin.operasional._form-fields')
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
          <th>Tanggal</th>
          <th>Trip / Muatan</th>
          <th>Jenis Biaya</th>
          <th>Nominal</th>
          <th>Keterangan</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($biayas as $biaya)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $biaya->tanggal->format('d/m/Y') }}</td>
            <td>
              Trip #{{ $biaya->id_trip }}
              @if ($biaya->trip)
                <br><small class="text-muted">{{ $biaya->trip->muatan }}</small>
              @endif
            </td>
            <td>{{ $biaya->jenis_biaya }}</td>
            <td>Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</td>
            <td>{{ $biaya->keterangan ?: '-' }}</td>
            <td>
              <button type="button" wire:click="edit({{ $biaya->id_biaya }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $biaya->id_biaya }})"
                wire:confirm="Yakin ingin menghapus biaya operasional ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">Belum ada data biaya operasional</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@script
<script>
  $wire.on('show-edit-biaya-modal', () => {
    $('#modalEditBiaya').modal('show');
  });

  $wire.on('hide-biaya-modals', () => {
    $('#modalTambahBiaya').modal('hide');
    $('#modalEditBiaya').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditBiaya').modal('show');
    }
  });
</script>
@endscript
