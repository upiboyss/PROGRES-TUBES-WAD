@if ($errors->any())
    <div class="alert alert-err">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<div class="form-group">
    <label>Nama Instruktur</label>
    <input type="text" name="nama_instruktur" value="{{ old('nama_instruktur', $instruktur->nama_instruktur ?? '') }}" required>
</div>
<div class="form-group">
    <label>Nomor Lisensi</label>
    <input type="text" name="nomor_lisensi" value="{{ old('nomor_lisensi', $instruktur->nomor_lisensi ?? '') }}" required>
</div>
<div class="form-group">
    <label>Keahlian Cabang Olahraga</label>
    <input type="text" name="cabang_olahraga" placeholder="Contoh: Badminton"
           value="{{ old('cabang_olahraga', $instruktur->cabang_olahraga ?? '') }}" required>
</div>
<div class="form-group">
    <label>Mitra Venue</label>
    <input type="text" name="mitra_venue" value="{{ old('mitra_venue', $instruktur->mitra_venue ?? '') }}" required>
</div>
<div class="form-group">
    <label>No. HP</label>
    <input type="text" name="no_hp" value="{{ old('no_hp', $instruktur->no_hp ?? '') }}">
</div>
<div class="form-group">
    <label>Status</label>
    @php $statusSekarang = old('status', $instruktur->status ?? 'Aktif'); @endphp
    <select name="status">
        <option value="Aktif" @selected($statusSekarang === 'Aktif')>Aktif</option>
        <option value="Nonaktif" @selected($statusSekarang === 'Nonaktif')>Nonaktif</option>
    </select>
</div>
