@extends('layouts.app')

@section('content')

<h2 class="text-3xl font-bold mb-6">Add New Course</h2>

<div class="bg-white p-6 shadow rounded-lg">

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="font-semibold">Course Title</label>
            <input type="text" name="title" class="w-full p-2 border rounded mt-1" required>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Description</label>
            <textarea name="description" class="w-full p-2 border rounded mt-1" rows="4"></textarea>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Duration (hours)</label>
            <input type="number" name="duration" class="w-full p-2 border rounded mt-1" required>
        </div>

        <button class="bg-purple-600 text-white px-5 py-2 rounded hover:bg-purple-700 shadow">
            Save Course
        </button>
    </form>

</div>

@endsection
