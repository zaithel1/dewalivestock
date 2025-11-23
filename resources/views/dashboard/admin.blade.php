@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- Welcome Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-2">Welcome, Administrator!</h3>
            <p>Manage the entire livestock market system efficiently.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-blue-50 p-6 rounded-lg shadow hover:shadow-md transition">
                <h4 class="font-semibold text-blue-800 text-lg">Users</h4>
                <p class="text-3xl font-bold text-blue-900 mt-2">{{ $userCount }}</p>
                <p class="text-sm text-blue-600 mt-1">Total registered users</p>
            </div>
            <div class="bg-green-50 p-6 rounded-lg shadow hover:shadow-md transition">
                <h4 class="font-semibold text-green-800 text-lg">Listings</h4>
                <p class="text-3xl font-bold text-green-900 mt-2">{{ $livestockCount }}</p>
                <p class="text-sm text-green-600 mt-1">Active livestock listings</p>
            </div>
            <div class="bg-purple-50 p-6 rounded-lg shadow hover:shadow-md transition">
                <h4 class="font-semibold text-purple-800 text-lg">Categories</h4>
                <p class="text-3xl font-bold text-purple-900 mt-2">{{ $categoryCount }}</p>
                <p class="text-sm text-purple-600 mt-1">Total livestock categories</p>
            </div>
            <div class="bg-yellow-50 p-6 rounded-lg shadow hover:shadow-md transition">
                <h4 class="font-semibold text-yellow-800 text-lg">Breeds</h4>
                <p class="text-3xl font-bold text-yellow-900 mt-2">{{ $breedCount }}</p>
                <p class="text-sm text-yellow-600 mt-1">Registered livestock breeds</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Bar Chart: Livestock by Category -->
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h4 class="font-semibold text-gray-800 mb-4">Livestock by Category</h4>
                <canvas id="livestockCategoryChart" height="250"></canvas>
            </div>

            <!-- Line Chart: User Registrations -->
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h4 class="font-semibold text-gray-800 mb-4">User Registrations (Monthly)</h4>
                <canvas id="userRegistrationChart" height="250"></canvas>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart: Livestock by Category
    const livestockCategoryData = {
        labels: @json($categoriesLabels),
        datasets: [{
            label: 'Number of Livestock',
            data: @json($categoriesData),
            backgroundColor: 'rgba(59, 130, 246, 0.7)', // blue
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    };

    const livestockCategoryChart = new Chart(
        document.getElementById('livestockCategoryChart'),
        {
            type: 'bar',
            data: livestockCategoryData,
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        }
    );

   // Line Chart: User Registrations
    const userRegistrationData = {
        labels: @json($months),
        datasets: [{
            label: 'New Users',
            data: @json($userCounts),
            fill: true,
            backgroundColor: 'rgba(16, 185, 129, 0.2)',
            borderColor: 'rgba(16, 185, 129, 1)',
            tension: 0.3
        }]
    };

    const userRegistrationChart = new Chart(
        document.getElementById('userRegistrationChart'),
        {
            type: 'line',
            data: userRegistrationData,
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        }
    );

</script>
@endpush
