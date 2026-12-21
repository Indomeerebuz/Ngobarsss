@extends('layout')

@section('content')
    <h2>Tambah Siswa</h2>
    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('siswas.store') }}" class="form-box">
        @include('siswas.form')
        <button type="submit">Simpan</button>
        <a href="{{ route('siswas.index') }}">Batal</a>
    </form>
@endsection
