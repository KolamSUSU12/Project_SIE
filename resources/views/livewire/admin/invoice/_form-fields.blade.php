<div class="row">
  <div class="col-md-6 form-group">
    <label for="invoiceTrip">Trip</label>
    <select id="invoiceTrip" class="form-control @error('id_trip') is-invalid @enderror" wire:model="id_trip">
      <option value="">Pilih trip</option>
      @foreach ($trips as $trip)
        <option value="{{ $trip->id_trip }}">
          Trip #{{ $trip->id_trip }} — {{ $trip->muatan }} ({{ $trip->tanggal_trip->format('d/m/Y') }})
        </option>
      @endforeach
    </select>
    @error('id_trip') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="invoiceTanggal">Tanggal Invoice</label>
    <input id="invoiceTanggal" type="date" class="form-control @error('tanggal_invoice') is-invalid @enderror" wire:model.defer="tanggal_invoice">
    @error('tanggal_invoice') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-12 form-group">
    <label for="invoiceKodeTransaksi">Kode Transaksi</label>
    <input id="invoiceKodeTransaksi" type="text" class="form-control" wire:model="kode_transaksi" readonly>
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="invoiceSupir">Supir</label>
    <input id="invoiceSupir" type="text" class="form-control" wire:model="supir_nama" readonly>
  </div>
  <div class="col-md-6 form-group">
    <label for="invoicePolisi">Nomor Polisi</label>
    <input id="invoicePolisi" type="text" class="form-control" wire:model="supir_nomor_polisi" readonly>
  </div>
</div>
<div class="row">
  <div class="col-md-3 form-group">
    <label for="invoiceGajiSupir">Gaji Supir (Rp)</label>
    <input id="invoiceGajiSupir" type="text" class="form-control" readonly value="{{ $gaji_supir !== '' ? number_format((float) $gaji_supir, 0, ',', '.') : '' }}">
  </div>
  <div class="col-md-3 form-group">
    <label for="invoiceTonaseMuat">Tonase Muat (kg)</label>
    <input id="invoiceTonaseMuat" type="text" class="form-control" readonly value="{{ $tonase_muat !== '' ? number_format((float) $tonase_muat, 0, ',', '.') : '' }}">
  </div>
  <div class="col-md-3 form-group">
    <label for="invoiceTonaseBongkar">Tonase Bongkar (kg)</label>
    <input id="invoiceTonaseBongkar" type="text" class="form-control" readonly value="{{ $tonase_bongkar !== '' ? number_format((float) $tonase_bongkar, 0, ',', '.') : '' }}">
  </div>
  <div class="col-md-3 form-group">
    <label for="invoiceOngkosAngkut">Ongkos Angkut (Rp)</label>
    <input id="invoiceOngkosAngkut" type="text" class="form-control" readonly value="{{ $ongkos_angkut !== '' ? number_format((float) $ongkos_angkut, 0, ',', '.') : '' }}">
  </div>
</div>
<div class="row">
  <div class="col-md-12 form-group mb-0">
    <label for="invoiceStatus">Status Invoice</label>
    <select id="invoiceStatus" class="form-control @error('status_invoice') is-invalid @enderror" wire:model.defer="status_invoice">
      <option value="belum_lunas">Belum Lunas</option>
      <option value="lunas">Lunas</option>
      <option value="batal">Batal</option>
    </select>
    @error('status_invoice') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
