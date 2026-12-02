@extends('layouts.app')

@section('title', 'Modul Instruktur & Coach')
@section('heading', 'Modul Instruktur & Coach')

@section('content')
    <div class="toolbar">
        <form method="get" action="{{ route('instruktur.index') }}">
            <input type="text" name="q" placeholder="Cari nama / lisensi / cabang..." value="{{ $cari }}">
            <button class="btn" type="submit">Cari</button>
        </form>
        <a class="btn" href="{{ route('instruktur.create') }}">+ Tambah Instruktur</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Instruktur</th>
                <th>No. Lisensi</th>
                <th>Cabang Olahraga</th>
                <th>Mitra Venue</th>
                <th>No. HP</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($daftar as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_instruktur }}</td>
                <td>{{ $row->nomor_lisensi }}</td>
                <td>{{ $row->cabang_olahraga }}</td>
                <td>{{ $row->mitra_venue }}</td>
                <td>{{ $row->no_hp }}</td>
                <td><span class="badge {{ strtolower($row->status) }}">{{ $row->status }}</span></td>
                <td style="white-space:nowrap">
                    <a class="btn btn-edit" href="{{ route('instruktur.edit', $row) }}">Edit</a>
                    <form action="{{ route('instruktur.destroy', $row) }}" method="post" style="display:inline"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-hapus" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
