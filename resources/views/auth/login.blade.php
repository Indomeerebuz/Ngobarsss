@extends('layout')

@section('content')
    <h2>Login</h2>
    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('login.post') }}" class="form-box">
        @csrf
        <div class="form-row"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
        <button type="submit">Login</button>
    </form>
@endsection
