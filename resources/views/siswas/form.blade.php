@csrf
<div class="form-row">
    <label for="nis">NIS</label>
    <input type="number" id="nis" name="nis" value="{{ old('nis', $siswa->nis ?? '') }}" required>
</div>
<div class="form-row">
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $siswa->nama ?? '') }}" required>
</div>
@if(request()->routeIs('siswas.create'))
    <div class="form-row">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
        </select>
    </div>
@elseif(request()->routeIs('siswas.edit'))
    <div class="form-row">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <input type="text" id="jenis_kelamin" value="{{ $siswa->jenis_kelamin }}" readonly>
    </div>
@endif
<div class="form-row">
    <label for="rombel">Rombel</label>
    <input type="text" id="rombel" name="rombel" value="{{ old('rombel', $siswa->rombel ?? '') }}" required>
</div>
<div class="form-row">
    <label for="rayon">Rayon</label>
    <input type="text" id="rayon" name="rayon" value="{{ old('rayon', $siswa->rayon ?? '') }}" required>
</div>
<div class="form-row">
    <label for="no_telp">No. Telp</label>
    <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $siswa->no_telp ?? '') }}" required>
</div>
<div class="form-row">
    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" required>{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
</div>
