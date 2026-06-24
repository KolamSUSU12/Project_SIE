<div class="row">
  <div class="col-md-6 form-group">
    <label for="gajiSupir">Supir</label>
    <select id="gajiSupir" class="form-control @error('id_supir') is-invalid @enderror" wire:model.live="id_supir">
      <option value="">Pilih supir</option>
      @foreach ($supirs as $supir)
        <option value="{{ $supir->id_supir }}">{{ $supir->nama_supir }}</option>
      @endforeach
    </select>
    @error('id_supir') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-3 form-group">
    <label for="gajiBulan">Bulan</label>
    <select id="gajiBulan" class="form-control @error('bulan') is-invalid @enderror" wire:model.live="bulan">
      <option value="">Pilih bulan</option>
      @foreach (range(1, 12) as $bulanItem)
        <option value="{{ $bulanItem }}">{{ \App\Models\GajiSupir::namaBulan($bulanItem) }}</option>
      @endforeach
    </select>
    @error('bulan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-3 form-group">
    <label for="gajiTahun">Tahun</label>
    <input id="gajiTahun" type="number" min="2000" max="2100" class="form-control @error('tahun') is-invalid @enderror" wire:model.live="tahun" placeholder="2026">
    @error('tahun') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-4 form-group">
    <label for="gajiJumlahTrip">Jumlah Trip (selesai)</label>
    <input id="gajiJumlahTrip" type="number" min="0" class="form-control @error('jumlah_trip') is-invalid @enderror" wire:model.defer="jumlah_trip" readonly>
    @error('jumlah_trip') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
    <small class="text-muted">Dihitung otomatis dari trip selesai di periode ini.</small>
  </div>
  <div class="col-md-4 form-group">
    <label for="gajiTotal">Total Gaji (Rp)</label>
    <input id="gajiTotal" type="number" min="0" step="1" class="form-control @error('total_gaji') is-invalid @enderror" wire:model.defer="total_gaji">
    @error('total_gaji') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
    <small class="text-muted">Default: total biaya trip selesai (bisa disesuaikan).</small>
  </div>
  <div class="col-md-4 form-group mb-0">
    <label for="gajiTanggalBayar">Tanggal Bayar</label>
    <input id="gajiTanggalBayar" type="date" class="form-control @error('tanggal_bayar') is-invalid @enderror" wire:model.defer="tanggal_bayar">
    @error('tanggal_bayar') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
    <small class="text-muted">Kosongkan jika gaji belum dibayar.</small>
  </div>
</div>
