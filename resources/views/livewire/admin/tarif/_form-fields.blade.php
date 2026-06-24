<div class="row">
  <div class="col-md-6 form-group">
    <label for="tarifAsal">Asal</label>
    <input id="tarifAsal" type="text" class="form-control @error('asal') is-invalid @enderror" wire:model.defer="asal" placeholder="Contoh: Seimangke">
    @error('asal') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="tarifTujuan">Tujuan</label>
    <input id="tarifTujuan" type="text" class="form-control @error('tujuan') is-invalid @enderror" wire:model.defer="tujuan" placeholder="Contoh: Surabaya">
    @error('tujuan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="tarifPerjalanan">Ongkos Angkut per Ton (Rp)</label>
    <input id="tarifPerjalanan" type="number" min="0" step="1" class="form-control @error('tarif_perjalanan') is-invalid @enderror" wire:model.defer="tarif_perjalanan">
    @error('tarif_perjalanan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group mb-0">
    <label for="tarifKeterangan">Keterangan</label>
    <input id="tarifKeterangan" type="text" class="form-control @error('keterangan') is-invalid @enderror" wire:model.defer="keterangan" placeholder="Catatan tambahan (opsional)">
    @error('keterangan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
