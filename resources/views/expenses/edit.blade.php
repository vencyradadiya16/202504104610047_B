@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Expense</h1>
    <form method="POST" action="{{ route('expenses.update', $expense) }}">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Amount</label>
            <input type="number" step="0.01" name="amount" required class="w-full p-2 border border-gray-300 rounded @error('amount') border-red-500 @enderror" value="{{ old('amount', $expense->amount) }}">
            @error('amount')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Description</label>
            <input type="text" name="description" required class="w-full p-2 border border-gray-300 rounded @error('description') border-red-500 @enderror" value="{{ old('description', $expense->description) }}">
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2">Date</label>
            <input type="date" name="date" required class="w-full p-2 border border-gray-300 rounded @error('date') border-red-500 @enderror" value="{{ old('date', $expense->date) }}">
            @error('date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 mr-2">Update</button>
        <a href="{{ route('expenses.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Cancel</a>
    </form>
</div>
@endsection
