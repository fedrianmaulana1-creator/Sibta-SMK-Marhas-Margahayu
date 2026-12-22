<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>

        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">



        <title>{{ config('app.name', 'Laravel') }}</title>



        <!-- Fonts -->

        <link rel="preconnect" href="https://fonts.bunny.net">

        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />



        <!-- Scripts -->

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>

    <body class="font-sans antialiased">

        <div class="min-h-screen bg-gray-100">

            @include('layouts.navigation')



            <!-- Page Heading -->

            @isset($header)

                <header class="bg-white shadow">

                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

                        {{ $header }}

                    </div>

                </header>

            @endisset



            <!-- Page Content -->

            <main>

                {{ $slot }}

            </main>

        </div>


<!-- Script Auto-Logout 1x Back ke Login Form Role -->

<script>

    (function () {

        let userRole = "{{ Auth::user()->role ?? 'siswa' }}";

        let loginUrl = "{{ route('login') }}?role=" + userRole;

       

        if (userRole === 'admin') {

            loginUrl = "{{ route('admin.login') }}";

        }




        history.pushState(null, null, location.href);



        window.addEventListener('popstate', function () {

            triggerLogout(loginUrl);

        });



        window.addEventListener('pageshow', function (event) {

            if (event.persisted || (performance && performance.navigation.type === 2)) {

                triggerLogout(loginUrl);

            }

        });



        function triggerLogout(targetUrl) {

            let form = document.createElement('form');

            form.method = 'POST';

            form.action = "{{ route('logout') }}";



            let csrfInput = document.createElement('input');

            csrfInput.type = 'hidden';

            csrfInput.name = '_token';

            csrfInput.value = "{{ csrf_token() }}";



            let redirectInput = document.createElement('input');

            redirectInput.type = 'hidden';

            redirectInput.name = 'redirect_to';

            redirectInput.value = targetUrl;



            form.appendChild(csrfInput);

            form.appendChild(redirectInput);

            document.body.appendChild(form);

           

            form.submit();

        }

    })();

</script>

    </body>

</html>