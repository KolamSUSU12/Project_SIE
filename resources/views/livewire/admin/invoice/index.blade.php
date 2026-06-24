<?php

use App\Models\Invoice;
use App\Models\Muatan;
use App\Models\Supir;
use App\Models\Trip;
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

    public $selectedInvoiceId = null;

    public $search = '';
    public $filter_bulan = '';
    public $filter_tahun = '';
    public $filter_supir = '';
    public $filter_rute = '';
    public $filter_status = '';
    public $filter_tanggal = '';
    public $suggestions = [];

    public $id_trip = '';

    public $id_muatan = '';

    public $tanggal_invoice = '';

    public $total_tagihan = '';

    public $status_invoice = 'belum_lunas';

    public $supir_nama = '';

    public $supir_nomor_polisi = '';

    public $gaji_supir = '';

    public $tonase_muat = '';

    public $ongkos_angkut = '';

    public $tonase_bongkar = '';

    public $showEdit = false;

    public $kode_transaksi = '';

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'id_trip' => ['required', 'exists:trip,id_trip'],
            'id_muatan' => ['nullable', 'exists:muatan,id_muatan'],
            'tanggal_invoice' => ['required', 'date'],
            'status_invoice' => ['required', 'in:belum_lunas,lunas,batal'],
        ];
    }

    public function updatedIdTrip(): void
    {
        $trip = $this->id_trip ? Trip::with('supir')->find($this->id_trip) : null;
        $this->fillTripFields($trip);
        $this->fillLatestMuatanForTrip($trip);
        $this->updateTotalTagihan();
        $this->updateKodeTransaksiPreview();
    }

    public function updatedTanggalInvoice(): void
    {
        $this->updateKodeTransaksiPreview();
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

    public function updatingFilterSupir(): void
    {
      $this->resetPage();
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

    public function updatingFilterBulan(): void
    {
      $this->resetPage();
    }

    public function updatingFilterTahun(): void
    {
      $this->resetPage();
    }

    public function prepareCreate(): void
    {
        $this->resetForm();
    }

    public function create(): void
    {
        $this->validate();
        $this->updateTotalTagihan();

        Invoice::create([
            'id_trip' => $this->id_trip,
            'id_muatan' => $this->id_muatan ?: null,
            'tanggal_invoice' => $this->tanggal_invoice,
            'total_tagihan' => $this->total_tagihan,
            'status_invoice' => $this->status_invoice,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data invoice berhasil ditambahkan.';
        $this->dispatch('hide-invoice-modals');
    }

    public function edit(int $id): void
    {
        $invoice = Invoice::findOrFail($id);

        $this->selectedInvoiceId = $invoice->id_invoice;
        $this->id_trip = (string) $invoice->id_trip;
        $this->id_muatan = (string) ($invoice->id_muatan ?? '');
        $this->tanggal_invoice = $invoice->tanggal_invoice->format('Y-m-d');
        $this->total_tagihan = (string) $invoice->total_tagihan;
        $this->status_invoice = $invoice->status_invoice;
        $this->kode_transaksi = $invoice->kode_transaksi;
        $this->showEdit = true;
        $this->successMessage = null;

        $this->fillTripFields($invoice->trip);

        if ($invoice->muatan) {
            $this->fillMuatanFields($invoice->muatan);
            $this->id_muatan = (string) $invoice->muatan->id_muatan;
        } else {
            $this->fillLatestMuatanForTrip($invoice->trip);
        }

        $this->updateTotalTagihan();

        $this->dispatch('show-edit-invoice-modal');
    }

    public function update(): void
    {
        $this->validate();
        $this->updateTotalTagihan();

        $invoice = Invoice::findOrFail($this->selectedInvoiceId);
        $invoice->update([
            'id_trip' => $this->id_trip,
            'id_muatan' => $this->id_muatan ?: null,
            'tanggal_invoice' => $this->tanggal_invoice,
            'total_tagihan' => $this->total_tagihan,
            'status_invoice' => $this->status_invoice,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data invoice berhasil diperbarui.';
        $this->dispatch('hide-invoice-modals');
    }

    public function delete(int $id): void
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        $this->successMessage = 'Data invoice berhasil dihapus.';

        if ($this->selectedInvoiceId === $id) {
            $this->resetForm();
            $this->dispatch('hide-invoice-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-invoice-modals');
    }

    protected function resetForm(): void
    {
        $this->selectedInvoiceId = null;
        $this->id_trip = '';
        $this->id_muatan = '';
        $this->tanggal_invoice = '';
        $this->total_tagihan = '';
        $this->status_invoice = 'belum_lunas';
        $this->supir_nama = '';
        $this->supir_nomor_polisi = '';
        $this->gaji_supir = '';
        $this->tonase_muat = '';
        $this->tonase_bongkar = '';
        $this->ongkos_angkut = '';
        $this->kode_transaksi = '';
        $this->showEdit = false;
        $this->resetErrorBag();
    }

    protected function fillTripFields(?Trip $trip): void
    {
        if (! $trip) {
            $this->supir_nama = '';
            $this->supir_nomor_polisi = '';
            $this->gaji_supir = '';
            return;
        }

        $this->supir_nama = $trip->supir?->nama_supir ?? '';
        $this->supir_nomor_polisi = $trip->supir?->nomor_polisi ?? '';
        $this->gaji_supir = (string) $trip->biaya_trip;
    }

    protected function fillMuatanFields(?Muatan $muatan): void
    {
        if (! $muatan) {
            $this->tonase_muat = '';
            $this->tonase_bongkar = '';
            $this->ongkos_angkut = '';
            return;
        }

        $this->tonase_muat = (string) $muatan->tonase_muat;
        $this->tonase_bongkar = (string) ($muatan->tonase_bongkar ?? 0);
        $this->ongkos_angkut = (string) $muatan->ongkos_angkut;
    }

    protected function resetMuatanFields(): void
    {
        $this->id_muatan = '';
        $this->tonase_muat = '';
        $this->tonase_bongkar = '';
        $this->ongkos_angkut = '';
    }

    protected function fillLatestMuatanForTrip(?Trip $trip): void
    {
        if (! $trip || ! $trip->supir) {
            $this->resetMuatanFields();
            return;
        }

        $muatan = Muatan::query()
            ->where('id_supir', $trip->supir->id_supir)
            ->with('supir')
            ->orderByDesc('created_at')
            ->first();

        if (! $muatan) {
            $this->resetMuatanFields();
            return;
        }

        $this->id_muatan = (string) $muatan->id_muatan;
        $this->fillMuatanFields($muatan);
    }

    protected function updateKodeTransaksiPreview(): void
    {
        if (! $this->id_trip || ! $this->tanggal_invoice) {
            $this->kode_transaksi = '';
            return;
        }

        $trip = Trip::with('tarif')->find($this->id_trip);
        $sequence = str_pad('00', 2, '0', STR_PAD_LEFT);
        $date = $this->tanggal_invoice;
        $route = $trip?->tarif?->rute ?? '';

        if (! $route) {
            $this->kode_transaksi = '';
            return;
        }

        $route = strtolower($route);
        if (str_contains($route, 'belawan')) {
            $abbrev = 'SMBL';
        } elseif (str_contains($route, 'kuwala') || str_contains($route, 'kuala')) {
            $abbrev = 'SMKT';
        } else {
            $parts = preg_split('/[^a-z]+/', $route, -1, PREG_SPLIT_NO_EMPTY);
            $abbrev = count($parts) >= 2
                ? strtoupper(substr($parts[0], 0, 2).substr($parts[1], 0, 2))
                : strtoupper(implode('', array_map(fn($part) => substr($part, 0, 2), $parts)));
        }

        $this->kode_transaksi = sprintf('TRX%s/%s/%s', $sequence, date('ymd', strtotime($date)), $abbrev);
    }

    protected function updateTotalTagihan(): void
    {
        if ($this->gaji_supir !== '' && $this->ongkos_angkut !== '') {
            $this->total_tagihan = (string) (((float) $this->gaji_supir) + ((float) $this->ongkos_angkut));
        }
    }

    public function with(): array
    {
        return [
            'invoices' => Invoice::query()
              ->with(['trip.supir', 'trip.tarif', 'muatan.supir'])
              ->when($this->search, function ($query) {
                $query->where(function ($query) {
                  $query->where('kode_transaksi', 'like', '%'.$this->search.'%')
                    ->orWhere('status_invoice', 'like', '%'.$this->search.'%')
                    ->orWhereHas('trip.supir', fn ($q) => $q->where('nama_supir', 'like', '%'.$this->search.'%'))
                    ->orWhereHas('trip.tarif', fn ($q) => $q->where('tujuan', 'like', '%'.$this->search.'%')->orWhere('asal', 'like', '%'.$this->search.'%'))
                    ->orWhereHas('muatan.supir', fn ($q) => $q->where('nama_supir', 'like', '%'.$this->search.'%'));
                });
              })
              ->when($this->filter_supir, fn($q) => $q->whereHas('trip.supir', fn($q2) => $q2->where('nama_supir', 'like', '%'.$this->filter_supir.'%')))
              ->when($this->filter_rute, fn($q) => $q->whereHas('trip.tarif', fn($q2) => $q2->where('asal', 'like', '%'.$this->filter_rute.'%')->orWhere('tujuan', 'like', '%'.$this->filter_rute.'%')))
              ->when($this->filter_status, fn($q) => $q->where('status_invoice', $this->filter_status))
              ->when($this->filter_bulan, fn($q) => $q->whereMonth('tanggal_invoice', $this->filter_bulan))
              ->when($this->filter_tahun, fn($q) => $q->whereYear('tanggal_invoice', $this->filter_tahun))
              ->when($this->filter_tanggal, fn($q) => $q->whereDate('tanggal_invoice', $this->filter_tanggal))
              ->orderBy('id_invoice')
              ->paginate(10),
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

    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
    <div class="d-flex align-items-center gap-2 mb-2 mb-sm-0">
      <strong>Total invoice:</strong> {{ $invoices->total() }}
      <div class="position-relative" style="min-width: 320px;">
        <div class="input-group input-group-sm">
          <input
            type="search"
            class="form-control"
            placeholder="Cari kode, supir, rute, status..."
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
      @php
        $currentYear = (int) date('Y');
        $startYear = max(2020, $currentYear - 5);
        $endYear = $currentYear + 1;
      @endphp
      <div class="input-group input-group-sm">
        <select class="form-control" wire:model="filter_bulan">
          <option value="">Semua Bulan</option>
          @foreach(range(1, 12) as $monthItem)
            <option value="{{ $monthItem }}">{{ \DateTime::createFromFormat('!m', $monthItem)->format('F') }}</option>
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
    <button
      type="button"
      class="btn btn-primary btn-sm"
      data-toggle="modal"
      data-target="#modalTambahInvoice"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahInvoice" tabindex="-1" role="dialog" aria-labelledby="modalTambahInvoiceLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahInvoiceLabel">Tambah Invoice</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.admin.invoice._form-fields')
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

  <div class="modal fade" id="modalEditInvoice" tabindex="-1" role="dialog" aria-labelledby="modalEditInvoiceLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditInvoiceLabel">Edit Invoice</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.admin.invoice._form-fields')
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
          <th>No. Invoice</th>
          <th>Kode Transaksi</th>
          <th>Tanggal Invoice</th>
          <th>Trip / Muatan</th>
          <th>Supir</th>
          <th>Tonase Muat</th>
          <th>Tonase Bongkar</th>
          <th>Gaji Supir</th>
          <th>Ongkos Angkut</th>
          <th>Status</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($invoices as $invoice)
          <tr>
            <td>#{{ $invoice->id_invoice }}</td>
            <td>{{ $invoice->kode_transaksi }}</td>
            <td>{{ $invoice->tanggal_invoice->format('d/m/Y') }}</td>
            <td>
              Trip #{{ $invoice->id_trip }}
              @if ($invoice->trip)
                <br><small class="text-muted">{{ $invoice->trip->muatan }}</small>
              @endif
            </td>
            <td>
              @if ($invoice->trip?->supir)
                {{ $invoice->trip->supir->nama_supir }}
                <br><small class="text-muted">({{ $invoice->trip->supir->nomor_polisi }})</small>
              @endif
            </td>
            <td>{{ $invoice->muatan?->tonase_muat ? number_format($invoice->muatan->tonase_muat, 0, ',', '.') : '-' }}</td>
            <td>{{ $invoice->muatan?->tonase_bongkar ? number_format($invoice->muatan->tonase_bongkar, 0, ',', '.') : '-' }}</td>
            <td>
              @if ($invoice->trip)
                Rp {{ number_format($invoice->trip->biaya_trip, 0, ',', '.') }}
              @else
                -
              @endif
            </td>
            <td>
              @if ($invoice->muatan)
                Rp {{ number_format($invoice->muatan->ongkos_angkut, 0, ',', '.') }}
              @else
                -
              @endif
            </td>
            <td>
              @php
                $statusClass = match ($invoice->status_invoice) {
                    'lunas' => 'success',
                    'batal' => 'secondary',
                    default => 'warning',
                };
                $statusLabel = match ($invoice->status_invoice) {
                    'lunas' => 'Lunas',
                    'batal' => 'Batal',
                    default => 'Belum Lunas',
                };
              @endphp
              <span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span>
            </td>
            <td>
              <button type="button" wire:click="edit({{ $invoice->id_invoice }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $invoice->id_invoice }})"
                wire:confirm="Yakin ingin menghapus invoice ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="text-center">Belum ada data invoice</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $invoices->links('pagination::bootstrap-4') }}
  </div>
</div>

@script
<script>
  $wire.on('show-edit-invoice-modal', () => {
    $('#modalEditInvoice').modal('show');
  });

  $wire.on('hide-invoice-modals', () => {
    $('#modalTambahInvoice').modal('hide');
    $('#modalEditInvoice').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditInvoice').modal('show');
    }
  });
</script>
@endscript
