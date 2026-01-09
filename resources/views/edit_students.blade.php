@extends('layouts.app') <!-- or your main layout -->

@section('content')
<div class="container mx-auto mt-10 max-w-lg">
    <h2 class="text-2xl font-bold mb-5">Edit Student</h2>

    <!-- Success / Error messages -->
    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-200 text-red-800 p-3 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Edit form -->
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Name</label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}" 
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Roll Number</label>
            <input type="text" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" 
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" 
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Class</label>
            <input type="text" name="class" value="{{ old('class', $student->class) }}" 
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Update
            </button>
            <a href="{{ route('students.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
