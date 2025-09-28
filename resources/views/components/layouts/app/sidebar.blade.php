<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

    <head>
        @include('partials.head')
    </head>

    <body class="bg-gray-100">
        <div class="flex min-h-screen flex-col lg:flex-row">
            @include('components.side-bar')

            <!-- Main Content -->
            <main class="flex-1 p-6 lg:ml-64">
                <!-- Toggle Button for Mobile -->
                @include('components.nav-bar')

                @yield('contents')
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar')
                sidebar.classList.toggle('-translate-x-full')
            }
        </script>
        @yield('scripts')
    </body>

</html>
