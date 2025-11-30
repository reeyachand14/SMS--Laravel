<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/2be167a4b7.js" crossorigin="anonymous"></script>
</head>

<body class="min-h-screen">
    <div class="flex min-h-screen">
        @php
        $isAcademicActive =
        request()->routeIs('courses.*') ||
        request()->routeIs('subjects.*');

        $isExamActive =
        request()->routeIs('exams.*') ||
        request()->routeIs('results.*');
        @endphp
        <aside id="sidebar" class="w-[280px] bg-[#0F3076] text-white flex flex-col space-y-6">
            <div class="flex items-center pr-6 pl-6 pt-3 space-x-1 m-0">
                <img src="{{asset('images/New Project.png')}}" alt="Logo" class="w-20 h-20 m-0 gap-x-2" />
                <h1 class="font-semibold text-[55px] text-[#C52633] m-0">ACHS</h1>
            </div>
            <hr class="border-[#706D6D] m-0">
            <nav class="flex flex-col space-y-1">
                <a href="{{ route('dashboard') }}" class="p-3 ml-2 mr-2 {{ request()->routeIs('dashboard') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl">
                    <i class="fa-solid fa-house text-white mr-2"></i>Dashboard
                </a>
                <a href="{{ route('students.index') }}" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 {{ request()->routeIs('students.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl">
                    <i class="fa-solid fa-user-graduate text-white mr-2"></i>Students
                </a>
                <a href="{{ route('teachers.index') }}" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 {{ request()->routeIs('teachers.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl">
                    <i class="fa-solid fa-chalkboard-user text-white mr-2"></i>Teachers
                </a>
                <div class=" ml-2 mr-2 rounded-xl">
                    <button class="dropdown-btn w-full hover:bg-[#284381] p-3 rounded-xl flex items-center">
                        <i class="fa-solid fa-building-columns mr-2"></i>
                        Academic
                        <i class="fa-solid fa-angle-right ml-2"></i>
                    </button>
                    <div class="dropdown-container {{ $isAcademicActive ? '' : 'hidden' }} flex flex-col">
                        <a href="{{ route('courses.index') }}" class="pt-3 pb-3 pl-3 pr-3 m-2 {{ request()->routeIs('courses.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl"><i class="fa-solid fa-book text-white mr-2"></i>Courses</a>
                        <a href="{{ route('subjects.index') }}" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 {{ request()->routeIs('subjects.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl"><i class="fa-solid fa-book text-white mr-2"></i>Subjects</a>
                    </div>
                </div>
                <a href="{{ route('enrollments.index') }}" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 {{ request()->routeIs('enrollments.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl">
                    <i class="fa-solid fa-user-plus text-white mr-2"></i>Enrollments
                </a>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-calendar-check text-white mr-2"></i>Attendance
                </a>
                <div class="ml-2 mr-2">
                    <button class="dropdown-btn w-full hover:bg-[#284381] p-3 rounded-xl flex items-center">
                        <i class="fa-solid fa-chart-line text-white mr-2"></i>
                        Exams & Results
                        <i class="fa-solid fa-angle-right ml-2"></i>
                    </button>
                    <div class="dropdown-container {{ $isExamActive ? '' : 'hidden' }} flex flex-col">
                        <a href="{{ route('exams.index') }}" class="pt-3 pb-3 pl-3 pr-3 m-2 {{ request()->routeIs('exams.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl"><i class="fa-solid fa-book text-white mr-2"></i>Exams</a>
                        <a href="{{ route('results.index') }}" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 {{ request()->routeIs('results.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }} rounded-xl"><i class="fa-solid fa-book text-white mr-2"></i>Results</a>
                    </div>
                </div>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-file-lines text-white mr-2"></i>Reports
                </a>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-gear text-white mr-2"></i>Settings
                </a>
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <div class="flex justify-center mt-8">
                    <button
                        type="submit"
                        class="w-40 bg-[#A22424] text-white py-2 rounded-md hover:bg-[#7A1A1A] transition">
                        <i class="fa-solid fa-right-from-bracket mr-2 cursor-pointer"></i>Logout
                    </button>
                </div>
            </form>
        </aside>

        <main class="flex-1 bg-[#fcfcff] rounded-r-xl w-full">
            <!-- Main content -->
            @yield('content')
        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSlider');

            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
            });
        });

        const dropdown = document.querySelectorAll(".dropdown-btn");
        dropdown.forEach(btn => {
            btn.addEventListener("click", () => {
                const container = btn.nextElementSibling;
                container.classList.toggle("hidden");
            });
        });
    </script>

</body>

</html>