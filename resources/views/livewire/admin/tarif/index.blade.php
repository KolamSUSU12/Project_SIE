<?php

use App\Models\Tarif;
use Livewire\Volt\Component;

new class extends Component
{
    public $selectedTarifId = null;

    public $asal = '';

    public $tujuan = '';

    public $tarif_perjalanan = '';

    public $keterangan = '';

    public $showEdit = false;

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'asal' => ['required', 'string', 'max:255'],
            'tujuan' => ['required', 'string', 'max:255'],
            'tarif_perjalanan' => ['required', 'numeric', 'min:0'],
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

        Tarif::create([
            'asal' => $this->asal,
            'tujuan' => $this->tujuan,
            'tarif_perjalanan' => $this->tarif_perjalanan,
            'keterangan' => $this->keterangan,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data tarif berhasil ditambahkan.';
        $this->dispatch('hide-tarif-modals');
    }

    public function edit(int $id): void
    {
        $tarif = Tarif::findOrFail($id);

        $this->selectedTarifId = $tarif->id_tarif;
        $this->asal = $tarif->asal;
        $this->tujuan = $tarif->tujuan;
        $this->tarif_perjalanan = (string) $tarif->tarif_perjalanan;
        $this->keterangan = $tarif->keterangan ?? '';
        $this->showEdit = true;
        $this->successMessage = null;

        $this->dispatch('show-edit-tarif-modal');
    }

    public function update(): void
    {
        $this->validate();

        $tarif = Tarif::findOrFail($this->selectedTarifId);
        $tarif->update([
            'asal' => $this->asal,
            'tujuan' => $this->tujuan,
            'tarif_perjalanan' => $this->tarif_perjalanan,
            'keterangan' => $this->keterangan,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data tarif berhasil diperbarui.';
        $this->dispatch('hide-tarif-modals');
    }

    public function delete(int $id): void
    {
        $tarif = Tarif::findOrFail($id);

        if ($tarif->trips()->exists()) {
            $this->addError('delete', 'Tarif tidak dapat dihapus karena masih digunakan pada data trip.');

            return;
        }

        $tarif->delete();

        $this->successMessage = 'Data tarif berhasil dihapus.';

        if ($this->selectedTarifId === $id) {
            $this->resetForm();
            $this->dispatch('hide-tarif-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-tarif-modals');
    }

    protected function resetForm(): void
    {
        $this->selectedTarifId = null;
        $this->asal = '';
        $this->tujuan = '';
        $this->tarif_perjalanan = '';
        $this->keterangan = '';
        $this->showEdit = false;
        $this->resetErrorBag();
    }

    public function with(): array
    {
        return [
            'tarifs' => Tarif::query()
                ->orderBy('asal')
                ->orderBy('tujuan')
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
      <strong>Total tarif:</strong> {{ $tarifs->count() }}
    </div>
    <button
      type="button"
      class="btn btn-primary btn-sm"
      data-toggle="modal"
      data-target="#modalTambahTarif"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahTarif" tabindex="-1" role="dialog" aria-labelledby="modalTambahTarifLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahTarifLabel">Tambah Tarif</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.admin.tarif._form-fields')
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

  <div class="modal fade" id="modalEditTarif" tabindex="-1" role="dialog" aria-labelledby="modalEditTarifLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditTarifLabel">Edit Tarif</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.admin.tarif._form-fields')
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
          <th>Asal</th>
          <th>Tujuan</th>
          <th>Ongkos</th>
          <th>Keterangan</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($tarifs as $tarif)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $tarif->asal }}</td>
            <td>{{ $tarif->tujuan }}</td>
            <td>
              @if ($tarif->hasPerTripCapacityPricing())
                -
              @else
                Rp {{ number_format($tarif->tarif_perjalanan, 0, ',', '.') }}/ton
              @endif
            </td>
            <td>{{ $tarif->keterangan ?: '-' }}</td>
            <td>
              <button type="button" wire:click="edit({{ $tarif->id_tarif }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $tarif->id_tarif }})"
                wire:confirm="Yakin ingin menghapus tarif ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center">Belum ada data tarif</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@script
<script>
  $wire.on('show-edit-tarif-modal', () => {
    $('#modalEditTarif').modal('show');
  });

  $wire.on('hide-tarif-modals', () => {
    $('#modalTambahTarif').modal('hide');
    $('#modalEditTarif').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditTarif').modal('show');
    }
  });
</script>
@endscript
