<?php

use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\Supir;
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

    public $selectedPembayaranId = null;

    public $search = '';
    public $filter_bulan = '';
    public $filter_tahun = '';
    public $filter_supir = '';
    public $filter_invoice = '';
    public $filter_status = '';
    public $filter_tanggal = '';
    public $suggestions = [];

    public $id_invoice = '';

    public $supir = '';

    public $biaya = '';

    public $total_biaya = '';

    public $tanggal_bayar = '';

    public $jumlah_bayar = '';

    public $metode_bayar = '';

    public $status_bayar = 'pending';

    public $showEdit = false;

    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'id_invoice' => ['required', 'exists:invoice,id_invoice'],
            'biaya' => ['required', 'in:gaji_supir,ongkos_angkut'],
            'tanggal_bayar' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:0'],
            'metode_bayar' => ['required', 'in:transfer,tunai,qris,lainnya'],
            'status_bayar' => ['required', 'in:pending,sukses,gagal,batal'],
        ];
    }

    public function prepareCreate(): void
    {
        $this->resetForm();
    }

    public function updated($propertyName): void
    {
        if ($propertyName === 'id_invoice') {
            $this->fillSupirFromInvoice();
        }

        if (in_array($propertyName, ['id_invoice', 'biaya'], true)) {
            $this->updateTotalBiaya();
        }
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

    public function updatingFilterInvoice(): void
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

    protected function fillSupirFromInvoice(): void
    {
        $this->supir = '';

        if (! $this->id_invoice) {
            return;
        }

        $invoice = Invoice::with(['trip.supir', 'muatan.supir'])->find($this->id_invoice);

        if (! $invoice) {
            return;
        }

        $this->supir = $this->getInvoiceSupir($invoice);
    }

    protected function getInvoiceSupir(Invoice $invoice): string
    {
        return $invoice->trip?->supir?->nama_supir
            ?? $invoice->muatan?->supir?->nama_supir
            ?? '';
    }

    public function create(): void
    {
        $this->updateTotalBiaya();
        $this->validate();

        $pembayaran = Pembayaran::create([
            'id_invoice' => $this->id_invoice,
            'tanggal_bayar' => $this->tanggal_bayar,
            'jumlah_bayar' => $this->jumlah_bayar,
            'metode_bayar' => $this->metode_bayar,
            'status_bayar' => $this->status_bayar,
        ]);

        $this->syncInvoiceStatus((int) $pembayaran->id_invoice);

        $this->resetForm();
        $this->successMessage = 'Data pembayaran berhasil ditambahkan.';
        $this->dispatch('hide-pembayaran-modals');
    }

    public function edit(int $id): void
    {
        $pembayaran = Pembayaran::with('invoice.trip', 'invoice.muatan')->findOrFail($id);

        $this->selectedPembayaranId = $pembayaran->id_pembayaran;
        $this->id_invoice = (string) $pembayaran->id_invoice;
        $this->supir = '';
        $this->tanggal_bayar = $pembayaran->tanggal_bayar->format('Y-m-d');
        $this->jumlah_bayar = (string) $pembayaran->jumlah_bayar;
        $this->metode_bayar = $pembayaran->metode_bayar;
        $this->status_bayar = $pembayaran->status_bayar;
        $this->biaya = '';
        $this->total_biaya = '';

        $invoice = Invoice::with(['trip.supir', 'muatan.supir'])->find($pembayaran->id_invoice);

        if ($invoice) {
            $this->supir = $this->getInvoiceSupir($invoice);

            if ($invoice->trip && (string) $invoice->trip->biaya_trip === $this->jumlah_bayar) {
                $this->biaya = 'gaji_supir';
            } elseif ($invoice->muatan && (string) $invoice->muatan->ongkos_angkut === $this->jumlah_bayar) {
                $this->biaya = 'ongkos_angkut';
            }
        }

        $this->updateTotalBiaya();

        $this->showEdit = true;
        $this->successMessage = null;

        $this->dispatch('show-edit-pembayaran-modal');
    }

    public function update(): void
    {
        $this->updateTotalBiaya();
        $this->validate();

        $pembayaran = Pembayaran::findOrFail($this->selectedPembayaranId);
        $oldInvoiceId = (int) $pembayaran->id_invoice;

        $pembayaran->update([
            'id_invoice' => $this->id_invoice,
            'tanggal_bayar' => $this->tanggal_bayar,
            'jumlah_bayar' => $this->jumlah_bayar,
            'metode_bayar' => $this->metode_bayar,
            'status_bayar' => $this->status_bayar,
        ]);

        $this->syncInvoiceStatus($oldInvoiceId);
        $this->syncInvoiceStatus((int) $this->id_invoice);

        $this->resetForm();
        $this->successMessage = 'Data pembayaran berhasil diperbarui.';
        $this->dispatch('hide-pembayaran-modals');
    }

    public function delete(int $id): void
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $invoiceId = (int) $pembayaran->id_invoice;
        $pembayaran->delete();

        $this->syncInvoiceStatus($invoiceId);

        $this->successMessage = 'Data pembayaran berhasil dihapus.';

        if ($this->selectedPembayaranId === $id) {
            $this->resetForm();
            $this->dispatch('hide-pembayaran-modals');
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->dispatch('hide-pembayaran-modals');
    }

    protected function updateTotalBiaya(): void
    {
        if (! $this->id_invoice || ! $this->biaya) {
            $this->total_biaya = '';
            return;
        }

        $invoice = Invoice::with(['trip', 'muatan'])->find($this->id_invoice);

        if (! $invoice) {
            $this->total_biaya = '';
            return;
        }

        $this->total_biaya = match ($this->biaya) {
            'gaji_supir' => (string) ($invoice->trip?->biaya_trip ?? 0),
            'ongkos_angkut' => (string) ($invoice->muatan?->ongkos_angkut ?? 0),
            default => '',
        };

        if ($this->total_biaya !== '') {
            $this->jumlah_bayar = $this->total_biaya;
        }
    }

    protected function syncInvoiceStatus(int $invoiceId): void
    {
        $invoice = Invoice::find($invoiceId);

        if (! $invoice || $invoice->status_invoice === 'batal') {
            return;
        }

        $totalPaid = Pembayaran::query()
            ->where('id_invoice', $invoiceId)
            ->where('status_bayar', 'sukses')
            ->sum('jumlah_bayar');

        $invoice->update([
            'status_invoice' => $totalPaid >= $invoice->total_tagihan ? 'lunas' : 'belum_lunas',
        ]);
    }

    protected function resetForm(): void
    {
        $this->selectedPembayaranId = null;
        $this->id_invoice = '';
        $this->supir = '';
        $this->biaya = '';
        $this->total_biaya = '';
        $this->tanggal_bayar = '';
        $this->jumlah_bayar = '';
        $this->metode_bayar = '';
        $this->status_bayar = 'pending';
        $this->showEdit = false;
        $this->resetErrorBag();
    }

    public function with(): array
    {
        return [
            'pembayarans' => Pembayaran::query()
              ->with(['invoice.trip'])
              ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('tanggal_bayar', 'like', '%'.$this->search.'%')
                        ->orWhere('jumlah_bayar', 'like', '%'.$this->search.'%')
                        ->orWhere('metode_bayar', 'like', '%'.$this->search.'%')
                        ->orWhere('status_bayar', 'like', '%'.$this->search.'%')
                        ->orWhereHas('invoice.trip.supir', fn ($q) => $q->where('nama_supir', 'like', '%'.$this->search.'%'))
                        ->orWhereHas('invoice', fn ($q) => $q->where('id_invoice', 'like', '%'.$this->search.'%'));
                });
              })
              ->when($this->filter_supir, fn($q) => $q->whereHas('invoice.trip.supir', fn($q2) => $q2->where('nama_supir', 'like', '%'.$this->filter_supir.'%')))
              ->when($this->filter_invoice, fn($q) => $q->where('id_invoice', 'like', '%'.$this->filter_invoice.'%'))
              ->when($this->filter_status, fn($q) => $q->where('status_bayar', $this->filter_status))
              ->when($this->filter_bulan, fn($q) => $q->whereMonth('tanggal_bayar', $this->filter_bulan))
              ->when($this->filter_tahun, fn($q) => $q->whereYear('tanggal_bayar', $this->filter_tahun))
              ->when($this->filter_tanggal, fn($q) => $q->whereDate('tanggal_bayar', $this->filter_tanggal))
              ->orderByDesc('tanggal_bayar')
              ->paginate(10),
            'invoices' => Invoice::query()
                ->with(['trip', 'muatan'])
                ->orderByDesc('tanggal_invoice')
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
      <strong>Total pembayaran:</strong> {{ $pembayarans->total() }}
      <div class="position-relative" style="min-width: 320px;">
        <div class="input-group input-group-sm">
          <input
            type="search"
            class="form-control"
            placeholder="Cari invoice, supir, tanggal, status..."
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
      data-target="#modalTambahPembayaran"
      wire:click="prepareCreate"
    >
      <i class="fas fa-plus mr-1"></i> Tambah Data
    </button>
  </div>

  <div class="modal fade" id="modalTambahPembayaran" tabindex="-1" role="dialog" aria-labelledby="modalTambahPembayaranLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahPembayaranLabel">Tambah Pembayaran</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="create">
          <div class="modal-body">
            @include('livewire.admin.pembayaran._form-fields')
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

  <div class="modal fade" id="modalEditPembayaran" tabindex="-1" role="dialog" aria-labelledby="modalEditPembayaranLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditPembayaranLabel">Edit Pembayaran</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="cancelEdit">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form wire:submit.prevent="update">
          <div class="modal-body">
            @include('livewire.admin.pembayaran._form-fields')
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
          <th>Tanggal Bayar</th>
          <th>Invoice</th>
          <th>Supir</th>
          <th>Biaya</th>
          <th>Total Biaya</th>
          <th>Jumlah Bayar</th>
          <th>Metode</th>
          <th>Status</th>
          <th style="width: 120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pembayarans as $pembayaran)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pembayaran->tanggal_bayar->format('d/m/Y') }}</td>
            <td>
              Invoice #{{ $pembayaran->id_invoice }}
              @if ($pembayaran->invoice?->trip)
                <br><small class="text-muted">{{ $pembayaran->invoice->trip->muatan }}</small>
              @endif
            </td>
            <td>
              {{ $pembayaran->invoice?->trip?->supir?->nama_supir
                  ?? $pembayaran->invoice?->muatan?->supir?->nama_supir
                  ?? '-' }}
            </td>
            <td>
              @if ($pembayaran->invoice?->trip && $pembayaran->jumlah_bayar == $pembayaran->invoice->trip->biaya_trip)
                Gaji Supir
              @elseif ($pembayaran->invoice?->muatan && $pembayaran->jumlah_bayar == $pembayaran->invoice->muatan->ongkos_angkut)
                Ongkos Angkut
              @else
                -
              @endif
            </td>
            <td>
              @if ($pembayaran->invoice?->trip && $pembayaran->jumlah_bayar == $pembayaran->invoice->trip->biaya_trip)
                Rp {{ number_format($pembayaran->invoice->trip->biaya_trip, 0, ',', '.') }}
              @elseif ($pembayaran->invoice?->muatan && $pembayaran->jumlah_bayar == $pembayaran->invoice->muatan->ongkos_angkut)
                Rp {{ number_format($pembayaran->invoice->muatan->ongkos_angkut, 0, ',', '.') }}
              @else
                -
              @endif
            </td>
            <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
            <td>{{ ucfirst($pembayaran->metode_bayar) }}</td>
            <td>
              @php
                $statusClass = match ($pembayaran->status_bayar) {
                    'sukses' => 'success',
                    'gagal', 'batal' => 'secondary',
                    default => 'warning',
                };
              @endphp
              <span class="badge badge-{{ $statusClass }}">{{ ucfirst($pembayaran->status_bayar) }}</span>
            </td>
            <td>
              <button type="button" wire:click="edit({{ $pembayaran->id_pembayaran }})" class="btn btn-sm btn-warning mr-1" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button
                type="button"
                wire:click="delete({{ $pembayaran->id_pembayaran }})"
                wire:confirm="Yakin ingin menghapus pembayaran ini?"
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">Belum ada data pembayaran</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $pembayarans->links('pagination::bootstrap-4') }}
  </div>
</div>

@script
<script>
  $wire.on('show-edit-pembayaran-modal', () => {
    $('#modalEditPembayaran').modal('show');
  });

  $wire.on('hide-pembayaran-modals', () => {
    $('#modalTambahPembayaran').modal('hide');
    $('#modalEditPembayaran').modal('hide');
  });

  Livewire.hook('message.processed', () => {
    if ($wire.showEdit) {
      $('#modalEditPembayaran').modal('show');
    }
  });
</script>
@endscript
