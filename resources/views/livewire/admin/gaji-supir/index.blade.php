<?php

use App\Models\GajiSupir;
use App\Models\Supir;
use App\Models\Trip;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $queryString = [
        'search' => ['except' => ''],
        'filter_bulan' => ['except' => ''],
        'filter_tahun' => ['except' => ''],
    ];

    public $selectedGajiId = null;

    public $search = '';
    public $filter_supir = '';
    public $filter_bulan = '';
    public $filter_tahun = '';
    public $suggestions = [];

    public $id_supir = '';

    public $bulan = '';

    public $tahun = '';

    public $jumlah_trip = '0';

    public $total_gaji = '';

    public $tanggal_bayar = '';

    public $showEdit = false;

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'id_supir' => [
                'required',
                'exists:supir,id_supir',
                Rule::unique('gaji_supir')
                    ->where(fn ($query) => $query
                        ->where('bulan', $this->bulan)
                        ->where('tahun', $this->tahun))
                    ->ignore($this->selectedGajiId, 'id_gaji'),
            ],
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'jumlah_trip' => ['required', 'integer', 'min:0'],
            'total_gaji' => ['required', 'numeric', 'min:0'],
            'tanggal_bayar' => ['nullable', 'date'],
        ];
    }

    public function updatedIdSupir(): void
    {
        $this->syncTripSummary();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->suggestions = $this->getSearchSuggestions();
    }

    public function applySearch(): void
    {
        $this->suggestions = [];
        $this->resetPage();
    }

    public function selectSuggestion(string $name): void
    {
        $this->search = $name;
        $this->suggestions = [];
        $this->resetPage();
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

    public function updatingFilterSupir(): void
    {
        $this->resetPage();
    }

    public function updatingFilterBulan(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTahun(): void
    {
        $this->resetPage();
    }

    public function updatedBulan(): void
    {
        $this->syncTripSummary();
    }

    public function updatedTahun(): void
    {
        $this->syncTripSummary();
    }

    public function prepareCreate(): void
    {
        $this->resetForm();
        $this->tahun = (string) now()->year;
    }

    public function create(): void
    {
        $this->syncTripSummary();
        $this->validate();

        GajiSupir::create([
            'id_supir' => $this->id_supir,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'jumlah_trip' => $this->jumlah_trip,
            'total_gaji' => $this->total_gaji,
            'tanggal_bayar' => $this->tanggal_bayar ?: null,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data gaji supir berhasil ditambahkan.';
        $this->dispatch('hide-gaji-modals');
    }

    public function edit(int $id): void
    {
        $gaji = GajiSupir::findOrFail($id);

        $this->selectedGajiId = $gaji->id_gaji;
        $this->id_supir = (string) $gaji->id_supir;
        $this->bulan = (string) $gaji->bulan;
        $this->tahun = (string) $gaji->tahun;
        $this->jumlah_trip = (string) $gaji->jumlah_trip;
        $this->total_gaji = (string) $gaji->total_gaji;
        $this->tanggal_bayar = $gaji->tanggal_bayar?->format('Y-m-d') ?? '';
        $this->showEdit = true;
        $this->successMessage = null;

        $this->dispatch('show-edit-gaji-modal');
    }

    public function update(): void
    {
        $this->syncTripSummary(updateTotal: false);
        $this->validate();

        $gaji = GajiSupir::findOrFail($this->selectedGajiId);
        $gaji->update([
            'id_supir' => $this->id_supir,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'jumlah_trip' => $this->jumlah_trip,
            'total_gaji' => $this->total_gaji,
            'tanggal_bayar' => $this->tanggal_bayar ?: null,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data gaji supir berhasil diperbarui.';
        $this->dispatch('hide-gaji-modals');
    }

    public function delete(int $id): void
    {
        $gaji = GajiSupir::findOrFail($id);
        $gaji->delete();

        $this->successMessage = 'Data gaji supir berhasil dihapus.';

        if ($this->selectedGajiId === $id) {
            $this->resetForm();
            $this->dispatch('hide-gaji-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-gaji-modals');
    }

    protected function syncTripSummary(bool $updateTotal = true): void
    {
        if (! $this->id_supir || ! $this->bulan || ! $this->tahun) {
            return;
        }

        $trips = Trip::query()
            ->where('id_supir', $this->id_supir)
            ->whereYear('tanggal_trip', $this->tahun)
            ->whereMonth('tanggal_trip', $this->bulan)
            ->where('status_trip', 'selesai')
            ->get();

        $this->jumlah_trip = (string) $trips->count();

        if ($updateTotal) {
            $this->total_gaji = (string) $trips->sum('biaya_trip');
        }
    }

    protected function resetForm(): void
    {
        $this->selectedGajiId = null;
        $this->id_supir = '';
        $this->bulan = '';
        $this->tahun = '';
        $this->jumlah_trip = '0';
        $this->total_gaji = '';
        $this->tanggal_bayar = '';
        $this->showEdit = false;
        $this->resetErrorBag();
    }

    public function with(): array
    {
        return [
            'gajis' => GajiSupir::query()
                ->with('supir')
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('bulan', 'like', '%'.$this->search.'%')
                            ->orWhere('tahun', 'like', '%'.$this->search.'%')
                            ->orWhere('jumlah_trip', 'like', '%'.$this->search.'%')
                            ->orWhere('total_gaji', 'like', '%'.$this->search.'%')
                            ->orWhereHas('supir', fn ($query) => $query->where('nama_supir', 'like', '%'.$this->search.'%'));
                    });
                })
                ->when($this->filter_supir, fn($q) => $q->whereHas('supir', fn($q2) => $q2->where('nama_supir', 'like', '%'.$this->filter_supir.'%')))
                ->when($this->filter_bulan, fn($q) => $q->where('bulan', $this->filter_bulan))
                ->when($this->filter_tahun, fn($q) => $q->where('tahun', $this->filter_tahun))
                ->orderByDesc('tahun')
                ->orderByDesc('bulan')
                ->paginate(10),
            'supirs' => Supir::query()
                ->where('status', 'aktif')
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

  <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
    <div class="d-flex align-items-center gap-2 mb-2 mb-sm-0">
      <strong>Total data gaji:</strong> {{ $gajis->total() }}
      <div class="position-relative w-100">
        <div class="input-group input-group-sm">
          <input
            type="search"
            class="form-control"
            placeholder="Cari supir, bulan, tahun, total..."
            wire:model.debounce.500ms="search"
            wire:keydown.enter.prevent="applySearch"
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
          <div class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050;">
            @foreach($suggestions as $suggestion)
              <button type="button" class="list-group-item list-group-item-action" wire:click="selectSuggestion('{{ addslashes($suggestion) }}')">
                {{ $suggestion }}
              </button>
            @endforeach
          </div>
        @endif
      </div>
      <div class="ml-2 d-flex gap-2">
        @php
          $currentYear = (int) date('Y');
          $startYear = max(2020, $currentYear - 5);
          $endYear = $currentYear + 1;
        @endphp
        <div class="input-group input-group-sm">
          <select class="form-control" wire:model="filter_bulan">
            <option value="">Semua Bulan</option>
            @foreach(range(1, 12) as $monthItem)
              <option value="{{ $monthItem }}">{{ \App\Models\GajiSupir::namaBulan($monthItem) }}</option>
            @endforeach
          </select>
        </div>
        <div class="input-group input-group-sm">
          <select class="form-control" wire:model="filter_tahun">
            <option value="">Semua Tahun</option>
            @foreach(range($startYear, $endYear) as $yearItem)
              <option value="{{ $yearItem }}">{{ $yearItem }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>
    <button
      type="button"
      class="btn btn-primary btn-sm"
      data-toggle="modal"
      data-target="#modalTambahGaji"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahGaji" tabindex="-1" role="dialog" aria-labelledby="modalTambahGajiLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahGajiLabel">Tambah Gaji Supir</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.admin.gaji-supir._form-fields')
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

  <div class="modal fade" id="modalEditGaji" tabindex="-1" role="dialog" aria-labelledby="modalEditGajiLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditGajiLabel">Edit Gaji Supir</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.admin.gaji-supir._form-fields')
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
          <th>Supir</th>
          <th>Periode</th>
          <th>Jumlah Trip</th>
          <th>Total Gaji</th>
          <th>Tanggal Bayar</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($gajis as $gaji)
          <tr>
            <td>{{ $gajis->firstItem() + $loop->index }}</td>
            <td>{{ $gaji->supir?->nama_supir ?? '-' }}</td>
            <td>{{ \App\Models\GajiSupir::namaBulan($gaji->bulan) }} {{ $gaji->tahun }}</td>
            <td>{{ $gaji->jumlah_trip }}</td>
            <td>Rp {{ number_format($gaji->total_gaji, 0, ',', '.') }}</td>
            <td>{{ $gaji->tanggal_bayar?->format('d/m/Y') ?? 'Belum dibayar' }}</td>
            <td>
              <button type="button" wire:click="edit({{ $gaji->id_gaji }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $gaji->id_gaji }})"
                wire:confirm="Yakin ingin menghapus data gaji ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">Belum ada data gaji supir</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $gajis->links('pagination::bootstrap-4') }}
  </div>
</div>

@script
<script>
  $wire.on('show-edit-gaji-modal', () => {
    $('#modalEditGaji').modal('show');
  });

  $wire.on('hide-gaji-modals', () => {
    $('#modalTambahGaji').modal('hide');
    $('#modalEditGaji').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditGaji').modal('show');
    }
  });
</script>
@endscript
