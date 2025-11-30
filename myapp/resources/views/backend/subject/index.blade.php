@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Courses</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <div class="flex justify-end mb-3">
            <a href="{{ route('subjects.create') }}" 
            class="inline-flex mb-3 items-center gap-1 p-2 bg-[#0F3076] text-white cursor-pointer hover:bg-[#284381] rounded-[7px]">
                <i class="fa-solid fa-plus"></i>
                <p>Add Subject</p>
            </a>
        </div> 


        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Course ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Subject Name</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Subject Code</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Credit Hour</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Teacher ID</th>

                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $subject)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $subject->id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $subject->course->course_code }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $subject->subject_name }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $subject->subject_code }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $subject->credit_hours }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $subject->teacher->teacher_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection