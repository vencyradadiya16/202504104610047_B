@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Add New Expense</h1>
    <form method="POST" action="{{ route('expenses.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Amount</label>
            <input type="number" step="0.01" name="amount" required class="w-full p-2 border border-gray-300 rounded @error('amount') border-red-500 @enderror" value="{{ old('amount') }}">
            @error('amount')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Description</label>
            <input type="text" name="description" required class="w-full p-2 border border-gray-300 rounded @error('description') border-red-500 @enderror" value="{{ old('description') }}">
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2">Date</label>
            <input type="date" name="date" required class="w-full p-2 border border-gray-300 rounded @error('date') border-red-500 @enderror" value="{{ old('date') }}">
            @error('date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 w-full">Save</button>
        <a href="{{ route('expenses.index') }}" class="block text-center mt-2 text-gray-500 hover:underline">Cancel</a>
    </form>
</div>
@endsection
