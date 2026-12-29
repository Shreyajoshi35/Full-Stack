<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#292343',
                        brand: '#7652c8',
                        lavender: '#f5f3ff'
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="style.css">
</head>

<body class="flex min-h-screen flex-col bg-lavender text-ink antialiased">

    @include('partials.header')

    <main class="mx-auto w-full max-w-7xl flex-1 px-5 py-8 sm:px-8 lg:py-12">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
