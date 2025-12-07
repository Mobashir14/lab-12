@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-6">
    <h2 class="text-3xl font-bold">All Courses</h2>
    <a href="{{ route('courses.create') }}" 
       class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 shadow">
        + Add Course
    </a>
</div>

<div class="bg-white p-6 shadow rounded-lg">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b text-gray-600">
                <th class="py-2">Title</th>
                <th>Description</th>
                <th>Duration (hrs)</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($courses as $course)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2">{{ $course->title }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->duration }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
