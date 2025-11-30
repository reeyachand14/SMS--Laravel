@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Enrollments</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <div class="flex justify-end mb-3">
            <a href="{{ route('enrollments.create') }}" 
            class="inline-flex mb-3 items-center gap-1 p-2 bg-[#0F3076] text-white cursor-pointer hover:bg-[#284381] rounded-[7px]">
                <i class="fa-solid fa-plus"></i>
                <p>Add New Students</p>
            </a>
        </div> 


        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Student ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Course Code</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Enrollment Year</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $enrollment->id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $enrollment->student_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $enrollment->course_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $enrollment->enrollment_year }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $enrollment->status }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection