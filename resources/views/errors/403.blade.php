<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Access Restricted — {{ config('app.name', 'Cogaps Hotel') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-[#14110d]">
    <div class="min-h-screen flex items-center justify-center px-6 py-16">
        <div class="max-w-xl w-full text-center">
            <div class="h-[3px] bg-[#b08d46]"></div>
            <div class="px-8 py-14">
                <p class="text-[11px] uppercase tracking-[0.34em] text-[#d5bd85]">&#10022; &nbsp;Private Quarters&nbsp; &#10022;</p>
                <p class="mt-6 font-display text-8xl text-[#fdfcf9]">403</p>
                <h1 class="mt-4 font-display text-3xl text-[#fdfcf9]">This area is restricted</h1>
                <div class="mx-auto mt-6 h-px w-16 bg-[#b08d46]"></div>
                <p class="mt-6 font-light text-[#fdfcf9]/65 leading-relaxed">You don't have permission to view this page. If you believe this is a mistake, try signing in with the right account.</p>
                <div class="mt-9 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex justify-center border border-[#c4a35f] bg-[#96742f] px-8 py-3.5 text-[11px] font-medium uppercase tracking-[0.24em] text-white hover:bg-[#7a5c28] transition">Return Home</a>
                    <a href="{{ route('login') }}" class="inline-flex justify-center border border-[#c4a35f]/60 px-8 py-3.5 text-[11px] uppercase tracking-[0.24em] text-[#d5bd85] hover:bg-[#c4a35f]/10 transition">Sign In</a>
                </div>
            </div>
            <div class="h-[3px] bg-[#b08d46]"></div>
            <p class="mt-6 text-[11px] uppercase tracking-[0.24em] text-[#fdfcf9]/35">&copy; {{ date('Y') }} {{ config('app.name', 'Cogaps Hotel') }}</p>
        </div>
    </div>
</body>
</html>
