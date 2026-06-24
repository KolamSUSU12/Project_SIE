<div class="row">
  <div class="col-md-6 form-group">
    <label for="pembayaranInvoice">Invoice</label>
    <select id="pembayaranInvoice" class="form-control @error('id_invoice') is-invalid @enderror" wire:model="id_invoice">
      <option value="">Pilih invoice</option>
      @foreach ($invoices as $invoice)
        <option value="{{ $invoice->id_invoice }}">
          Invoice #{{ $invoice->id_invoice }}
          @if ($invoice->trip)
            — Trip: {{ $invoice->trip->muatan }}
          @endif
        </option>
      @endforeach
    </select>
    @error('id_invoice') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="pembayaranSupir">Supir</label>
    <input id="pembayaranSupir" type="text" class="form-control" wire:model="supir" readonly>
  </div>
  <div class="col-md-6 form-group">
    <label for="pembayaranBiaya">Biaya</label>
    <select id="pembayaranBiaya" class="form-control @error('biaya') is-invalid @enderror" wire:model="biaya">
      <option value="">Pilih biaya</option>
      <option value="gaji_supir">Gaji Supir</option>
      <option value="ongkos_angkut">Ongkos Angkut</option>
    </select>
    @error('biaya') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="pembayaranTotalBiaya">Total Biaya (Rp)</label>
    <input id="pembayaranTotalBiaya" type="number" min="0" step="1" class="form-control" wire:model="total_biaya" readonly>
  </div>
  <div class="col-md-6 form-group">
    <label for="pembayaranTanggal">Tanggal Bayar</label>
    <input id="pembayaranTanggal" type="date" class="form-control @error('tanggal_bayar') is-invalid @enderror" wire:model.defer="tanggal_bayar">
    @error('tanggal_bayar') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="pembayaranJumlah">Jumlah Bayar (Rp)</label>
    <input id="pembayaranJumlah" type="number" min="0" step="1" class="form-control @error('jumlah_bayar') is-invalid @enderror" wire:model="jumlah_bayar" readonly>
    @error('jumlah_bayar') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="pembayaranMetode">Metode Bayar</label>
    <select id="pembayaranMetode" class="form-control @error('metode_bayar') is-invalid @enderror" wire:model.defer="metode_bayar">
      <option value="">Pilih metode</option>
      <option value="transfer">Transfer Bank</option>
      <option value="tunai">Tunai</option>
      <option value="qris">QRIS</option>
      <option value="lainnya">Lainnya</option>
    </select>
    @error('metode_bayar') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="form-group mb-0">
  <label for="pembayaranStatus">Status Bayar</label>
  <select id="pembayaranStatus" class="form-control @error('status_bayar') is-invalid @enderror" wire:model.defer="status_bayar">
    <option value="pending">Pending</option>
    <option value="sukses">Sukses</option>
    <option value="gagal">Gagal</option>
    <option value="batal">Batal</option>
  </select>
  @error('status_bayar') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
