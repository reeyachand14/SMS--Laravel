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
    <div class="flex min-h-screen p-1">
        <aside id="sidebar" class="w-[300px] bg-[#0F3076] text-white flex rounded-l-xl flex-col space-y-6">
            <div class="flex items-center pr-6 pl-6 pt-3 space-x-1 m-0">
                <img src="images/New Project.png" alt="Logo" class="w-20 h-20 m-0 gap-x-2" />
                <h1 class="font-semibold text-[55px] text-[#C52633] m-0">ACHS</h1>
            </div>
            <hr class="border-[#706D6D] m-0">
            <nav class="flex flex-col space-y-4">
                <a href="/dashboard" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-house text-white mr-2"></i>Dashboard
                </a>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-user-graduate text-white mr-2"></i>Students
                </a>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-book text-white mr-2"></i>Courses</a>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-calendar-check text-white mr-2"></i>Attendance
                </a>
                <a href="#" class="pt-3 pb-3 pl-3 pr-3 ml-2 mr-2 hover:bg-[#284381] rounded-xl">
                    <i class="fa-solid fa-chart-line text-white mr-2"></i>Exams & Results
                </a>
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
        <main class="flex-1 bg-[#F5F6FA] rounded-r-xl w-full">
            <div class="flex flex-row items-center gap-2 p-5">
                <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
                    <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
                </div>
                <h1 class="text-2xl font-semibold">Dashboard</h1>
            </div>
            <hr class="border-[#aca8a8] m-0 w-full">
            <!-- Main content -->
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSlider');

            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('hidden'); // Tailwind's hidden class
            });
        });
    </script>

</body>

</html>