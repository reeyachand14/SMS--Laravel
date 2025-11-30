@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Subject</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">

    <div class="p-5">
        <form action="{{ route('subjects.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block font-medium mb-1">Course</label>
                <select name="course_id" class="w-full border p-2 rounded" required>
                    <option value="">-- Select Course --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->course_code }}</option>
                    @endforeach
                </select>
            </div>


            <div>
                <label class="block font-medium mb-1">Subject Name</label>
                <input type="text" name="subject_name" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Subject Code</label>
                <input type="text" name="subject_code" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Credit Hours</label>
                <input type="number" name="credit_hours" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Teacher</label>
                <select name="teacher_id" class="w-full border p-2 rounded">
                    <option value="">-- Select Teacher --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->teacher_code }}</option>
                    @endforeach
                </select>
            </div>


        </div>

        <button type="submit" 
            class="mt-4 bg-[#0F3076] text-white py-2 px-4 rounded hover:bg-[#284381] transition">
            Save Subject
        </button>

    </form>
    </div>
@endsection
