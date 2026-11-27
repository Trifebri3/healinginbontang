<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Healing In Bontang - Partner Wisata Bahari Anda</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .brand-text {
                font-family: 'Inter', sans-serif;
                font-weight: 900;
                font-size: 1.8rem;
                color: #0f172a;
                text-decoration: none;
                letter-spacing: -1px;
            }
            .brand-text span {
                color: #3b82f6;
            }
            .auth-card {
                border-radius: 24px !important;
                border: 1px solid #f1f5f9;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-6">
                <a href="/" class="brand-text">
                    Healing<span>InBontang</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-xl shadow-blue-900/5 auth-card overflow-hidden">
                {{ $slot }}
            </div>

            <div class="mt-8 text-sm text-gray-400">
                &copy; {{ date('Y') }} Healing In Bontang. All rights reserved.
            </div>
        </div>
    </body>
</html>