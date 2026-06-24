<div class="form-group">
  <label>Tanggal Muatan</label>
  <input name="tanggal_muatan" id="tanggal_muatan" type="date" class="form-control @error('tanggal_muatan') is-invalid @enderror" wire:model.defer="tanggal_muatan">
  @error('tanggal_muatan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>

<div class="form-group">
  <label>Supir</label>
  <select class="form-control @error('id_supir') is-invalid @enderror" wire:model.defer="id_supir">
    <option value="">Pilih supir</option>
    @foreach ($supirs as $supir)
      <option value="{{ $supir->id_supir }}">
        {{ $supir->nama_supir }} — {{ $supir->nomor_polisi ?? 'tanpa nomor polisi' }}
      </option>
    @endforeach
  </select>
  @error('id_supir') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
@if ($tonase_muat && $supirs->isEmpty())
  <div class="alert alert-info mt-2">
    Tidak ada supir aktif untuk kapasitas muat tersebut.
  </div>
@endif

<div class="form-group">
  <label>Tonase Muat (kg)</label>
  <input id="tonaseMuatRaw" type="hidden" wire:model="tonase_muat">
  <input id="tonaseMuatFormatted" type="text" inputmode="numeric" class="form-control @error('tonase_muat') is-invalid @enderror" wire:ignore autocomplete="off" placeholder="Contoh: 27.800" value="{{ $tonase_muat !== '' ? number_format((int) $tonase_muat, 0, ',', '.') : '' }}" autofocus>
  @error('tonase_muat') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
<div class="form-group">
  <label>Tonase Bongkar (kg)</label>
  <input id="tonaseBongkarRaw" type="hidden" wire:model="tonase_bongkar">
  <input id="tonaseBongkarFormatted" type="text" inputmode="numeric" class="form-control @error('tonase_bongkar') is-invalid @enderror" wire:ignore autocomplete="off" placeholder="Contoh: 26.900" value="{{ $tonase_bongkar !== '' ? number_format((int) $tonase_bongkar, 0, ',', '.') : '' }}">
  @error('tonase_bongkar') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
<div class="form-group">
  <label>Susut (kg)</label>
  <input type="number" class="form-control" wire:model="susut" readonly>
</div>
<div class="form-group">
  <label>Rute</label>
  <select class="form-control @error('biaya_dropdown') is-invalid @enderror" wire:model.defer="biaya_dropdown">
    <option value="">Pilih rute</option>
    <option value="140000">Seimangke → Belawan</option>
    <option value="62000">Seimangke → Kuwala Tanjung</option>
  </select>
  @error('biaya_dropdown') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
<div class="form-group">
  <label>Ongkos Angkut</label>
  <input type="text" class="form-control" wire:model="ongkos_angkut" readonly>
</div>
