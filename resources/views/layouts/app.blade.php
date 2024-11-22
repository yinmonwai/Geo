<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- <meta name="google-site-verification" content="RTCd7fixfpzcJBIGqRA3C43IRtdwf7VkOfr4vB4blJQ" />

        <script async src="https://www.googletagmanager.com/gtag/js?id=G-92GD249HYC"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-92GD249HYC');
        </script> --}}
        <title>Geolocation</title>

        <!-- Fonts -->
        {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"> --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            #scrollToTopButton {
                display: none;
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 9999;
                padding: 10px;
                border: none;
                border-radius: 50%;
                background-color: #2112ff;
                color: #fff;
                font-size: 16px;
                cursor: pointer;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
                transition: opacity 0.3s, transform 0.3s;
            }

            #scrollToTopButton:hover {
                opacity: 0.8;
                transform: scale(1.1);
            }
            .main {
                position: fixed;
                top: 50%;
                left: 50%;
                height: 1px;
                width: 1px;
                background-color: #fff;
                border-radius: 50%;
                box-shadow: -42vw -4vh 0px 0px #fff,25vw -41vh 0px 0px #fff,-20vw 49vh 0px 1px #fff,5vw 40vh 1px 1px #fff,29vw 19vh 1px 0px #fff,-44vw -13vh 0px 0px #fff,46vw 41vh 0px 1px #fff,-3vw -45vh 0px 1px #fff,47vw 35vh 1px 0px #fff,12vw -8vh 1px 0px #fff,-34vw 48vh 1px 1px #fff,32vw 26vh 1px 1px #fff,32vw -41vh 1px 1px #fff,0vw 37vh 1px 1px #fff,34vw -26vh 1px 0px #fff,-14vw -49vh 1px 0px #fff,-12vw 45vh 0px 1px #fff,-44vw -33vh 0px 1px #fff,-13vw 41vh 0px 0px #fff,-36vw -11vh 0px 1px #fff,-23vw -24vh 1px 0px #fff,-38vw -27vh 0px 1px #fff,16vw -19vh 0px 0px #fff,28vw 33vh 1px 0px #fff,-49vw -4vh 0px 0px #fff,16vw 32vh 0px 1px #fff,36vw -18vh 1px 0px #fff,-25vw -30vh 1px 0px #fff,-23vw 24vh 0px 1px #fff,-2vw -35vh 1px 1px #fff,-25vw 9vh 0px 0px #fff,-15vw -34vh 0px 0px #fff,-8vw -19vh 1px 0px #fff,-20vw -20vh 1px 1px #fff,42vw 50vh 0px 1px #fff,-32vw 10vh 1px 0px #fff,-23vw -17vh 0px 0px #fff,44vw 15vh 1px 0px #fff,-40vw 33vh 1px 1px #fff,-43vw 8vh 0px 0px #fff,-48vw -15vh 1px 1px #fff,-24vw 17vh 0px 0px #fff,-31vw 50vh 1px 0px #fff,36vw -38vh 0px 1px #fff,-7vw 48vh 0px 0px #fff,15vw -32vh 0px 0px #fff,29vw -41vh 0px 0px #fff,2vw 37vh 1px 0px #fff,7vw -40vh 1px 1px #fff,15vw 18vh 0px 0px #fff,25vw -13vh 1px 1px #fff,-46vw -12vh 1px 1px #fff,-18vw 22vh 0px 0px #fff,23vw -9vh 1px 0px #fff,50vw 12vh 0px 1px #fff,45vw 2vh 0px 0px #fff,14vw -48vh 1px 0px #fff,23vw 43vh 0px 1px #fff,-40vw 16vh 1px 1px #fff,20vw -31vh 0px 1px #fff,-17vw 44vh 1px 1px #fff,18vw -45vh 0px 0px #fff,33vw -6vh 0px 0px #fff,0vw 7vh 0px 1px #fff,-10vw -18vh 0px 1px #fff,-19vw 5vh 1px 0px #fff,1vw 42vh 0px 0px #fff,22vw 48vh 0px 1px #fff,39vw -8vh 1px 1px #fff,-6vw -42vh 1px 0px #fff,-47vw 34vh 0px 0px #fff,-46vw 19vh 0px 1px #fff,-12vw -32vh 0px 0px #fff,-45vw -38vh 0px 1px #fff,-28vw 18vh 1px 0px #fff,-38vw -46vh 1px 1px #fff,49vw -6vh 1px 1px #fff,-28vw 18vh 1px 1px #fff,10vw -24vh 0px 1px #fff,-5vw -11vh 1px 1px #fff,33vw -8vh 1px 0px #fff,-16vw 17vh 0px 0px #fff,18vw 27vh 0px 1px #fff,-8vw -10vh 1px 1px #fff;

            /* stars were too big with the layers above but left the code in case no one cares  -- as in, if noone's just that  one other loner who actually cares    */

            box-shadow: 24vw 9vh 1px 0px #fff,12vw -24vh 0px 1px #fff,-45vw -22vh 0px 0px #fff,-37vw -40vh 0px 1px #fff,29vw 19vh 0px 1px #fff,4vw -8vh 0px 1px #fff,-5vw 21vh 1px 1px #fff,-27vw 26vh 1px 1px #fff,-47vw -3vh 1px 1px #fff,-28vw -30vh 0px 1px #fff,-43vw -27vh 0px 1px #fff,4vw 22vh 1px 1px #fff,36vw 23vh 0px 0px #fff,-21vw 24vh 1px 1px #fff,-16vw 2vh 1px 0px #fff,-16vw -6vh 0px 0px #fff,5vw 26vh 0px 0px #fff,-34vw 41vh 0px 0px #fff,1vw 42vh 1px 1px #fff,11vw -13vh 1px 1px #fff,48vw -8vh 1px 0px #fff,22vw -15vh 0px 0px #fff,45vw 49vh 0px 0px #fff,43vw -27vh 1px 1px #fff,20vw -2vh 0px 0px #fff,8vw 22vh 0px 1px #fff,39vw 48vh 1px 1px #fff,-21vw -11vh 0px 1px #fff,-40vw 45vh 0px 1px #fff,11vw -30vh 1px 0px #fff,26vw 30vh 1px 0px #fff,45vw -29vh 0px 1px #fff,-2vw 18vh 0px 0px #fff,-29vw -45vh 1px 0px #fff,-7vw -27vh 1px 1px #fff,42vw 24vh 0px 0px #fff,45vw -48vh 1px 0px #fff,-36vw -18vh 0px 0px #fff,-44vw 13vh 0px 1px #fff,36vw 16vh 0px 1px #fff,40vw 24vh 0px 0px #fff,18vw 11vh 0px 0px #fff,-15vw -23vh 1px 0px #fff,-24vw 48vh 0px 1px #fff,27vw -45vh 1px 0px #fff,-2vw -24vh 0px 1px #fff,-15vw -28vh 0px 0px #fff,-43vw 13vh 1px 0px #fff,7vw 27vh 1px 0px #fff,47vw 5vh 0px 0px #fff,-45vw 15vh 1px 1px #fff,-5vw -28vh 0px 1px #fff,38vw 25vh 1px 1px #fff,-39vw -1vh 1px 0px #fff,5vw 0vh 1px 0px #fff,49vw 13vh 0px 0px #fff,48vw 10vh 0px 1px #fff,19vw -28vh 0px 0px #fff,4vw 7vh 0px 0px #fff,21vw 21vh 1px 1px #fff,-15vw -15vh 0px 1px #fff,-6vw -42vh 1px 0px #fff,-15vw 48vh 1px 1px #fff,-23vw 25vh 1px 1px #fff,-48vw 25vh 0px 1px #fff,-31vw -19vh 0px 1px #fff,4vw 37vh 1px 1px #fff,-43vw 28vh 0px 0px #fff,3vw -25vh 0px 1px #fff,-39vw 14vh 0px 1px #fff,-40vw 31vh 0px 1px #fff,35vw -36vh 1px 1px #fff,16vw 49vh 0px 0px #fff,6vw 39vh 0px 0px #fff,3vw -35vh 0px 1px #fff,-44vw -2vh 1px 0px #fff,-6vw 21vh 1px 0px #fff,48vw 9vh 1px 1px #fff,-43vw 30vh 1px 1px #fff,29vw -12vh 1px 1px #fff,-48vw 13vh 1px 0px #fff,-42vw 32vh 1px 1px #fff,34vw 15vh 1px 1px #fff,29vw -37vh 1px 1px #fff,28vw 2vh 0px 0px #fff;
            animation: zoom 10s alternate infinite;
            }

            @keyframes zoom {
                0%{
                    transform: scale(1);
                }
                100%{
                    transform: scale(1.5);
                }
            }
            @keyframes lights {
                0% {
                    color: hsl(230, 40%, 80%);
                    text-shadow:
                    0 0 1em hsla(320, 100%, 50%, 0.2),
                    0 0 0.125em hsla(320, 100%, 60%, 0.3),
                    -1em -0.125em 0.5em hsla(40, 100%, 60%, 0),
                    1em 0.125em 0.5em hsla(200, 100%, 60%, 0);
                }

                30% {
                    color: hsl(230, 80%, 90%);
                    text-shadow:
                    0 0 1em hsla(320, 100%, 50%, 0.5),
                    0 0 0.125em hsla(320, 100%, 60%, 0.5),
                    -0.5em -0.125em 0.25em hsla(40, 100%, 60%, 0.2),
                    0.5em 0.125em 0.25em hsla(200, 100%, 60%, 0.4);
                }

                40% {
                    color: hsl(230, 100%, 95%);
                    text-shadow:
                    0 0 1em hsla(320, 100%, 50%, 0.5),
                    0 0 0.125em hsla(320, 100%, 90%, 0.5),
                    -0.25em -0.125em 0.125em hsla(40, 100%, 60%, 0.2),
                    0.25em 0.125em 0.125em hsla(200, 100%, 60%, 0.4);
                }

                70% {
                    color: hsl(230, 80%, 90%);
                    text-shadow:
                    0 0 1em hsla(320, 100%, 50%, 0.5),
                    0 0 0.125em hsla(320, 100%, 60%, 0.5),
                    0.5em -0.125em 0.25em hsla(40, 100%, 60%, 0.2),
                    -0.5em 0.125em 0.25em hsla(200, 100%, 60%, 0.4);
                }

                100% {
                    color: hsl(230, 40%, 80%);
                    text-shadow:
                    0 0 1em hsla(320, 100%, 50%, 0.2),
                    0 0 0.125em hsla(320, 100%, 60%, 0.3),
                    1em -0.125em 0.5em hsla(40, 100%, 60%, 0),
                    -1em 0.125em 0.5em hsla(200, 100%, 60%, 0);
                }

            }

        .textanime {
            margin: auto;
            font-size: 3.5rem;
            font-weight: 300;
            animation: lights 5s 750ms linear infinite;
        }
        /* marquee effect placeholder  */
        .marquee-placeholder, .marquee-placeholder-latitude, .marquee-placeholder-longitude {
            position: relative;
            display: flex;
            text-align: center;
            align-items: center;
            overflow: hidden;
        }
        .marquee-placeholder::before, .marquee-placeholder-latitude::before, .marquee-placeholder-longitude::before {
            content: attr(data-placeholder);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center; /* Center vertically */
            animation: marquee 15s linear infinite;
            white-space: nowrap;
            pointer-events: none;
        }
        @keyframes marquee {
            from {
                transform: translateX(100%);
            }
            to {
                transform: translateX(-100%);
            }
        }
        </style>
        {{-- <script src="https://unpkg.com/imask"></script> --}}
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
        {{-- <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script> --}}
        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                //navigation remark
                $(document).on('click', '#remark_btn', () => {
                    $('#remarkinfo_modal').show();
                });

                $('#remarkinfo_no_btn, #remarkinfo_no_icon').on('click', () => {
                    $('#remarkinfo_modal').hide();
                });

                $('#remarkinfo_submit_btn').on('click', () => {
                    var select = $('#remark_status').val();
                    $.ajax({
                        method : 'POST',
                        url : '/remarkStatus',
                        data : {'select': select},
                        success : function(res){
                            $('#remark_message').html(`
                            <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                <span class="sr-only">Info</span>
                                <div class="ml-3 text-sm font-arial">
                                    ${res.message}
                                </div>
                            </div>
                            `);
                            $('#remark_error').html('');
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            if (jqXHR.status == 422) {
                                var errorResponse = JSON.parse(jqXHR.responseText);
                                console.log(errorResponse.message);
                                $('#remark_message').html('');
                                $('#remark_error').html(`
                                    <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
                                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                        <span class="sr-only">Info</span>
                                        <div class="ml-3 text-sm font-arial">
                                            ${errorResponse.message}
                                        </div>
                                    </div>
                                `);
                            }
                            else {
                                console.log('Error occurred:', textStatus, errorThrown);
                            }
                        }
                    });
                });

                //scroll button
                $(window).scroll(function() {
                    if ($(this).scrollTop() > 200) {
                       $('#scrollToTopButton').fadeIn();
                    } else {
                        $('#scrollToTopButton').fadeOut();
                    }
                });

                $('#scrollToTopButton').click(function() {
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                });

                const placeholder = 'ဥပမာ - ရကတ - ၀၀၀၁/၂၀၁၇';
                const inputElement = $("#permit_no");
                const marqueePlaceholder = $(".marquee-placeholder");
                marqueePlaceholder.attr("data-placeholder", placeholder);
                inputElement.on("input", function() {
                    inputElement.val() ? marqueePlaceholder.removeAttr("data-placeholder") : marqueePlaceholder.attr("data-placeholder", placeholder);
                }).trigger('input');

                const latitude_placeholder = 'Example Format - 16.806082002226475';
                const latitudeInput = $('#latitude');
                const latitudeMarqueePlaceholder = $('.marquee-placeholder-latitude');
                latitudeMarqueePlaceholder.attr("data-placeholder", latitude_placeholder);
                latitudeInput.on('input', function() {
                    latitudeInput.val() ? latitudeMarqueePlaceholder.removeAttr("data-placeholder") : latitudeMarqueePlaceholder.attr('data-placeholder', latitude_placeholder);
                }).trigger('input');

                const longitude_placeholder = 'Example Format - 96.15280422424587';
                const longitudeInput = $('#longitude');
                const longitudeMarqueePlaceholder = $('.marquee-placeholder-longitude');
                longitudeMarqueePlaceholder.attr("data-placeholder", longitude_placeholder);
                longitudeInput.on('input', function() {
                    longitudeInput.val() ? longitudeMarqueePlaceholder.removeAttr("data-placeholder") : longitudeMarqueePlaceholder.attr('data-placeholder', longitude_placeholder);
                }).trigger('input');

                //for inputs prevent
                // var inputElements = document.getElementsByClassName('validated_input');
                // Array.from(inputElements).forEach(function(inputElement) {
                //     var digitsMask = IMask(inputElement, {
                //         mask: /^[ -~]*$/
                //     });
                // });
            });
            </script>
    </head>
    <body class="font-sans antialiased">
        {{-- <div class="main"></div> --}}
        <div class="min-h-screen bg-white">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="">
                    <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8">
                        @if(session('admin_id'))
                            <a href="{{ route('return_admin', session('admin_id')) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded font-arial">
                                {{ __('alerts.return_admin') }}
                            </a>
                        @endif
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                @if (auth()->user()->profile->terminate == 0)
                    {{ $slot }}
                @else
                    <div class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-1/2 bg-red-600 text-white p-4 rounded-lg shadow-lg text-center">
                        <p class="text-xl font-semibold">{{__('alerts.terminate_alert')}}</p>
                        <p class="mt-2">{{__('alerts.assistance')}}</p>
                    </div>
                @endif
                @if (auth()->user()->profile->admin_remark)
                    @include('user.admin_remarkshow')
                @endif
                <button id="scrollToTopButton" aria-label="{{__('buttons.top')}}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-arrow-up-short" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5z"/>
                    </svg>
                </button>
            </main>
        </div>
    </body>
    @stack('modal')
    @include('confirm_cancel', [
        'message' => "Are you sure you want to leave? Please make sure to save your data before you leave.",
    ])
</html>

