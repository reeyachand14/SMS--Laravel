@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Exams</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">

    <div class="p-5">
        <form action="{{ route('exams.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-4">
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
                <label class="block font-medium mb-1">Exam Name</label>
                <select name="exam_name" class="w-full border border-gray-300 p-2 rounded" required>
                    <option value="Unit Test">Unit Test</option>
                    <option value="Mid Term">Mid Term</option>
                    <option value="Final Term">Final Term</option>
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">Exam Year</label>
                <input type="number" name="exam_year" min="1900" max="2099" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Exam Term</label>
                <select name="exam_term" class="w-full border border-gray-300 p-2 rounded" required>
                    <option value="1st term">1st term</option>
                    <option value="2nd term">2nd term</option>
                    <option value="3rd term">3rd term</option>
                    <option value="4th term">4th term</option>
                    <option value="5th term">5th term</option>
                    <option value="6th term">6th term</option>
                    <option value="7th term">7th term</option>
                    <option value="8th term">8th term</option>
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">Start Date</label>
                <input type="date" name="start_date" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">End Date</label>
                <input type="date" name="end_date" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

        </div>

        <button type="submit" 
            class="mt-4 bg-[#0F3076] text-white py-2 px-4 rounded hover:bg-[#284381] transition">
            Save Exam Schedule
        </button>

    </form>
    </div>
@endsection
