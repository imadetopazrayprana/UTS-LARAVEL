@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[var(--color-dark)] text-[var(--color-light)]">
    <div class="bg-[#1a1a1a] p-8 rounded-2xl shadow-lg w-full max-w-md">
        <h2 class="text-center text-2xl font-semibold mb-6">Login Sistem</h2>

        @if(session('error'))
            <div class="bg-red-500 text-white text-sm p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="block text-sm mb-1">Email</label>
                <input id="email" type="email" name="email" required autofocus
                    class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>

            {{-- Password --}}
            <div class="mb-6">
                <label for="password" class="block text-sm mb-1">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>

            {{-- Tombol Daftar dan Masuk --}}
<div class="flex space-x-3 mt-6">
    <a href="{{ route('register') }}"
       class="w-1/2 text-center bg-gray-700 hover:bg-gray-800 text-white font-medium py-2 rounded-lg transition duration-200 shadow-sm">
        Daftar
    </a>
    <button type="submit"
        class="w-1/2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition duration-200 shadow-sm">
        Masuk
    </button>
</div>

        </form>
    </div>
</div>
@endsection
