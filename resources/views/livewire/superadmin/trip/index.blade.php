<?php

use App\Models\Muatan;
use App\Models\Supir;
use App\Models\Tarif;
use App\Models\Trip as TripModel;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $queryString = [
        'search' => ['except' => ''],
    ];

    public $selectedTripId = null;

    public $search = '';
    public $suggestions = [];

    public $id_supir = '';

    public $id_tarif = '';

    public $filter_supir = '';
    public $filter_rute = '';
    public $filter_status = '';
    public $filter_tanggal = '';


    public $tanggal_trip = '';

    public $tanggal_mulai = '';

    public $tanggal_selesai = '';

    public $berat_muatan_kg = '';

    public $biaya_trip = '';

    public $status_trip = 'rencana';

    public $tarifInfo = '';

    public $showEdit = false;

    public $muatanOptions = [];

    public $selected_muatan_id = '';

    public $muatanDataOptions = [];

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'id_supir' => ['required', 'exists:supir,id_supir'],
            'id_tarif' => ['required', 'exists:tarif,id_tarif'],
            'tanggal_trip' => ['required', 'date'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'berat_muatan_kg' => ['required', 'integer', Rule::in($this->getAllowedBeratValues())],
            'biaya_trip' => ['required', 'numeric', 'min:0'],
            'status_trip' => ['required', 'in:rencana,berjalan,selesai,batal'],
        ];
    }

    public function mount(): void
    {
        $this->muatanOptions = $this->makeMuatanOptions();
        $this->muatanDataOptions = $this->makeMuatanDataOptions();
    }

    public function updatedIdTarif(): void
    {
        $this->muatanOptions = $this->makeMuatanOptions();

        $allowedValues = array_column($this->muatanOptions, 'value');
        if ($this->berat_muatan_kg !== '' && ! in_array((int) $this->berat_muatan_kg, $allowedValues, true)) {
            $this->berat_muatan_kg = '';
            $this->biaya_trip = '';
        }

        $this->hitungBiayaTrip();
    }

    

    public function updatingFilterSupir(): void
    {
      $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->suggestions = $this->getSearchSuggestions();
    }

    public function selectSuggestion(string $name): void
    {
        $this->search = $name;
        $this->suggestions = [];
    }

    protected function getSearchSuggestions(): array
    {
        $query = trim($this->search);
        if (! $query || strlen($query) < 2) {
            return [];
        }

        $parts = preg_split('/\s+/', $query, -1, PREG_SPLIT_NO_EMPTY);
        $term = end($parts) ?: $query;

        return Supir::query()
            ->where('nama_supir', 'like', '%'.$term.'%')
            ->orderBy('nama_supir')
            ->limit(5)
            ->pluck('nama_supir')
            ->toArray();
    }

    public function updatingFilterRute(): void
    {
      $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
      $this->resetPage();
    }

    public function updatingFilterTanggal(): void
    {
      $this->resetPage();
    }

    public function updatedSelectedMuatanId(): void
    {
        if (! $this->selected_muatan_id) {
            return;
        }

        $muatan = Muatan::with('supir')->find($this->selected_muatan_id);
        if (! $muatan) {
            return;
        }

        $previousBiayaTrip = $this->biaya_trip;

        $this->id_supir = (string) ($muatan->id_supir ?? '');
        $this->berat_muatan_kg = (string) ($this->getMuatanCapacityOption((int) $muatan->tonase_muat) ?? '');
        $this->id_tarif = (string) ($this->findTarifIdForMuatanRoute($muatan->rute) ?? '');
        $this->muatanOptions = $this->makeMuatanOptions();

        $this->hitungBiayaTrip();
        if ($previousBiayaTrip !== '') {
            $this->biaya_trip = $previousBiayaTrip;
        }
    }

    public function updatedBeratMuatanKg(): void
    {
        if ($this->id_supir && ! $this->isSupirAllowed($this->id_supir)) {
            $this->id_supir = '';
        }

        $this->hitungBiayaTrip();
    }

    protected function isSupirAllowed(string $idSupir): bool
    {
        if (! $this->berat_muatan_kg) {
            return true;
        }

        $supir = Supir::where('id_supir', $idSupir)
            ->where('kapasitas_truk', $this->getSupirCapacityForBerat())
            ->first();

        return (bool) $supir;
    }

    protected function getSupirCapacityForBerat(): ?int
    {
        return match ((int) $this->berat_muatan_kg) {
            26000 => 26,
            28000 => 28,
            30000 => 30,
            default => null,
        };
    }

    public function prepareCreate(): void
    {
        $this->resetForm();
        $this->tanggal_trip = now()->toDateString();
    }

    public function create(): void
    {
        $this->hitungBiayaTrip();
        $this->validate();

        TripModel::create([
            'id_supir' => $this->id_supir,
            'id_tarif' => $this->id_tarif,
            'tanggal_trip' => $this->tanggal_trip,
            'tanggal_mulai' => $this->tanggal_mulai ?: null,
            'tanggal_selesai' => $this->tanggal_selesai ?: null,
            'muatan' => $this->formatMuatanLabel(),
            'berat_muatan_kg' => $this->berat_muatan_kg,
            'biaya_trip' => $this->biaya_trip,
            'status_trip' => $this->status_trip,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data trip berhasil ditambahkan.';
        $this->dispatch('hide-trip-modals');
    }

    public function edit(int $id): void
    {
        $trip = TripModel::findOrFail($id);

        $this->selectedTripId = $trip->id_trip;
        $this->id_supir = (string) $trip->id_supir;
        $this->id_tarif = (string) $trip->id_tarif;
        $this->tanggal_trip = $trip->tanggal_trip ? Carbon::parse($trip->tanggal_trip)->format('Y-m-d') : now()->toDateString();
        $this->tanggal_mulai = $trip->tanggal_mulai ? Carbon::parse($trip->tanggal_mulai)->format('Y-m-d') : '';
        $this->tanggal_selesai = $trip->tanggal_selesai ? Carbon::parse($trip->tanggal_selesai)->format('Y-m-d') : '';
        $this->berat_muatan_kg = (string) ($trip->berat_muatan_kg ?? '');
        $this->biaya_trip = (string) $trip->biaya_trip;
        $this->status_trip = $trip->status_trip;
        $this->showEdit = true;
        $this->successMessage = null;

        $this->muatanOptions = $this->makeMuatanOptions();
        $this->hitungBiayaTrip();
        $this->dispatch('show-edit-trip-modal');
    }

    public function update(): void
    {
        $this->hitungBiayaTrip();
        $this->validate();

        $trip = TripModel::findOrFail($this->selectedTripId);
        $trip->update([
            'id_supir' => $this->id_supir,
            'id_tarif' => $this->id_tarif,
            'tanggal_trip' => $this->tanggal_trip,
            'tanggal_mulai' => $this->tanggal_mulai ?: null,
            'tanggal_selesai' => $this->tanggal_selesai ?: null,
            'muatan' => $this->formatMuatanLabel(),
            'berat_muatan_kg' => $this->berat_muatan_kg,
            'biaya_trip' => $this->biaya_trip,
            'status_trip' => $this->status_trip,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data trip berhasil diperbarui.';
        $this->dispatch('hide-trip-modals');
    }

    public function delete(int $id): void
    {
        $trip = TripModel::findOrFail($id);
        $trip->delete();

        $this->successMessage = 'Data trip berhasil dihapus.';

        if ($this->selectedTripId === $id) {
            $this->resetForm();
            $this->dispatch('hide-trip-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-trip-modals');
    }

    protected function resetForm(): void
    {
        $this->selectedTripId = null;
        $this->id_supir = '';
        $this->id_tarif = '';
        $this->tanggal_trip = now()->toDateString();
        $this->tanggal_mulai = '';
        $this->tanggal_selesai = '';
        $this->berat_muatan_kg = '';
        $this->biaya_trip = '';
        $this->tarifInfo = '';
        $this->status_trip = 'rencana';
        $this->showEdit = false;
        $this->selected_muatan_id = '';
        $this->muatanOptions = $this->makeMuatanOptions();
        $this->muatanDataOptions = $this->makeMuatanDataOptions();
    }

    protected function hitungBiayaTrip(): void
    {
        if (! $this->id_tarif || ! $this->berat_muatan_kg) {
            $this->tarifInfo = '';

            return;
        }

        $tarif = Tarif::find($this->id_tarif);

        if (! $tarif) {
            $this->tarifInfo = '';

            return;
        }

        $beratKg = (int) $this->berat_muatan_kg;

        if ($tarif->hasPerTripCapacityPricing()) {
            $price = $tarif->getCapacityTripPrice($beratKg);

            if ($price === null) {
                $this->biaya_trip = '';
                $this->tarifInfo = 'Kapasitas tangki untuk Seimangke → Kuwala Tanjung harus berada di rentang 26-27 ton, 28-29 ton, atau 30-31 ton.';

                return;
            }

            $this->biaya_trip = (string) $price;
            $this->tarifInfo = sprintf(
                'Seimangke → %s: Rp %s per trip untuk kapasitas %s.',
                $tarif->tujuan,
                number_format($price, 0, ',', '.'),
                $this->formatMuatanLabel()
            );

            return;
        }

        $this->biaya_trip = (string) $tarif->hitungBiayaTrip($beratKg);
        $this->tarifInfo = sprintf(
            'Seimangke → %s: Rp %s/ton × %s kg = Rp %s',
            $tarif->tujuan,
            number_format($tarif->tarif_perjalanan, 0, ',', '.'),
            number_format($beratKg, 0, ',', '.'),
            number_format((float) $this->biaya_trip, 0, ',', '.')
        );
    }

    protected function selectedTarif(): ?Tarif
    {
        return $this->id_tarif ? Tarif::find($this->id_tarif) : null;
    }

    protected function makeMuatanOptions(): array
    {
        $tarif = $this->selectedTarif();

        if ($tarif && $tarif->hasPerTripCapacityPricing()) {
            $tujuan = trim(strtolower($tarif->tujuan));
            
            if ($tujuan === 'belawan') {
                return [
                    ['value' => 26000, 'label' => '26-27 ton (Rp 1.700.000/trip)'],
                    ['value' => 28000, 'label' => '28-29 ton (Rp 1.800.000/trip)'],
                    ['value' => 30000, 'label' => '30-31 ton (Rp 1.900.000/trip)'],
                ];
            }
            
            if ($tujuan === 'kuwala tanjung') {
                return [
                    ['value' => 26000, 'label' => '26-27 ton (Rp 800.000/trip)'],
                    ['value' => 28000, 'label' => '28-29 ton (Rp 850.000/trip)'],
                    ['value' => 30000, 'label' => '30-31 ton (Rp 900.000/trip)'],
                ];
            }
        }

        return array_map(
            fn (int $kg) => ['value' => $kg, 'label' => number_format($kg, 0, ',', '.').' kg'],
            Tarif::muatanKgOptions()
        );
    }

    protected function getFilteredSupirs()
    {
        $query = Supir::query()
            ->where('status', 'aktif');

        if ($this->berat_muatan_kg) {
            $kapasitas = $this->getSupirCapacityForBerat();
            if ($kapasitas) {
                $query->where('kapasitas_truk', $kapasitas);
            }
        }

        return $query->orderBy('nama_supir')->get();
    }

    protected function getAllowedBeratValues(): array
    {
        return array_column($this->muatanOptions ?: $this->makeMuatanOptions(), 'value');
    }

    protected function selectedMuatanOption(): ?array
    {
        foreach ($this->muatanOptions ?: $this->makeMuatanOptions() as $option) {
            if ((int) $option['value'] === (int) $this->berat_muatan_kg) {
                return $option;
            }
        }

        return null;
    }

    protected function formatMuatanLabel(): string
    {
        $option = $this->selectedMuatanOption();

        if ($option) {
            return preg_replace('/\s*\([^)]*\)\s*$/', '', $option['label']);
        }

        return number_format((int) $this->berat_muatan_kg, 0, ',', '.').' kg';
    }

    protected function makeMuatanDataOptions(): array
    {
        return Muatan::with('supir')
            ->orderByDesc('tanggal_muatan')
            ->get()
            ->map(fn ($muatan) => [
                'id' => $muatan->id_muatan,
                'label' => sprintf(
                    'Muatan #%s — %s kg — %s%s',
                    $muatan->id_muatan,
                    $muatan->tonase_muat ? number_format($muatan->tonase_muat, 0, ',', '.') : '-',
                    $muatan->rute ?: '-',
                    $muatan->supir ? ' — '.$muatan->supir->nama_supir : ''
                ),
            ])
            ->toArray();
    }

    protected function getMuatanCapacityOption(int $tonaseKg): ?int
    {
        if ($tonaseKg >= 26000 && $tonaseKg <= 27999) {
            return 26000;
        }

        if ($tonaseKg >= 28000 && $tonaseKg <= 29999) {
            return 28000;
        }

        if ($tonaseKg >= 30000 && $tonaseKg <= 31999) {
            return 30000;
        }

        return null;
    }

    protected function findTarifIdForMuatanRoute(?string $rute): ?int
    {
        if (! $rute) {
            return null;
        }

        $lower = strtolower($rute);
        $tarif = Tarif::query()
            ->where('asal', 'Seimangke')
            ->where(function ($query) use ($lower) {
                if (str_contains($lower, 'belawan')) {
                    $query->where('tujuan', 'Belawan');
                } elseif (str_contains($lower, 'kuwala')) {
                    $query->where('tujuan', 'Kuwala Tanjung');
                }
            })
            ->first();

        return $tarif ? $tarif->id_tarif : null;
    }

    public function with(): array
    {
        return [
            'trips' => TripModel::query()
              ->with(['supir', 'tarif'])
              ->when($this->search, fn($q) => $q->where(function ($query) {
                  $query->whereHas('supir', fn($q2) => $q2->where('nama_supir', 'like', '%'.$this->search.'%'))
                        ->orWhereHas('tarif', fn($q2) => $q2->where('asal', 'like', '%'.$this->search.'%')->orWhere('tujuan', 'like', '%'.$this->search.'%'))
                        ->orWhere('status_trip', 'like', '%'.$this->search.'%')
                        ->orWhere('muatan', 'like', '%'.$this->search.'%');
              }))
              ->when($this->filter_status, fn($q) => $q->where('status_trip', $this->filter_status))
              ->when($this->filter_tanggal, fn($q) => $q->whereDate('tanggal_trip', $this->filter_tanggal))
              ->orderByDesc('tanggal_trip')
              ->paginate(10)
              ->withPath('/superadmin/trip'),
            'supirs' => $this->getFilteredSupirs(),
            'tarifs' => Tarif::query()
                ->where('asal', 'Seimangke')
                ->orderBy('tujuan')
                ->get(),
            'muatanOptions' => $this->muatanOptions,
            'muatanDataOptions' => $this->muatanDataOptions,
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

  <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
      <div class="d-flex align-items-center gap-2 mb-2 mb-sm-0">
      <strong>Total trip:</strong> {{ $trips->total() }}
      
      <div class="ml-2 position-relative" style="min-width: 320px;">
        <div class="input-group input-group-sm w-100">
          <input
            type="search"
            class="form-control"
            placeholder="Cari supir, rute, status, muatan..."
            wire:model.debounce.500ms="search"
            autocomplete="off"
          />
          @if($search)
            <div class="input-group-append">
              <button type="button" class="btn btn-outline-secondary" wire:click="$set('search', '')">
                Reset
              </button>
            </div>
          @endif
        </div>
        @if(! empty($suggestions))
          <div class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; top: 100%;">
            @foreach($suggestions as $suggestion)
              <button type="button" class="list-group-item list-group-item-action" wire:click="selectSuggestion('{{ addslashes($suggestion) }}')">
                {{ $suggestion }}
              </button>
            @endforeach
          </div>
        @endif
      </div>
    </div>
    <button
      type="button"
      class="btn btn-primary btn-sm"
      data-toggle="modal"
      data-target="#modalTambahTrip"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  {{-- Modal Tambah --}}
  <div class="modal fade" id="modalTambahTrip" tabindex="-1" role="dialog" aria-labelledby="modalTambahTripLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahTripLabel">Tambah Trip</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.superadmin.trip._form-fields')
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
              <i class="fas fa-times mr-1"></i> Batal
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              <i class="fas fa-save mr-1"></i> Simpan Trip
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Modal Edit --}}
  <div class="modal fade" id="modalEditTrip" tabindex="-1" role="dialog" aria-labelledby="modalEditTripLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditTripLabel">Edit Trip</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.superadmin.trip._form-fields')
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
          <th>Tanggal Mulai</th>
          <th>Tanggal Selesai</th>
          <th>Supir</th>
          <th>Rute</th>
          <th>Ukuran tangki</th>
          <th>Gaji Supir</th>
          <th>Status</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($trips as $trip)
          <tr>
            <td>{{ $trips->firstItem() + $loop->index }}</td>
            <td>{{ $trip->tanggal_mulai ? $trip->tanggal_mulai->format('d/m/Y') : ($trip->tanggal_trip ? $trip->tanggal_trip->format('d/m/Y') : '-') }}</td>
            <td>{{ $trip->tanggal_selesai ? $trip->tanggal_selesai->format('d/m/Y') : '-' }}</td>
            <td>
              @if ($trip->supir)
                {{ $trip->supir->nama_supir }}
                @if ($trip->supir->nomor_polisi)
                  <br><small class="text-muted">({{ $trip->supir->nomor_polisi }})</small>
                @endif
              @else
                -
              @endif
            </td>
            <td>
              @if ($trip->tarif)
                {{ $trip->tarif->asal }} → {{ $trip->tarif->tujuan }}
              @else
                -
              @endif
            </td>
            <td>{{ $trip->muatan }}</td>
            <td>Rp {{ number_format($trip->biaya_trip, 0, ',', '.') }}</td>
            <td>
              @php
                $statusClass = match ($trip->status_trip) {
                    'selesai' => 'badge-success',
                    'berjalan' => 'badge-primary',
                    'batal' => 'badge-danger',
                    default => 'badge-secondary',
                };
              @endphp
              <span class="badge {{ $statusClass }}">{{ ucfirst($trip->status_trip) }}</span>
            </td>
            <td>
              <button type="button" wire:click="edit({{ $trip->id_trip }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $trip->id_trip }})"
                wire:confirm="Yakin ingin menghapus trip ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center">Belum ada data trip</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $trips->links('pagination::bootstrap-4') }}
  </div>
</div>

@script
<script>
  $wire.on('show-edit-trip-modal', () => {
    $('#modalEditTrip').modal('show');
  });

  $wire.on('hide-trip-modals', () => {
    $('#modalTambahTrip').modal('hide');
    $('#modalEditTrip').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditTrip').modal('show');
    }
  });
</script>
@endscript
