@extends('layout')

@section('content')
    <p><a href="{{ route('siswas.create') }}">+ Tambah Siswa</a></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Rombel</th>
                <th>Tombol</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $index => $siswa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                    <td>{{ $siswa->rombel }}</td>
                    <td>
                        <a href="{{ route('siswas.edit', $siswa) }}">Edit</a>
                        <form method="POST" action="{{ route('siswas.destroy', $siswa) }}" style="display:inline" onsubmit="return confirm('Hapus data siswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:0;background:none;padding:0;color:#5d2bb3;text-decoration:underline;cursor:pointer;">Hapus</button>
                        </form>
                        <a href="{{ route('siswas.show', $siswa) }}">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data siswa.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
