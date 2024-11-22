<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-92GD249HYC"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-92GD249HYC');
        </script>
        <meta name="google-site-verification" content="RTCd7fixfpzcJBIGqRA3C43IRtdwf7VkOfr4vB4blJQ" /> --}}
        <title>Geolocation</title>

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
            .marquee-placeholder {
                position: relative;
                display: flex;
                text-align: center;
                align-items: center;
                overflow: hidden;
            }

            .marquee-placeholder::before {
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
        {{-- <script src="https://unpkg.com/imask"></script> --}}
        {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
        <script>
            $(document).ready(function() {
                const  placeholder = 'ဥပမာ - ရကတ - ၀၀၀၁/၂၀၁၇';
                const inputElement = $("#permit_no");
                const marqueePlaceholder = $(".marquee-placeholder");
                marqueePlaceholder.attr("data-placeholder", placeholder);
                inputElement.on("input", function() {
                    inputElement.val() ? marqueePlaceholder.removeAttr("data-placeholder") : marqueePlaceholder.attr("data-placeholder", placeholder);
                }).trigger('input');

                $('#reload').click(function () {
                    $.ajax({
                        type: 'GET',
                        url: 'reload-captcha',
                        success: function (data) {
                            $(".captcha span").html(data.captcha);
                        }
                    });
                });
            });
        </script>
        {{-- <script>
           $(document).ready(function() {
            var inputElements = document.getElementsByClassName('validated_input');
                Array.from(inputElements).forEach(function(inputElement) {
                    var digitsMask = IMask(inputElement, {
                        mask: /^[ -~]*$/
                    });
                });
            });
        </script> --}}
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        {{ $slot }}
    </body>
</html>
