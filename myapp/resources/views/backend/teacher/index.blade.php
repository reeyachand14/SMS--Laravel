@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Teacher</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <div class="flex justify-end mb-3">
            <a href="{{ route('teachers.create') }}" 
            class="inline-flex mb-3 items-center gap-1 p-2 bg-[#0F3076] text-white cursor-pointer hover:bg-[#284381] rounded-[7px]">
                <i class="fa-solid fa-plus"></i>
                <p>Add Teachers</p>
            </a>
        </div> 


        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Teacher ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">First Name</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Last Name</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Email</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Phone Number</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Qualification</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left">Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->teacher_code }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->first_name }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->last_name }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->email }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->phone }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->qualification }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ $teacher->address }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection