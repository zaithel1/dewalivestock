@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Payments</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="min-w-full bg-white border rounded">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Buyer</th>
                <th class="p-3 text-left">Phone</th>
                <th class="p-3 text-left">Amount</th>
                <th class="p-3 text-left">Animal</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $payment->id }}</td>
                <td class="p-3">{{ $payment->user->name ?? 'N/A' }}</td>
                <td class="p-3">{{ $payment->phone }}</td>
                <td class="p-3">{{ number_format($payment->amount) }} KES</td>
                <td class="p-3">{{ $payment->livestock->name ?? 'N/A' }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded {{ $payment->status === 'success' ? 'bg-green-200 text-green-800' : ($payment->status === 'failed' ? 'bg-red-200 text-red-800' : 'bg-yellow-200 text-yellow-800') }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td class="p-3">{{ $payment->created_at->format('d M Y H:i') }}</td>
                <td class="p-3 flex space-x-2">
                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="bg-blue-500 text-white px-2 py-1 rounded">View</a>
                    <a href="{{ route('admin.payments.edit', $payment->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                    <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="p-3 text-center">No payments found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
