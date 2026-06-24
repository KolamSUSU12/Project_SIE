<div class="row">
  <div class="col-md-6 form-group">
    <label for="supirNama">Nama Supir</label>
    <input id="supirNama" type="text" class="form-control @error('nama_supir') is-invalid @enderror" wire:model.defer="nama_supir" placeholder="Contoh: Budi Santoso">
    @error('nama_supir') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="supirNoHp">No. HP</label>
    <input id="supirNoHp" type="text" class="form-control @error('no_hp') is-invalid @enderror" wire:model.defer="no_hp" placeholder="081234567890">
    @error('no_hp') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="supirNomorPolisi">Nomor Polisi</label>
    <input id="supirNomorPolisi" type="text" class="form-control @error('nomor_polisi') is-invalid @enderror" wire:model.defer="nomor_polisi" placeholder="Contoh: B 1234 ABC">
    @error('nomor_polisi') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="supirKapasitasTruk">Kapasitas Truk</label>
    <select id="supirKapasitasTruk" class="form-control @error('kapasitas_truk') is-invalid @enderror" wire:model.defer="kapasitas_truk">
      <option value="">Pilih kapasitas</option>
      <option value="26">26 - 27 ton</option>
      <option value="27">27 - 28 ton</option>
      <option value="28">28 - 29 ton</option>
      <option value="29">29 - 30 ton</option>
      <option value="30">30 - 31 ton</option>
    </select>
    @error('kapasitas_truk') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="supirStatus">Status</label>
    <select id="supirStatus" class="form-control @error('status') is-invalid @enderror" wire:model.defer="status">
      <option value="aktif">Aktif</option>
      <option value="nonaktif">Nonaktif</option>
    </select>
    @error('status') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="form-group mb-0">
  <label for="supirAlamat">Alamat</label>
  <textarea id="supirAlamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" wire:model.defer="alamat" placeholder="Alamat lengkap supir"></textarea>
  @error('alamat') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
