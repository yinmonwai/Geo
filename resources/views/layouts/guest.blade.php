<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Geolocation</title>
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Fonts -->
        <style>
            @keyframes gradientAnimation {
                0% {
                    background-position: 0% 50%;
                }
                50% {
                    background-position: 100% 50%;
                }
                100% {
                    background-position: 0% 50%;
                }
            }

            .animate-gradient {
                animation: gradientAnimation 4s linear infinite;
                background: linear-gradient(to right, #3911a5, #109452);
                background-size: 200% auto;
            }

            @keyframes borderAnimation {
                0% {
                    border-color: #c13bf6;
                }
                50% {
                    border-color: #0b2ef5;
                }
                100% {
                    border-color: #10b981;
                }
            }

            #permit_short_type {
                pointer-events: none;
                cursor: not-allowed;
            }

            .animated-border {
                animation: borderAnimation 5s infinite;
                border-style: solid;
            }

            /* similar marquee */
            .scrolling-text {
                white-space: nowrap;
                overflow: hidden;
                animation: scrollText 10s linear infinite;
            }

            @keyframes scrollText {
                0% {
                transform: translateX(100%);
                }
                100% {
                transform: translateX(-100%);
                }
            }

            /* marquee effect placeholder  */
            .marquee-placeholder, .marquee_permit_year {
                position: relative;
                display: flex;
                text-align: center;
                align-items: center;
                overflow: hidden;
            }

            .marquee-placeholder::before, .marquee_permit_year::before {
                content: attr(data-placeholder);
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center; /* Center vertically */
                animation: marquee 10s linear infinite;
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
    </head>
    <body>
        {{ $slot }}
    </body>
</html>
