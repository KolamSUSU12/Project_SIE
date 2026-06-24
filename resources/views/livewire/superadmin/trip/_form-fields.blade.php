<div class="row">
  <div class="col-md-6 form-group">
    <label for="tripDataMuatan">Data Muatan</label>
    <select id="tripDataMuatan" class="form-control" wire:model.live="selected_muatan_id">
      <option value="">Pilih data muatan</option>
      @foreach ($muatanDataOptions as $option)
        <option value="{{ $option['id'] }}">{{ $option['label'] }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-6 form-group">
    <label for="tripSupir">Supir</label>
    <input type="hidden" wire:model.defer="id_supir">
    <select id="tripSupir" class="form-control @error('id_supir') is-invalid @enderror" disabled>
      <option value="">Pilih supir</option>
      @foreach ($supirs as $supir)
        <option value="{{ $supir->id_supir }}" {{ $id_supir === (string) $supir->id_supir ? 'selected' : '' }}>
          {{ $supir->nama_supir }} — {{ $supir->nomor_polisi ?? 'tanpa nomor polisi' }}
        </option>
      @endforeach
    </select>
    @error('id_supir') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="tripTarif">Rute Distribusi (dari Seimangke)</label>
    <input type="hidden" wire:model.defer="id_tarif">
    <select id="tripTarif" class="form-control @error('id_tarif') is-invalid @enderror" disabled>
      <option value="">Pilih kota tujuan</option>
      @foreach ($tarifs as $tarif)
        <option value="{{ $tarif->id_tarif }}" {{ $id_tarif === (string) $tarif->id_tarif ? 'selected' : '' }}>
          Seimangke → {{ $tarif->tujuan }}
          @if ($tarif->hasPerTripCapacityPricing())
            
          @else
            (Rp {{ number_format($tarif->tarif_perjalanan, 0, ',', '.') }}/ton)
          @endif
        </option>
      @endforeach
    </select>
    @error('id_tarif') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="tripTanggalMulai">Tanggal Mulai</label>
    <input id="tripTanggalMulai" type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" wire:model.defer="tanggal_mulai">
    @error('tanggal_mulai') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="tripTanggalSelesai">Tanggal Selesai</label>
    <input id="tripTanggalSelesai" type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" wire:model.defer="tanggal_selesai">
    @error('tanggal_selesai') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="tripStatus">Status Trip</label>
    <select id="tripStatus" class="form-control @error('status_trip') is-invalid @enderror" wire:model.defer="status_trip">
      <option value="rencana">Rencana</option>
      <option value="berjalan">Berjalan</option>
      <option value="selesai">Selesai</option>
      <option value="batal">Batal</option>
    </select>
    @error('status_trip') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="tripBeratMuatan">Ukuran Tangki</label>
    <input type="hidden" wire:model.live="berat_muatan_kg">
    <select id="tripBeratMuatan" class="form-control @error('berat_muatan_kg') is-invalid @enderror" disabled>
      <option value="">Pilih Ukuran Tangki</option>
      @foreach ($muatanOptions as $option)
        <option value="{{ $option['value'] }}" {{ $berat_muatan_kg === (string) $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
      @endforeach
    </select>
    @error('berat_muatan_kg') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group mb-0">
    <label for="tripBiaya">Biaya Trip (Rp)</label>
    <input id="tripBiaya" type="number" min="0" step="1" class="form-control @error('biaya_trip') is-invalid @enderror" wire:model.defer="biaya_trip" readonly>
    @error('biaya_trip') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
    @if ($tarifInfo)
      <small class="text-muted d-block mt-1">
        {{ $tarifInfo }}
      </small>
    @else
      <small class="text-muted d-block mt-1">Pilih rute dan kapasitas muatan untuk menghitung biaya otomatis.</small>
    @endif
  </div>
</div>
