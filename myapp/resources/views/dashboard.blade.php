<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <nav class="flex flex-row gap-10">
        <h1 class="text-3xl font-bold">Dashboard</h1>
        <div class="">
            <ul class="flex flex-row gap-5">
                <li>Home</li>
                <li>About</li>
                <li>Courses</li>
                <li>Contact</li>
            </ul>
        </div>
    </nav>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button 
            type="submit" 
            class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition"
        >
            Logout
        </button>
    </form>

</body>
</html>