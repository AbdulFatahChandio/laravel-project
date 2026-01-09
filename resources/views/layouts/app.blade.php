<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>LaraGigs | Find Laravel Jobs & Projects</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" />

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        laravel: "#ef3b2d",
                    },
                },
            },
        };
    </script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- HEADER -->
    <header class="bg-white shadow-md mb-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">

            <!-- Logo -->
            <a href="/">
                <img class="w-24" src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>

            <!-- Nav -->
            <ul class="flex space-x-6 text-lg items-center">

                @guest
                    <li>
                        <a href="{{ route('register') }}" class="hover:text-laravel">
                            <i class="fa-solid fa-user-plus"></i> Register
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="hover:text-laravel">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Login
                        </a>
                    </li>
                @else
                    <!-- User Dropdown -->
                    <li x-data="{ open: false }" class="relative">
                        <span @click="open = !open" class="cursor-pointer font-semibold flex items-center">
                            {{ Auth::user()->name }}
                            <i class="fa-solid fa-chevron-down ml-1 text-sm"></i>
                        </span>

                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-40 bg-white border rounded shadow-lg z-50">
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="block px-4 py-2 hover:bg-gray-100">
                                Logout
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest

            </ul>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow flex justify-center items-center px-6">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer
        class="w-full flex items-center justify-center font-bold bg-laravel text-white h-24 opacity-90 relative">

        <p>Copyright &copy; {{ date('Y') }}, All Rights Reserved</p>

        @auth
            <a href="/listings/create"
               class="absolute top-1/3 right-10 bg-black text-white py-2 px-5 rounded">
                Post Job
            </a>
        @endauth
    </footer>

</body>
</html>
