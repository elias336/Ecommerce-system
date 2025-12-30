<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Your existing styles */
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Only show header if not on login page --}}
    @if(!request()->is('admin/login*') && !request()->is('admin/register*'))
    <header class="bg-blue-600 text-white shadow">
        <!-- Your header content -->
    </header>
    @endif

    <main class="@if(request()->is('admin/login*') || request()->is('admin/register*')) min-h-screen flex items-center justify-center @else container mx-auto mt-8 @endif">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Your session messages -->

        @yield('content')

    </main>

    {{-- Only show footer if not on login page --}}
    @if(!request()->is('admin/login*') && !request()->is('admin/register*'))
    <footer class="bg-gray-200 text-gray-700 text-center p-4 mt-12">
        &copy; {{ date('Y') }} Admin Panel
    </footer>
    @endif

</body>
</html>
