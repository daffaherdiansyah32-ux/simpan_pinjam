<label for="anggota_id">Anggota</label>
<select id="anggota_id" name="anggota_id" required>
    <option value="">Pilih anggota</option>
    @foreach($anggotas as $anggota)
        <option value="{{ $anggota->id }}" @selected(old('anggota_id', $pinjaman->anggota_id ?? '') == $anggota->id)>{{ $anggota->nomor_anggota }} · {{ $anggota->nama }}</option>
    @endforeach
</select>
@error('anggota_id')<div class="field-error">{{ $message }}</div>@enderror
<label for="tanggal">Tanggal transaksi</label>
<input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $pinjaman->tanggal ?? now()->toDateString()) }}" required>
@error('tanggal')<div class="field-error">{{ $message }}</div>@enderror
<label for="jumlah">Jumlah (Rp)</label>
<input id="jumlah" name="jumlah" type="number" min="1" step="0.01" value="{{ old('jumlah', $pinjaman->jumlah ?? '') }}" required>
@error('jumlah')<div class="field-error">{{ $message }}</div>@enderror
<label for="status">Status</label>
<select id="status" name="status" required>
    @foreach(['Belum Lunas', 'Lunas'] as $status)
        <option value="{{ $status }}" @selected(old('status', $pinjaman->status ?? 'Belum Lunas') === $status)>{{ $status }}</option>
    @endforeach
</select>
@error('status')<div class="field-error">{{ $message }}</div>@enderror
<label for="keterangan">Keterangan <span class="muted">(opsional)</span></label>
<input id="keterangan" name="keterangan" value="{{ old('keterangan', $pinjaman->keterangan ?? '') }}" maxlength="255">
@error('keterangan')<div class="field-error">{{ $message }}</div>@enderror
