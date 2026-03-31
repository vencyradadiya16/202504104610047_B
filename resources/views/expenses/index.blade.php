@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Expenses</h1>
    <a href="{{ route('expenses.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-6 inline-block">Add New Expense</a>
    @if($expenses->count() > 0)
    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border border-gray-300 p-3 text-left">Amount</th>
                <th class="border border-gray-300 p-3 text-left">Description</th>
                <th class="border border-gray-300 p-3 text-left">Date</th>
                <th class="border border-gray-300 p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td class="border border-gray-300 p-3">${{ number_format($expense->amount, 2) }}</td>
                <td class="border border-gray-300 p-3">{{ $expense->description }}</td>
                <td class="border border-gray-300 p-3">{{ $expense->date->format('Y-m-d') }}</td>
                <td class="border border-gray-300 p-3">
                    <a href="{{ route('expenses.show', $expense) }}" class="text-blue-500 hover:underline mr-2">View</a>
                    <a href="{{ route('expenses.edit', $expense) }}" class="text-green-500 hover:underline mr-2">Edit</a>
                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-gray-500">No expenses yet. <a href="{{ route('expenses.create') }}" class="text-blue-500 hover:underline">Add one</a>.</p>
    @endif
</div>
@endsection
