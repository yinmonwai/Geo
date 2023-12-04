<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Geolocation</title>
        <meta name="google-site-verification" content="RTCd7fixfpzcJBIGqRA3C43IRtdwf7VkOfr4vB4blJQ" />
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-92GD249HYC"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-92GD249HYC');
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- Styles -->
        <style>
            h1 {
                color: hsl(0, 0%, 73%);
                font-family: Arial;
                cursor: pointer;
            }

            h1 span {
                transition: 0.5s ease-out;
            }
            h1:hover span:nth-child(1) {

            }
            h1:hover span:nth-child(2) {

            }
            h1:hover span {
                color: #fff;
                text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 40px #fff;
            }
            .bodypart {
                background-image: url('{{ asset('gif/body.gif') }}');
                background-repeat: no-repeat;
                background-size: 350px;
                background-position: center center;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-gray-900 flex flex-col justify-center" style="background-image: url('img/login.jpg'); background-size: cover;">
            <div class="gradient-animation"></div>
            <div class="absolute top-0 left-0 m-4">
                @include('components.localization')
            </div>
            @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right">
                    @auth
                        @if (Auth::user()->is_admin)
                            <a href="{{ url('/users') }}" class="font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Admin</a>
                        @elseif (!Auth::user()->is_admin)
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">{{__('welcome.login')}}</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">{{__('welcome.reg')}}</a>
                        @endif
                    @endauth
                </div>
            @endif

            <div class="bodypart max-w-7xl mx-auto p-6 lg:p-8">
                <div class="flex justify-center items-center">
                    <style>
                        @keyframes rotate {
                            0% { transform: rotateY(0deg); }
                            100% { transform: rotateY(-360deg); }
                        }
                    </style>

                    <img src="{{ asset('img/logos/logo.png') }}" style="width: 6%; height: 6%; margin-right: 1%; border-radius: 50%; border: 2px solid #24d359; animation: rotate 5s linear infinite;">

                    <h1 class="text-2xl font-semibold"><span>{{__('welcome.yigis')}}</span></h1>
                </div>
                <div class="mt-16">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                        <a href="{{ route('register') }}" class="scale-100 p-6 bg-gray-800/50 bg-gradient-to-bl from-gray-700/50 via-transparent ring-1 ring-inset ring-white/5 rounded-lg shadow-2xl flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500">
                            <div>
                                <div class="h-16 w-16 bg-red-50 bg-red-800/20 flex items-center justify-center rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-yellow-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>

                                <h2 class="mt-6 text-xl font-semibold text-white">{{__('welcome.g_started')}}</h2>

                                <p class="mt-4 text-gray-400 text-sm leading-relaxed">
                                    {{__('welcome.get_started')}}
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="self-center shrink-0 stroke-red-500 w-6 h-6 mx-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                            </svg>
                        </a>

                        <div class="scale-100 p-6 bg-gray-800/50 bg-gradient-to-bl from-gray-700/50 via-transparent ring-1 ring-inset ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500">
                            <div>
                                <div class="h-16 w-16 bg-red-50 bg-red-800/20 flex items-center justify-center rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-green-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.115 5.19l.319 1.913A6 6 0 008.11 10.36L9.75 12l-.387.775c-.217.433-.132.956.21 1.298l1.348 1.348c.21.21.329.497.329.795v1.089c0 .426.24.815.622 1.006l.153.076c.433.217.956.132 1.298-.21l.723-.723a8.7 8.7 0 002.288-4.042 1.087 1.087 0 00-.358-1.099l-1.33-1.108c-.251-.21-.582-.299-.905-.245l-1.17.195a1.125 1.125 0 01-.98-.314l-.295-.295a1.125 1.125 0 010-1.591l.13-.132a1.125 1.125 0 011.3-.21l.603.302a.809.809 0 001.086-1.086L14.25 7.5l1.256-.837a4.5 4.5 0 001.528-1.732l.146-.292M6.115 5.19A9 9 0 1017.18 4.64M6.115 5.19A8.965 8.965 0 0112 3c1.929 0 3.716.607 5.18 1.64" />
                                    </svg>
                                </div>

                                <h2 class="mt-6 text-xl font-semibold text-white">{{__('welcome.abt_geolocation')}}</h2>

                                <p class="mt-4 text-gray-400 text-sm leading-relaxed">
                                    {{__('welcome.about_geolocation')}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center mt-16 px-0 sm:items-center sm:justify-between">
                    <div class="text-center text-sm text-gray-400 sm:text-left">
                        <div class="flex items-center gap-2">
                            <a href="https://www.dica.gov.mm/" class="group inline-flex items-center hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
                                {{__('welcome.dica')}}
                            </a>
                            <img src="{{ asset('img/logos/DICA logo.jpg') }}" style="width: 10%; height: 10%; border-radius: 50%; border: 1px solid #24d359;">
                        </div>
                    </div>
                    <div class="text-center text-sm text-gray-400 sm:text-left">
                        <div class="flex items-center gap-2">
                            <a href="https://www.dica.gov.mm/en/link/yangon-region-investment-committee" class="group inline-flex items-center hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
                               {{__('welcome.dica_ygn')}}
                            </a>
                            <img src="{{ asset('img/logos/dicayangon.jpg') }}" style="width: 10%; height: 10%; border-radius: 50%; border: 1px solid #24d359;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
