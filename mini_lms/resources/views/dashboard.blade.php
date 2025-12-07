@extends('layout')

@section('title', 'Dashboard - Mini LMS')

@section('content')
<div class="text-center mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2"><i class="fas fa-tachometer-alt mr-3 text-primary"></i>Dashboard</h1>
    <p class="text-gray-600">Welcome to your Mini Learning Management System</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Total Teachers</h2>
                <p class="text-4xl font-bold text-primary mt-2">{{ $teachers }}</p>
            </div>
            <i class="fas fa-user-tie text-4xl text-blue-400"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Total Students</h2>
                <p class="text-4xl font-bold text-green-600 mt-2">{{ $students }}</p>
            </div>
            <i class="fas fa-user-graduate text-4xl text-green-400"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Total Courses</h2>
                <p class="text-4xl font-bold text-purple-600 mt-2">{{ $courses }}</p>
            </div>
            <i class="fas fa-book text-4xl text-purple-400"></i>
        </div>
    </div>
</div>
@endsection