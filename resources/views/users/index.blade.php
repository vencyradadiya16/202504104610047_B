@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Users</h1>
    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border border-gray-300 p-3 text-left">Name</th>
                <th class="border border-gray-300 p-3 text-left">Email</th>
                <th class="border border-gray-300 p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="border border-gray-300 p-3">{{ $user->name }}</td>
                <td class="border border-gray-300 p-3">{{ $user->email }}</td>
                <td class="border border-gray-300 p-3">
                    <a href="{{ route('users.edit', $user) }}" class="text-green-500 hover:underline mr-2">Edit</a>
                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
