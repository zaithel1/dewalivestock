@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Payment Details</h1>
   
    <div class="bg-white shadow rounded-lg p-6 space-y-6">

        {{-- Buyer, Seller & Animal Info --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Buyer --}}
            <div class="space-y-2">
                <h2 class="text-lg font-semibold">Buyer Details</h2>
                <p><strong>Name:</strong> {{ $payment->user?->name ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $payment->phone ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $payment->user?->email ?? 'N/A' }}</p>
            </div>

            {{-- Seller --}}
            <div class="space-y-2">
                <h2 class="text-lg font-semibold">Seller Details</h2>
                <p><strong>Name:</strong> {{ $payment->livestock?->user?->name ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $payment->livestock?->user?->phone ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $payment->livestock?->user?->email ?? 'N/A' }}</p>
            </div>

            {{-- Animal --}}
            <div class="space-y-2">
                <h2 class="text-lg font-semibold">Animal Details</h2>
                <p><strong>Name:</strong> {{ $payment->livestock?->name ?? 'N/A' }}</p>
                <p><strong>Category:</strong> {{ $payment->livestock?->category?->name ?? 'N/A' }}</p>
                <p><strong>Breed:</strong> {{ $payment->livestock?->breed?->name ?? 'N/A' }}</p>
                <p><strong>Price:</strong> KES {{ number_format($payment->livestock?->price ?? 0, 2) }}</p>
            </div>

        </div>

        {{-- Payment Info --}}
        <div class="space-y-2">
            <h2 class="text-lg font-semibold">Payment Info</h2>

            <p><strong>Amount Paid:</strong> KES {{ number_format($payment->amount, 2) }}</p>
            <p><strong>Status:</strong>
                @if($payment->status === 'success')
                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Success</span>
                @elseif($payment->status === 'pending')
                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                @else
                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Failed</span>
                @endif
            </p>
            <p><strong>Date:</strong> {{ $payment->created_at->format('d M, Y H:i') }}</p>
            <p><strong>Transaction ID:</strong> {{ $payment->transaction_id ?? 'N/A' }}</p>
        </div>

        {{-- Callback Response --}}
        <div class="space-y-2">
            <h2 class="text-lg font-semibold">Callback Response</h2>
            <pre class="bg-gray-100 p-4 rounded text-xs overflow-x-auto">
            {{ $payment->callback_response ? json_encode(json_decode($payment->callback_response), JSON_PRETTY_PRINT) : 'N/A' }}
            </pre>
        </div>

        <div>
            <a href="{{ route('admin.payments.index') }}" class="text-blue-500 hover:underline">← Back to Payments</a>
        </div>

    </div>
</div>
@endsection