<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AttendanceTrack')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-100 font-sans">

    <div class="min-h-screen flex flex-col">

        <!-- Header -->
        @include('partials.header')

        <!-- Main Layout -->
        <div class="relative flex flex-1 min-h-0">

            <!-- خلفية القائمة على الهاتف -->
            <div id="sidebar-overlay"
                class="fixed inset-0 z-40 hidden bg-black/50 md:hidden">
            </div>

            <!-- Sidebar -->
            @include('partials.sidebar')

            <!-- Page Content -->
            <main class="flex-1 min-w-0 p-4 sm:p-5 md:p-8 overflow-x-auto">

                @yield('content')

            </main>

        </div>

        <!-- Footer -->
        @include('partials.footer')

    </div>

    @stack('scripts')

</body>
</html>
