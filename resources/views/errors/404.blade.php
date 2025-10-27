<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>404 - Page Not Found | Palm HR Consultancy</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-gradient-to-br from-palm-cream-50 via-white to-palm-green-50 min-h-screen flex items-center justify-center">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <!-- Animated 404 -->
            <div class="mb-12 animate-bounce">
                <h1 class="text-9xl font-bold text-palm-green-500 mb-4" style="text-shadow: 4px 4px 0px rgba(232, 150, 106, 0.3);">404</h1>
            </div>

            <!-- Logo -->
            <div class="mb-8 animate-pulse">
                <img src="{{ asset('logo.png') }}" alt="Palm HR" class="w-32 h-auto mx-auto opacity-80">
            </div>

            <!-- Message -->
            <div class="mb-12 animate-slide-up">
                <h2 class="text-4xl font-bold text-palm-green-500 mb-4">Oops! Page Not Found</h2>
                <p class="text-xl text-palm-green-600/80 mb-8">
                    Looks like this page decided to take a career break. Let's help you find your way back!
                </p>
            </div>

            <!-- Quick Links -->
            <div class="grid md:grid-cols-4 gap-4 mb-12 animate-scale-in">
                <a href="/" class="bg-white rounded-2xl p-6 shadow-lg border border-palm-green-100 hover:shadow-xl hover:-translate-y-1 transition-all">
                    <svg class="w-8 h-8 text-palm-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <h3 class="font-semibold text-palm-green-500">Home</h3>
                </a>

                <a href="/services" class="bg-white rounded-2xl p-6 shadow-lg border border-palm-orange-100 hover:shadow-xl hover:-translate-y-1 transition-all">
                    <svg class="w-8 h-8 text-palm-orange-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="font-semibold text-palm-green-500">Services</h3>
                </a>

                <a href="/about" class="bg-white rounded-2xl p-6 shadow-lg border border-palm-green-100 hover:shadow-xl hover:-translate-y-1 transition-all">
                    <svg class="w-8 h-8 text-palm-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="font-semibold text-palm-green-500">About</h3>
                </a>

                <a href="/#contact" class="bg-white rounded-2xl p-6 shadow-lg border border-palm-orange-100 hover:shadow-xl hover:-translate-y-1 transition-all">
                    <svg class="w-8 h-8 text-palm-orange-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="font-semibold text-palm-green-500">Contact</h3>
                </a>
            </div>

            <!-- Main CTA -->
            <div class="animate-slide-up">
                <a href="/" class="inline-block bg-palm-green-500 text-white px-8 py-4 rounded-full hover:bg-palm-green-600 transition-all hover:shadow-2xl hover:shadow-palm-green-500/30 text-lg font-semibold">
                    Return to Homepage
                </a>
            </div>

            <!-- Fun Message -->
            <div class="mt-12 animate-fade-in">
                <p class="text-palm-green-600/60 italic">
                    "Just like developing people, sometimes we need to take a different path to reach our goals."
                </p>
            </div>
        </div>

        <!-- Decorative Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-palm-orange-400/10 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-palm-green-500/10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1s;"></div>

    </body>
</html>

