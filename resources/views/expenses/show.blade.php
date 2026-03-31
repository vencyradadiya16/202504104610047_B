@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Expense Details</h1>
    <div class="bg-white p-6 rounded shadow">
        <p><strong>Amount:</strong> ${{ number_format($expense->amount, 2) }}</p>
        <p><strong>Description:</strong> {{ $expense->description }}</p>
        <p><strong>Date:</strong> {{ $expense->date->format('Y-m-d') }}</p>
        <div class="mt-6">
            <a href="{{ route('expenses.edit', $expense) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mr-2">Edit</a>
            <a href="{{ route('expenses.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back</a>
        </div>
    </div>
</div>
@endsection
