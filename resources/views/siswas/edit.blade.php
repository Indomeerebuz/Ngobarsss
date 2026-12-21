@extends('layout')

@section('content')
    <h2>Edit Siswa</h2>
    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('siswas.update', $siswa) }}" class="form-box">
        @method('PUT')
        @include('siswas.form')
        <button type="submit">Simpan</button>
        <a href="{{ route('siswas.index') }}">Batal</a>
    </form>
@endsection
