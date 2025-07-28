<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data x-init>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

 @livewireStyles
 @vite('resources/css/app.css')

    {{-- <style>
        {!! file_get_contents(public_path('css/pdf-tailwind.css')) !!}


    </style> --}}








    </head>
    <body class="font-sans antialiased">
        @livewireScripts

        <div class="min-h-screen bg-cyan-50 dark:bg-cyan-600">

@yield('content')
 <!-- Page Content -->

        </div>


    </body>
</html>
