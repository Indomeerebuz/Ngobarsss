@extends('layout')

@section('content')
    <h2>Register</h2>
    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('register.post') }}" class="form-box">
        @csrf
        <div class="form-row"><label>Nama</label><input type="text" name="name" value="{{ old('name') }}" required></div>
        <div class="form-row"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-row"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" required></div>
        <button type="submit">Register</button>
    </form>
@endsection
