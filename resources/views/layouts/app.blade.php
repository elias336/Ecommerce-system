<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* ===== Smart admin panel enhancements ===== */
        body {
            font-family: 'Inter', sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb; /* Tailwind gray-200 */
        }

        th {
            background-color: #f9fafb; /* Tailwind gray-50 */
            font-weight: 600;
        }

        tr:hover {
            background-color: #f3f4f6; /* Tailwind gray-100 */
        }

        a.button, button.button {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        a.button-blue, button.button-blue {
            background-color: #3b82f6; /* Tailwind blue-500 */
            color: white;
        }

        a.button-blue:hover, button.button-blue:hover {
            background-color: #2563eb; /* Tailwind blue-600 */
        }

        a.button-red, button.button-red {
            background-color: #ef4444; /* Tailwind red-500 */
            color: white;
        }

        a.button-red:hover, button.button-red:hover {
            background-color: #dc2626; /* Tailwind red-600 */
        }

        .card {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        .pagination li a {
            padding: 0.5rem 0.75rem;
            margin: 0 0.125rem;
            border-radius: 0.25rem;
            border: 1px solid #e5e7eb;
        }

        .pagination li a:hover {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        /* ===== Navigation links styling ===== */
        header nav a {
            transition: color 0.2s, background 0.2s;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
        }

        header nav a:hover {
            background-color: #2563eb;
            color: white;
        }

        /* ===== Status badges ===== */
        .badge { padding: 0.25rem 0.5rem; border-radius: 0.375rem; font-weight: 600; font-size: 0.75rem; }
        .badge-pending { background-color: #fef3c7; color: #78350f; }
        .badge-processing { background-color: #dbeafe; color: #1e3a8a; }
        .badge-shipped { background-color: #e0e7ff; color: #3730a3; }
        .badge-delivered { background-color: #dcfce7; color: #166534; }
        .badge-cancelled { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-600 text-white shadow">
        <div class="container mx-auto flex justify-between items-center p-4">
            <h1 class="text-2xl font-bold">Admin Panel</h1>
            <nav class="space-x-4 flex items-center">
                {{-- MAIN NAVIGATION LINKS --}}
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.users.index') }}">Users</a>
                <a href="{{ route('admin.products.index') }}">Products</a>
                <a href="{{ route('admin.categories.index') }}">Categories</a>
                <a href="{{ route('admin.tags.index') }}">Tags</a>
                <a href="{{ route('admin.product-tags.index') }}">Assignments</a>
                <a href="{{ route('admin.shipments.index') }}">Shipments</a>
                <a href="{{ route('admin.payments.index') }}">Payments</a>

                {{-- LOGOUT FORM --}}
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="container mx-auto mt-8">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded mb-6 shadow">
                {{ session('warning') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded mb-6 shadow">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded mb-6 shadow">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="bg-gray-200 text-gray-700 text-center p-4 mt-12">
        &copy; {{ date('Y') }} Admin Panel
    </footer>

</body>
</html>
