<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="refresh" content="60">
    <title>Briefly Unavailable — {{ config('app.name', 'Cogaps Hotel') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-[#14110d]">
    <div class="min-h-screen flex items-center justify-center px-6 py-16">
        <div class="max-w-xl w-full text-center">
            <div class="h-[3px] bg-[#b08d46]"></div>
            <div class="px-8 py-14">
                <p class="text-[11px] uppercase tracking-[0.34em] text-[#d5bd85]">&#10022; &nbsp;Polishing The Brass&nbsp; &#10022;</p>
                <p class="mt-6 font-display text-8xl text-[#fdfcf9]">503</p>
                <h1 class="mt-4 font-display text-3xl text-[#fdfcf9]">Back in a moment</h1>
                <div class="mx-auto mt-6 h-px w-16 bg-[#b08d46]"></div>
                <p class="mt-6 font-light text-[#fdfcf9]/65 leading-relaxed">We're performing brief maintenance. This page refreshes automatically — please check back shortly.</p>
            </div>
            <div class="h-[3px] bg-[#b08d46]"></div>
            <p class="mt-6 text-[11px] uppercase tracking-[0.24em] text-[#fdfcf9]/35">&copy; {{ date('Y') }} {{ config('app.name', 'Cogaps Hotel') }}</p>
        </div>
    </div>
</body>
</html>
