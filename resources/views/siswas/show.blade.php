@extends('layout')

@section('content')
    <h2>Detail Siswa</h2>
    <table>
        <tr><th>NIS</th><td>{{ $siswa->nis }}</td></tr>
        <tr><th>Nama</th><td>{{ $siswa->nama }}</td></tr>
        <tr><th>Jenis Kelamin</th><td>{{ $siswa->jenis_kelamin }}</td></tr>
        <tr><th>Rombel</th><td>{{ $siswa->rombel }}</td></tr>
        <tr><th>Rayon</th><td>{{ $siswa->rayon }}</td></tr>
        <tr><th>No. Telp</th><td>{{ $siswa->no_telp }}</td></tr>
        <tr><th>Alamat</th><td>{{ $siswa->alamat }}</td></tr>
    </table>
    <p><a href="{{ route('siswas.index') }}">Kembali</a></p>
@endsection
