<?php

use App\Models\Muatan;
use App\Models\Supir;
use Livewire\Volt\Component;

new class extends Component
{
    public $selectedId = null;
    public $id_supir = '';
    public $tonase_muat = '';
    public $tonase_bongkar = '';
    public $susut = '';
    public $biaya_dropdown = '';
    public $rute = '';
    public $tanggal_muatan = '';
    public $ongkos_angkut = '';
    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'tonase_muat' => ['required', 'integer', 'min:0'],
            'tonase_bongkar' => ['required', 'integer', 'min:0'],
            'id_supir' => ['required', 'exists:supir,id_supir'],
            'biaya_dropdown' => ['required', 'in:140000,62000'],
            'rute' => ['required', 'string'],
            'tanggal_muatan' => ['required', 'date'],
            'ongkos_angkut' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function updatedTonaseBongkar(): void
    {
        $this->calculateFields();
    }

    public function updatedTonaseMuat(): void
    {
        $this->calculateFields();

        if ($this->id_supir && ! $this->isSupirAllowed($this->id_supir)) {
            $this->id_supir = '';
        }
    }

    protected function isSupirAllowed(string $idSupir): bool
    {
        if (! $this->tonase_muat) {
            return true;
        }

        $kapasitas = $this->getSupirCapacityForTonaseMuat();
        if (! $kapasitas) {
            return true;
        }

        return Supir::where('id_supir', $idSupir)
            ->where('kapasitas_truk', $kapasitas)
            ->exists();
    }

    protected function getSupirCapacityForTonaseMuat(): ?int
    {
        $tonase = (int) $this->tonase_muat;

        if ($tonase >= 26000 && $tonase <= 27999) {
            return 26;
        }

        if ($tonase >= 28000 && $tonase <= 29999) {
            return 28;
        }

        if ($tonase >= 30000 && $tonase <= 31999) {
            return 30;
        }

        return null;
    }

    public function updatedBiayaDropdown(): void
    {
      if ($this->biaya_dropdown == 140000) {
        $this->rute = 'Seimangke → Belawan';
      } elseif ($this->biaya_dropdown == 62000) {
        $this->rute = 'Seimangke → Kuwala Tanjung';
      } else {
        $this->rute = '';
      }

      $this->calculateFields();
    }

    protected function calculateFields(): void
    {
      // Inputs are in kilograms
      $muat = (int) $this->tonase_muat;
      $bongkar = (int) $this->tonase_bongkar;
      $this->susut = max(0, $muat - $bongkar);

      // Biaya dropdown is per ton, so convert kg -> ton
      $rate = (int) $this->biaya_dropdown;
      if ($rate && $bongkar) {
        $tons = $bongkar / 1000;
        $this->ongkos_angkut = (string) round($rate * $tons, 2);
      } else {
        $this->ongkos_angkut = '';
      }
    }

    public function prepareCreate(): void
    {
      $this->resetForm();
      $this->tanggal_muatan = now()->toDateString();
    }

    public function create(): void
    {
        $this->calculateFields();
        $this->validate();

        Muatan::create([
            'tanggal_muatan' => $this->tanggal_muatan,
            'id_supir' => $this->id_supir,
            'tonase_muat' => $this->tonase_muat,
            'tonase_bongkar' => $this->tonase_bongkar,
            'susut' => $this->susut,
            'biaya_dropdown' => $this->biaya_dropdown,
            'rute' => $this->rute,
            'ongkos_angkut' => $this->ongkos_angkut,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data muatan berhasil ditambahkan.';
        $this->dispatch('hide-muatan-modals');
    }

    public function edit(int $id): void
    {
        $m = Muatan::findOrFail($id);
        $this->selectedId = $m->id_muatan;
        $this->tanggal_muatan = $m->tanggal_muatan ? $m->tanggal_muatan->format('Y-m-d') : now()->toDateString();
        $this->tonase_muat = (string) $m->tonase_muat;
        $this->tonase_bongkar = (string) $m->tonase_bongkar;
        $this->susut = (string) $m->susut;
        $this->id_supir = (string) ($m->id_supir ?? '');
        $this->biaya_dropdown = (string) $m->biaya_dropdown;
        $this->rute = (string) ($m->rute ?? '');
        $this->ongkos_angkut = (string) $m->ongkos_angkut;
        $this->successMessage = null;
        $this->dispatch('show-muatan-modal');
    }

    public function update(): void
    {
        $this->calculateFields();
        $this->validate();

        $m = Muatan::findOrFail($this->selectedId);
        $m->update([
            'tanggal_muatan' => $this->tanggal_muatan,
            'id_supir' => $this->id_supir,
            'tonase_muat' => $this->tonase_muat,
            'tonase_bongkar' => $this->tonase_bongkar,
            'susut' => $this->susut,
            'biaya_dropdown' => $this->biaya_dropdown,
            'rute' => $this->rute,
            'ongkos_angkut' => $this->ongkos_angkut,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data muatan berhasil diperbarui.';
        $this->dispatch('hide-muatan-modals');
    }

    public function delete(int $id): void
    {
        $m = Muatan::findOrFail($id);
        $m->delete();
        $this->successMessage = 'Data muatan berhasil dihapus.';
    }

    protected function resetForm(): void
    {
        $this->selectedId = null;
        $this->id_supir = '';
        $this->tonase_muat = '';
        $this->tonase_bongkar = '';
        $this->susut = '';
        $this->biaya_dropdown = '';
        $this->rute = '';
        $this->tanggal_muatan = '';
        $this->ongkos_angkut = '';
        $this->resetErrorBag();
    }

    protected function getFilteredSupirs()
    {
        $query = Supir::query()
            ->where('status', 'aktif');

        if ($this->tonase_muat) {
            $kapasitas = $this->getSupirCapacityForTonaseMuat();
            if ($kapasitas) {
                $query->where('kapasitas_truk', $kapasitas);
            }
        }

        return $query->orderBy('nama_supir')->get();
    }

    public function with(): array
    {
        return [
            'muatans' => Muatan::with('supir')->orderByDesc('created_at')->get(),
            'supirs' => $this->getFilteredSupirs(),
        ];
    }
};

?>

<div>
  @php
    $muatans = isset($muatans) ? $muatans : collect();
  @endphp
  @if (isset($successMessage) && $successMessage)
    <div class="alert alert-success" data-success-message>
      {{ $successMessage }}
    </div>
  @endif

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
      <strong>Total muatan:</strong> {{ $muatans->count() }}
    </div>
    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahMuatan" wire:click="prepareCreate">Tambah Data</button>
  </div>

  <div class="modal fade" id="modalTambahMuatan" tabindex="-1" role="dialog" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ $selectedId ? 'Edit Muatan' : 'Tambah Muatan' }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="{{ $selectedId ? 'update' : 'create' }}">
          <div class="modal-body">
            @include('livewire.superadmin.muatan._form-fields')
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm">{{ $selectedId ? 'Simpan Perubahan' : 'Simpan' }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Edit modal removed (Edit button removed) --}}

  <div class="table-responsive">
    <table class="table table-sm table-bordered">
      <thead>
          <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Supir</th>
          <th>Tonase Muat</th>
          <th>Tonase Bongkar</th>
          <th>Susut</th>
          <th>Rute</th>
          <th>Ongkos Angkut</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($muatans as $m)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->tanggal_muatan ? $m->tanggal_muatan->format('d/m/Y') : '-' }}</td>
            <td>
              @if ($m->supir)
                {{ $m->supir->nama_supir }}
                @if ($m->supir->nomor_polisi)
                  <br><small class="text-muted">({{ $m->supir->nomor_polisi }})</small>
                @endif
              @else
                -
              @endif
            </td>
            <td>{{ $m->tonase_muat }}</td>
            <td>{{ $m->tonase_bongkar }}</td>
            <td>{{ $m->susut }}</td>
            <td>
              @if(!empty($m->rute))
                {{ $m->rute }}
              @elseif($m->biaya_dropdown == 140000)
                Seimangke → Belawan
              @elseif($m->biaya_dropdown == 62000)
                Seimangke → Kuwala Tanjung
              @else
                Rp {{ number_format($m->biaya_dropdown, 0, ',', '.') }}
              @endif
            </td>
            <td>Rp {{ number_format($m->ongkos_angkut, 0, ',', '.') }}</td>
            <td>
              <button type="button" wire:click="edit({{ $m->id_muatan }})" class="btn btn-sm btn-warning mr-1" title="Edit" aria-label="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $m->id_muatan }})"
                wire:confirm="{{ __('messages.confirm_delete_muatan') }}"
                class="btn btn-sm btn-danger"
                title="{{ __('messages.delete') }}"
                aria-label="{{ __('messages.delete') }}"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center">Belum ada data muatan</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@script
<script>
  function formatNumberWithDots(value) {
    const digits = String(value).replace(/\D/g, '');
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function parseNumberValue(value) {
    return String(value).replace(/\D/g, '');
  }

  function syncTonaseFormattedFields() {
    const muatRaw = $('#tonaseMuatRaw').val();
    const bongkarRaw = $('#tonaseBongkarRaw').val();

    $('#tonaseMuatFormatted').val(muatRaw ? formatNumberWithDots(muatRaw) : '');
    $('#tonaseBongkarFormatted').val(bongkarRaw ? formatNumberWithDots(bongkarRaw) : '');
  }

  function updateTonaseRaw(formattedSelector, rawSelector, property) {
    const formatted = $(formattedSelector).val();
    const raw = parseNumberValue(formatted);

    $(rawSelector).val(raw).trigger('input');
    if ($wire && typeof $wire.set === 'function') {
      $wire.set(property, raw);
    }
    $(formattedSelector).val(raw ? formatNumberWithDots(raw) : '');
  }

  $wire.on('show-muatan-modal', () => {
    $('#modalTambahMuatan').modal('show');
    syncTonaseFormattedFields();
  });

  $wire.on('hide-muatan-modals', () => {
    $('#modalTambahMuatan').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.selectedId) {
      $('#modalTambahMuatan').modal('show');
    }
    syncTonaseFormattedFields();
  });

  $(document).on('input', '#tonaseMuatFormatted', function () {
    updateTonaseRaw('#tonaseMuatFormatted', '#tonaseMuatRaw', 'tonase_muat');
  });

  $(document).on('input', '#tonaseBongkarFormatted', function () {
    updateTonaseRaw('#tonaseBongkarFormatted', '#tonaseBongkarRaw', 'tonase_bongkar');
  });

  $('#modalTambahMuatan').on('shown.bs.modal', function () {
    $(this).find('input[name="tanggal_muatan"]').trigger('focus');
  });
</script>
@endscript
