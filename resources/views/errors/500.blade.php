<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Something Went Wrong — {{ config('app.name', 'Cogaps Hotel') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-[#14110d]">
    <div class="min-h-screen flex items-center justify-center px-6 py-16">
        <div class="max-w-xl w-full text-center">
            <div class="h-[3px] bg-[#b08d46]"></div>
            <div class="px-8 py-14">
                <p class="text-[11px] uppercase tracking-[0.34em] text-[#d5bd85]">&#10022; &nbsp;Housekeeping&nbsp; &#10022;</p>
                <p class="mt-6 font-display text-8xl text-[#fdfcf9]">500</p>
                <h1 class="mt-4 font-display text-3xl text-[#fdfcf9]">Something went wrong</h1>
                <div class="mx-auto mt-6 h-px w-16 bg-[#b08d46]"></div>
                <p class="mt-6 font-light text-[#fdfcf9]/65 leading-relaxed">Our team has been notified. Please try again in a moment — if the problem persists, contact us and quote the time it happened.</p>
                <div class="mt-9 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex justify-center border border-[#c4a35f] bg-[#96742f] px-8 py-3.5 text-[11px] font-medium uppercase tracking-[0.24em] text-white hover:bg-[#7a5c28] transition">Return Home</a>
                    <a href="{{ route('contact.show') }}" class="inline-flex justify-center border border-[#c4a35f]/60 px-8 py-3.5 text-[11px] uppercase tracking-[0.24em] text-[#d5bd85] hover:bg-[#c4a35f]/10 transition">Contact Us</a>
                </div>
            </div>
            <div class="h-[3px] bg-[#b08d46]"></div>
            <p class="mt-6 text-[11px] uppercase tracking-[0.24em] text-[#fdfcf9]/35">&copy; {{ date('Y') }} {{ config('app.name', 'Cogaps Hotel') }}</p>
        </div>
    </div>
</body>
</html>
