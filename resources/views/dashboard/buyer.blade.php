@extends('layouts.app')

@section('title', 'Buyer Dashboard')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Buyer Dashboard
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Welcome, Buyer!</h3>
                    <p>You can browse and purchase livestock here.</p>
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-blue-800">Browse Livestock</h4>
                            <p class="text-sm text-blue-600 mt-2">View available animals for purchase</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-green-800">My Purchases</h4>
                            <p class="text-sm text-green-600 mt-2">Track your orders and deliveries</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-purple-800">Payment History</h4>
                            <p class="text-sm text-purple-600 mt-2">View your transaction history</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection