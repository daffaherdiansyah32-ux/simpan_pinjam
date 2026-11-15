<label for="nomor_anggota">Nomor anggota</label>
<input id="nomor_anggota" name="nomor_anggota" value="{{ old('nomor_anggota', $anggota->nomor_anggota ?? '') }}" maxlength="255" required>
@error('nomor_anggota')<div class="field-error">{{ $message }}</div>@enderror
<label for="nama">Nama lengkap</label>
<input id="nama" name="nama" value="{{ old('nama', $anggota->nama ?? '') }}" maxlength="255" required>
@error('nama')<div class="field-error">{{ $message }}</div>@enderror
<label for="alamat">Alamat</label>
<textarea id="alamat" name="alamat" maxlength="2000" required>{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
@error('alamat')<div class="field-error">{{ $message }}</div>@enderror
<label for="telepon">Nomor telepon</label>
<input id="telepon" name="telepon" type="tel" value="{{ old('telepon', $anggota->telepon ?? '') }}" maxlength="30" required>
@error('telepon')<div class="field-error">{{ $message }}</div>@enderror
