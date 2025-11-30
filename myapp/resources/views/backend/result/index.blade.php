@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Resultes</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <div class="flex justify-end mb-3">
            <a href="{{ route('results.create') }}" 
            class="inline-flex mb-3 items-center gap-1 p-2 bg-[#0F3076] text-white cursor-pointer hover:bg-[#284381] rounded-[7px]">
                <i class="fa-solid fa-plus"></i>
                <p>Add Result</p>
            </a>
        </div> 


        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Sutdent ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Exam ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Subject ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Marks Obtained</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Full Marks</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Pass Marks</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Calculated Grade</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Remark</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $result)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->student_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->exam_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->subject_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->marks_obtained}}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->full_marks }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->pass_marks }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->grades }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $result->remarks }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection