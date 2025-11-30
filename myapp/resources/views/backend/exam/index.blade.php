@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Exams</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <div class="flex justify-end mb-3">
            <a href="{{ route('exams.create') }}" 
            class="inline-flex mb-3 items-center gap-1 p-2 bg-[#0F3076] text-white cursor-pointer hover:bg-[#284381] rounded-[7px]">
                <i class="fa-solid fa-plus"></i>
                <p>Add Exam Schedule</p>
            </a>
        </div> 


        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Exam Name</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Course Code</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Exam Year</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Exam Term</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Start Date</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">End Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exams as $exam)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->exam_name }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->course_code }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->exam_year }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->exam_term }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->start_date }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $exam->end_date }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection