<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>AGVT Finances - Authentification</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <link rel="stylesheet" href="./style.css" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="h-screen bg-gray-100 p-6"
        style="
      background: url('{{ asset('images/fin.jpeg') }}');
      background-repeat: no-repeat;
      background-size: auto;
    ">
        <div class="h-full w-full">
            <div class="py-16">
                <div class="mx-auto flex max-w-sm overflow-hidden rounded-lg bg-white shadow-lg lg:max-w-4xl">
                    <div class="hidden bg-cover lg:block lg:w-1/2" style="background-image: url('../images/login.jpg')">
                    </div>
                    <div class="w-full p-8 lg:w-1/2">
                        <h1 class="mb-6 text-center text-2xl font-bold text-blue-600">
                            AGVT Finances
                        </h1>

                        @yield('auth-form')
                    </div>
                </div>
            </div>
        </div>
    </body>

</html>
