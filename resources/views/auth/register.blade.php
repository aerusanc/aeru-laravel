@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="container-page max-w-md py-12 sm:py-20">
    <h1 class="mb-8 text-center text-3xl font-bold">Buat Akun</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" class="input" required autofocus autocomplete="name">
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autocomplete="email">
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="phone">Nomor WhatsApp</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="input" required autocomplete="tel">
            @error('phone') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password">Kata sandi (minimal 8 karakter)</label>
            <input id="password" type="password" name="password" class="input" required autocomplete="new-password">
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
        </div>
        <button class="btn w-full">DAFTAR</button>
    </form>
    <p class="mt-6 text-center text-neutral-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold underline">Masuk</a></p>
</div>
@endsection
