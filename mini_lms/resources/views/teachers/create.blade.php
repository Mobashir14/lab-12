@extends('layout')

@section('title', 'Add Teacher - Mini LMS')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-6 text-center"><i class="fas fa-user-plus mr-2 text-primary"></i>Add New Teacher</h1>
    
    <form action="{{ route('teachers.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
            @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div class="mb-6">
            <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
            <input type="text" name="department" id="department" value="{{ old('department') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
            @error('department') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div class="flex justify-between">
            <a href="{{ route('teachers.index') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">Add Teacher</button>
        </div>
    </form>
</div>
@endsection