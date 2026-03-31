@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Login</h1>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Email</label>
            <input type="email" name="email" required class="w-full p-2 border border-gray-300 rounded @error('email') border-red-500 @enderror" value="{{ old('email') }}">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2">Password</label>
            <input type="password" name="password" required class="w-full p-2 border border-gray-300 rounded @error('password') border-red-500 @enderror">
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 w-full">Login</button>
        <a href="{{ route('register') }}" class="block text-center mt-2 text-gray-500 hover:underline">No account? Register</a>
    </form>
</div>
@endsection
