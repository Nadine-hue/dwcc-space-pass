<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="DWCC Space Pass helps students and advisers request campus facilities and equipment and follow each approval.">
    <title>DWCC Space Pass — Divine Word College of Calapan</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/dwcc-seal.png') }}">
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#f5f8f0] text-[#254633]">
    <a class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-3" href="#main-content">Skip to main content</a>
    <header class="bg-white">
        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-5 md:px-12">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 no-underline text-[#285e45]" aria-label="DWCC Space Pass home">
                <img src="{{ asset('assets/dwcc-seal.png') }}" alt="Divine Word College of Calapan seal" class="h-11 w-11 shrink-0 object-contain">
                <span><span class="block text-[10px] leading-4">Divine Word College of Calapan</span><span class="block text-xl font-extrabold leading-5 tracking-tight">SPACE PASS</span></span>
            </a>
            <nav class="flex flex-wrap items-center gap-3" aria-label="Public navigation">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#285e45] px-5 text-sm font-semibold text-white no-underline hover:bg-[#1b4933] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#59866c]">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#afc3b0] bg-white px-4 py-2 text-sm font-medium text-[#285e45] no-underline hover:bg-[#edf3e7] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#59866c]">Login</a>
                    <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#285e45] px-5 py-2 text-sm font-semibold text-white no-underline hover:bg-[#1b4933] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#59866c]">Student Registration</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main-content">
        <section class="sp-landing-hero relative isolate flex min-h-[75dvh] items-center overflow-hidden px-6 py-16 md:px-16" aria-labelledby="landing-title">
            <img src="{{ asset('assets/campus.jpg') }}" alt="" class="sp-landing-hero-photo absolute inset-0 -z-20 h-full w-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 -z-10 bg-[#163e2d]/80" aria-hidden="true"></div>
            <div class="max-w-2xl text-white">
                    <p class="mb-5 text-sm font-semibold uppercase tracking-widest">Divine Word College of Calapan</p>
                    <h1 id="landing-title" class="text-4xl font-semibold leading-tight md:text-6xl">A space for every<br>possibility.</h1>
                    <p class="mt-6 max-w-xl text-base leading-8">Request campus facilities, borrow equipment, and follow each approval in one place. Built around the way our campus works.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white bg-[#285e45] px-5 py-2 text-sm font-semibold text-white no-underline hover:bg-[#1b4933] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Get started</a>
                        <a href="#how-it-works" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white px-5 text-sm font-semibold text-white no-underline hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Learn More</a>
                    </div>
                </div>
        </section>

        <section id="how-it-works" class="mx-auto grid max-w-6xl scroll-mt-6 gap-5 px-6 py-10 md:grid-cols-3" aria-label="How Space Pass works">
                <article class="sp-landing-card min-w-0 rounded-[22px] border border-[#e0e7db] bg-white p-5 shadow-sm md:p-6">
                    <h2 class="mb-5 text-lg font-semibold">Find your facility</h2>
                    <p class="text-sm leading-7 text-slate-600">Browse facility calendars and choose an appropriate schedule.</p>
                </article>
                <article class="sp-landing-card min-w-0 rounded-[22px] border border-[#e0e7db] bg-white p-5 shadow-sm md:p-6">
                    <h2 class="mb-5 text-lg font-semibold">Request with confidence</h2>
                    <p class="text-sm leading-7 text-slate-600">Separate facility and equipment forms with clear approval routes.</p>
                </article>
                <article class="sp-landing-card min-w-0 rounded-[22px] border border-[#e0e7db] bg-white p-5 shadow-sm md:p-6">
                    <h2 class="mb-5 text-lg font-semibold">Track every step</h2>
                    <p class="text-sm leading-7 text-slate-600">See decisions, authorized revisions and borrowing accountability.</p>
                </article>
        </section>
    </main>
</body>
</html>
