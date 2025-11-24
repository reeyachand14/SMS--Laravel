@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Student</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Name</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Student ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Email</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Phone Number</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">DOB</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Address</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Course</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Enrollment Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->name }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->student_id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->email }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->phone }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->date_of_birth }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->address }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->course }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $student->enrollment_date }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection