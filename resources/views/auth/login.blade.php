@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="container-page max-w-md py-12 sm:py-20">
    <h1 class="mb-8 text-center text-3xl font-bold">Masuk</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autofocus autocomplete="email">
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password">Kata sandi</label>
            <input id="password" type="password" name="password" class="input" required autocomplete="current-password">
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="h-4 w-4 accent-black"> Ingat saya</label>
        <button class="btn w-full">MASUK</button>
    </form>
    <p class="mt-6 text-center text-neutral-600">Belum punya akun? <a href="{{ route('register') }}" class="font-bold underline">Daftar</a></p>
</div>
@endsection
