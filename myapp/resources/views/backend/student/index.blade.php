@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Student</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">

    <div class="p-5 bg-white border border-[#dcdcdc] rounded-lg m-8">
        <!-- Search Bar, Filter & Add Button -->
        <div class="flex justify-between items-center mb-5">

            <div class="flex items-center gap-2">
                <!-- Search -->
                <input type="text" 
                    placeholder="Search students..." 
                    class="px-4 py-2 border rounded-lg w-72 focus:outline-none focus:ring-2 focus:ring-[#0F3076]">

                <!-- Filter -->
                <button class="px-4 py-2 border rounded-lg bg-gray-100 hover:bg-gray-200">
                    Filter
                    <i class="fa-solid fa-chevron-down ml-1"></i>
                </button>
            </div>

            <!-- Add Student Button -->
            <a href="{{ route('students.create') }}"
            class="inline-flex items-center gap-1 px-4 py-2 bg-[#0F3076] text-white rounded-lg hover:bg-[#284381]">
                <i class="fa-solid fa-plus"></i>
                Add Student
            </a>
        </div>


        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">ID</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">Student ID</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">Name</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">Gender</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">DOB</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">Email</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">Phone Number</th>
                    <th class="py-3 px-4 border-b text-left text-sm font-semibold">Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $student->id }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->student_code }}</td>
                    <td class="py-3 px-4 border-b">{{ $student->first_name }} {{ $student->last_name }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->gender }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->date_of_birth }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->email }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->phone }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->address }}</td>

                    <td class="py-3 px-4 border-b">
                        <a href=""
                        class="px-3 py-1 text-white bg-[#0F3076] rounded hover:bg-[#284381] text-sm m-1">
                            Edit
                        </a>
                        <a href=""
                        class="px-3 py-1 text-white bg-red-500 rounded hover:bg-red-600 text-sm">
                            Delete
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection