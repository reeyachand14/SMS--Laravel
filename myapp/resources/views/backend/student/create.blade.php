@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Student</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">

    <div class="p-5">
        <form action="{{ route('students.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block font-medium mb-1">Student ID</label>
                <input type="text" name="student_code" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">First Name</label>
                <input type="text" name="first_name" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Last Name</label>
                <input type="text" name="last_name" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Gender</label>
                <select name="gender" class="w-full border border-gray-300 p-2 rounded" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Phone Number</label>
                <input type="text" name="phone" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Address</label>
                <input type="text" name="address" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

        </div>

        <button type="submit" 
            class="mt-4 bg-[#0F3076] text-white py-2 px-4 rounded hover:bg-[#284381] transition">
            Save Student
        </button>

    </form>
    </div>
@endsection
