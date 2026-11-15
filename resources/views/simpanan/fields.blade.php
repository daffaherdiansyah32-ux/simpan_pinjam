<label for="anggota_id">Anggota</label>
<select id="anggota_id" name="anggota_id" required>
    <option value="">Pilih anggota</option>
    @foreach($anggotas as $anggota)
        <option value="{{ $anggota->id }}" @selected(old('anggota_id', $simpanan->anggota_id ?? '') == $anggota->id)>{{ $anggota->nomor_anggota }} · {{ $anggota->nama }}</option>
    @endforeach
</select>
@error('anggota_id')<div class="field-error">{{ $message }}</div>@enderror
<label for="tanggal">Tanggal transaksi</label>
<input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $simpanan->tanggal ?? now()->toDateString()) }}" required>
@error('tanggal')<div class="field-error">{{ $message }}</div>@enderror
<label for="jumlah">Jumlah (Rp)</label>
<input id="jumlah" name="jumlah" type="number" min="1" step="0.01" value="{{ old('jumlah', $simpanan->jumlah ?? '') }}" required>
@error('jumlah')<div class="field-error">{{ $message }}</div>@enderror
<label for="keterangan">Keterangan <span class="muted">(opsional)</span></label>
<input id="keterangan" name="keterangan" value="{{ old('keterangan', $simpanan->keterangan ?? '') }}" maxlength="255">
@error('keterangan')<div class="field-error">{{ $message }}</div>@enderror
