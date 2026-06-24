<div class="row">
  <div class="col-md-6 form-group">
    <label for="biayaTrip">Trip</label>
    <select id="biayaTrip" class="form-control @error('id_trip') is-invalid @enderror" wire:model.defer="id_trip">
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
    <label for="biayaTanggal">Tanggal</label>
    <input id="biayaTanggal" type="date" class="form-control @error('tanggal') is-invalid @enderror" wire:model.defer="tanggal">
    @error('tanggal') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="row">
  <div class="col-md-6 form-group">
    <label for="biayaJenis">Jenis Biaya</label>
    <select id="biayaJenis" class="form-control @error('jenis_biaya') is-invalid @enderror" wire:model.defer="jenis_biaya">
      <option value="">Pilih jenis biaya</option>
      <option value="Solar">Solar</option>
      <option value="Tol">Tol</option>
      <option value="Makan">Makan</option>
      <option value="Parkir">Parkir</option>
      <option value="Perbaikan">Perbaikan</option>
      <option value="Lainnya">Lainnya</option>
    </select>
    @error('jenis_biaya') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
  <div class="col-md-6 form-group">
    <label for="biayaNominal">Nominal (Rp)</label>
    <input id="biayaNominal" type="number" min="0" step="1" class="form-control @error('nominal') is-invalid @enderror" wire:model.defer="nominal">
    @error('nominal') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
  </div>
</div>
<div class="form-group mb-0">
  <label for="biayaKeterangan">Keterangan</label>
  <textarea id="biayaKeterangan" rows="2" class="form-control @error('keterangan') is-invalid @enderror" wire:model.defer="keterangan" placeholder="Catatan tambahan (opsional)"></textarea>
  @error('keterangan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
</div>
