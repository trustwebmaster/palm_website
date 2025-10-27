<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Palm HR Consultancy - Empowering Businesses with Strategic Consultation</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* Preloader */
            #preloader {
                position: fixed;
                inset: 0;
                background: linear-gradient(135deg, #2F5233 0%, #669b6d 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                transition: opacity 0.5s ease, visibility 0.5s ease;
            }

            #preloader.hidden {
                opacity: 0;
                visibility: hidden;
            }

            .loader {
                width: 60px;
                height: 60px;
                border: 4px solid rgba(255, 255, 255, 0.2);
                border-top-color: #E8966A;
                border-radius: 50%;
                animation: spin 0.8s linear infinite;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }

            /* Scroll Progress Bar */
            #scroll-progress {
                position: fixed;
                top: 0;
                left: 0;
                height: 4px;
                background: linear-gradient(90deg, #E8966A 0%, #2F5233 100%);
                z-index: 9998;
                transform-origin: left;
                transition: transform 0.1s ease;
            }

            /* Scroll to Top Button */
            #scroll-top {
                position: fixed;
                bottom: 30px;
                right: 30px;
                width: 50px;
                height: 50px;
                background: linear-gradient(135deg, #2F5233 0%, #669b6d 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                z-index: 1000;
                box-shadow: 0 4px 20px rgba(47, 82, 51, 0.3);
            }

            #scroll-top.visible {
                opacity: 1;
                visibility: visible;
            }

            #scroll-top:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 30px rgba(47, 82, 51, 0.4);
            }

            /* Animated Background Pattern */
            .wave-pattern {
                background:
                    linear-gradient(180deg, transparent 50%, rgba(47, 82, 51, 0.03) 50%),
                    radial-gradient(circle at 20% 50%, rgba(232, 150, 106, 0.05) 0%, transparent 50%);
                position: relative;
                overflow: hidden;
            }

            .wave-pattern::before {
                content: '';
                position: absolute;
                width: 200%;
                height: 200%;
                top: -50%;
                left: -50%;
                background:
                    radial-gradient(circle, rgba(232, 150, 106, 0.05) 1px, transparent 1px),
                    radial-gradient(circle, rgba(47, 82, 51, 0.03) 1px, transparent 1px);
                background-size: 50px 50px;
                background-position: 0 0, 25px 25px;
                animation: moveBackground 60s linear infinite;
                pointer-events: none;
            }

            @keyframes moveBackground {
                0% { transform: translate(0, 0) rotate(0deg); }
                100% { transform: translate(50px, 50px) rotate(360deg); }
            }

            .text-gradient {
                background: linear-gradient(135deg, #2F5233 0%, #669b6d 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: gradientShift 3s ease infinite;
                background-size: 200% auto;
            }

            @keyframes gradientShift {
                0%, 100% { background-position: 0% center; }
                50% { background-position: 100% center; }
            }

            .card-hover {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
            }

            .card-hover::before {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: inherit;
                background: linear-gradient(135deg, rgba(232, 150, 106, 0.1) 0%, rgba(47, 82, 51, 0.1) 100%);
                opacity: 0;
                transition: opacity 0.4s ease;
            }

            .card-hover:hover {
                transform: translateY(-8px) scale(1.02);
            }

            .card-hover:hover::before {
                opacity: 1;
            }

            @keyframes slideInView {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-on-scroll {
                opacity: 0;
                animation: slideInView 0.8s ease-out forwards;
            }

            /* Enhanced floating animation */
            @keyframes floatEnhanced {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                25% { transform: translateY(-10px) rotate(1deg); }
                50% { transform: translateY(-20px) rotate(0deg); }
                75% { transform: translateY(-10px) rotate(-1deg); }
            }

            .float-enhanced {
                animation: floatEnhanced 4s ease-in-out infinite;
            }

            /* Glowing effect for buttons */
            .glow-on-hover {
                position: relative;
                overflow: hidden;
            }

            .glow-on-hover::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
                transform: translate(-50%, -50%);
                transition: width 0.6s ease, height 0.6s ease;
                border-radius: 50%;
                pointer-events: none;
            }

            .glow-on-hover:hover::after {
                width: 300px;
                height: 300px;
            }

            .delay-100 { animation-delay: 0.1s; }
            .delay-200 { animation-delay: 0.2s; }
            .delay-300 { animation-delay: 0.3s; }
            .delay-400 { animation-delay: 0.4s; }

            /* Shimmer effect */
            @keyframes shimmer {
                0% { background-position: -1000px 0; }
                100% { background-position: 1000px 0; }
            }

            .shimmer {
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
                background-size: 1000px 100%;
                animation: shimmer 3s infinite;
            }

            /* Pulse ring effect */
            @keyframes pulseRing {
                0% {
                    transform: scale(0.8);
                    opacity: 1;
                }
                50% {
                    transform: scale(1.2);
                    opacity: 0.3;
                }
                100% {
                    transform: scale(0.8);
                    opacity: 1;
                }
            }

            .pulse-ring {
                animation: pulseRing 2s ease-in-out infinite;
            }
        </style>
    </head>
    <body class="antialiased font-sans bg-palm-cream-50">

        <!-- Preloader -->
        <div id="preloader">
            <div class="text-center">
                <div class="loader mx-auto mb-4"></div>
                <div class="text-white font-semibold">Loading Excellence...</div>
            </div>
        </div>

        <!-- Scroll Progress Bar -->
        <div id="scroll-progress" style="width: 0%;"></div>

        <!-- Scroll to Top Button -->
        <div id="scroll-top">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        </div>

        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <div class="flex items-center space-x-3 animate-slide-right">
                        <img src="{{ asset('logo.png') }}" alt="Palm HR" class="h-12 w-auto">
                        <div>
                            <h1 class="text-xl font-bold text-palm-green-500">Palm</h1>
                            <p class="text-xs text-palm-green-400">Human Resources Consultancy</p>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#home" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Home</a>
                        <a href="#services" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Services</a>
                        <a href="#about" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">About</a>
                        <a href="#contact" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Contact</a>
                    </div>

                    <!-- Mobile menu button -->
                    <button class="md:hidden text-palm-green-600" id="mobile-menu-btn">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div class="hidden md:hidden bg-white border-t border-palm-cream-300" id="mobile-menu">
                <div class="px-4 py-4 space-y-3">
                    <a href="#home" class="block text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Home</a>
                    <a href="#services" class="block text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Services</a>
                    <a href="#about" class="block text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">About</a>
                    <a href="#contact" class="block text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Contact</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="relative min-h-screen flex items-center wave-pattern pt-20">
            <!-- Decorative elements -->
            <div class="absolute top-20 left-10 w-72 h-72 bg-palm-orange-400/10 rounded-full blur-3xl animate-pulse-slow"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-palm-green-500/10 rounded-full blur-3xl animate-pulse-slow delay-300"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-8 animate-slide-right">
                        <div class="inline-block bg-palm-orange-100 text-palm-orange-600 px-4 py-2 rounded-full text-sm font-semibold">
                            🌟 Established 2008 | 15+ Years of Excellence
                        </div>

                        <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold text-palm-green-500 leading-tight">
                            Empowering Businesses with
                            <span class="text-gradient">Strategic Consultation</span>
                        </h1>

                        <p class="text-xl text-palm-green-600/80 leading-relaxed">
                            If you want to grow your business, grow your people. We provide unique and distinctive services in training and consultancy to help organizations harness their latent potential.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#contact" class="group bg-palm-green-500 text-white px-8 py-4 rounded-full hover:bg-palm-green-600 transition-all hover:shadow-2xl hover:shadow-palm-green-500/30 text-lg font-semibold flex items-center justify-center glow-on-hover">
                                Get Consultation
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                            <a href="#services" class="bg-white text-palm-green-500 px-8 py-4 rounded-full hover:bg-palm-cream-100 transition-all border-2 border-palm-green-500 text-lg font-semibold text-center glow-on-hover hover:scale-105">
                                Our Services
                            </a>
                        </div>

                        <div class="grid grid-cols-3 gap-6 pt-8">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-palm-green-500">500+</div>
                                <div class="text-sm text-palm-green-600/70 mt-1">Clients Served</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-palm-orange-400">15+</div>
                                <div class="text-sm text-palm-green-600/70 mt-1">Years Experience</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-palm-green-500">98%</div>
                                <div class="text-sm text-palm-green-600/70 mt-1">Satisfaction Rate</div>
                            </div>
                        </div>
                    </div>

                    <div class="relative animate-slide-left">
                        <!-- Decorative circle background -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-[500px] h-[500px] bg-gradient-to-br from-palm-orange-100/30 to-palm-green-100/30 rounded-full blur-3xl pulse-ring"></div>
                        </div>

                        <!-- Logo with better sizing -->
                        <div class="relative z-10 max-w-md mx-auto">
                            <img src="{{ asset('logo.png') }}" alt="Palm HR Consultancy" class="w-full h-auto float-enhanced drop-shadow-2xl">
                        </div>

                        <!-- Floating cards with proper z-index -->
                        <div class="absolute top-10 -left-10 bg-white rounded-2xl shadow-2xl p-6 animate-float z-20 hover:scale-105 transition-transform cursor-pointer" style="animation-delay: 0.5s;">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-palm-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-palm-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-palm-green-500">Expert Team</div>
                                    <div class="text-xs text-palm-green-600/70">Seasoned Professionals</div>
                                </div>
                            </div>
                                </div>

                        <div class="absolute bottom-10 -right-10 bg-white rounded-2xl shadow-2xl p-6 animate-float z-20 hover:scale-105 transition-transform cursor-pointer" style="animation-delay: 1s;">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-palm-orange-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-palm-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-palm-green-500">Proven Results</div>
                                    <div class="text-xs text-palm-green-600/70">Transformative Impact</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 animate-on-scroll">
                    <div class="inline-block bg-palm-green-100 text-palm-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        Our Services
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold text-palm-green-500 mb-6">
                        Comprehensive HR Solutions
                    </h2>
                    <p class="text-xl text-palm-green-600/80 max-w-3xl mx-auto">
                        We offer a full suite of human resources services tailored to empower your organization and unlock your team's full potential.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Service Card 1 -->
                    <div class="card-hover bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-green-100 shadow-lg animate-on-scroll">
                        <div class="w-16 h-16 bg-palm-green-500 rounded-2xl flex items-center justify-center mb-6 transform -rotate-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">HR Consultancy</h3>
                        <p class="text-palm-green-600/80 leading-relaxed mb-4">
                            Strategic guidance on HR policies, compliance, organizational structure, and workforce planning to optimize your human capital.
                        </p>
                        <a href="#contact" class="inline-flex items-center text-palm-orange-400 font-semibold hover:text-palm-orange-500 transition-colors">
                            Learn more
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Service Card 2 -->
                    <div class="card-hover bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-orange-100 shadow-lg animate-on-scroll delay-100">
                        <div class="w-16 h-16 bg-palm-orange-400 rounded-2xl flex items-center justify-center mb-6 transform rotate-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">HR Advisory</h3>
                        <p class="text-palm-green-600/80 leading-relaxed mb-4">
                            Expert advice on complex HR matters, change management, employee relations, and best practices implementation.
                        </p>
                        <a href="#contact" class="inline-flex items-center text-palm-orange-400 font-semibold hover:text-palm-orange-500 transition-colors">
                            Learn more
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Service Card 3 -->
                    <div class="card-hover bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-green-100 shadow-lg animate-on-scroll delay-200">
                        <div class="w-16 h-16 bg-palm-green-500 rounded-2xl flex items-center justify-center mb-6 transform -rotate-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Career Development</h3>
                        <p class="text-palm-green-600/80 leading-relaxed mb-4">
                            Personalized career coaching, skills assessment, professional development planning, and succession strategies.
                        </p>
                        <a href="#contact" class="inline-flex items-center text-palm-orange-400 font-semibold hover:text-palm-orange-500 transition-colors">
                            Learn more
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                                        </div>

                    <!-- Service Card 4 -->
                    <div class="card-hover bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-orange-100 shadow-lg animate-on-scroll delay-300">
                        <div class="w-16 h-16 bg-palm-orange-400 rounded-2xl flex items-center justify-center mb-6 transform rotate-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Talent Development</h3>
                        <p class="text-palm-green-600/80 leading-relaxed mb-4">
                            Comprehensive training programs, leadership development, team building, and continuous learning initiatives.
                        </p>
                        <a href="#contact" class="inline-flex items-center text-palm-orange-400 font-semibold hover:text-palm-orange-500 transition-colors">
                            Learn more
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-24 bg-gradient-to-br from-palm-cream-50 via-white to-palm-green-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="animate-on-scroll">
                        <div class="inline-block bg-palm-orange-100 text-palm-orange-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                            About Palm Human Resources Consultancy
                        </div>
                        <h2 class="text-4xl lg:text-5xl font-bold text-palm-green-500 mb-6">
                            Transforming Organizations Through People
                        </h2>
                        <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                            Palm Human Resources Consultancy is a wholly citizen-owned corporate consultancy and training firm founded in 2008. We formed out of the need to provide unique and distinctive services in training and consultancy to a wide cross-section of organisations in and around the region.
                        </p>
                        <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                            Given that human capital underpins any organisational growth and development, Palm would like to position itself as the apex of those firms – both local and international – that harness the latent potential in people through its various human capital development initiatives and strategies.
                        </p>

                        <div class="bg-white rounded-2xl p-8 shadow-xl border border-palm-green-100 mb-8">
                            <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Our Vision</h3>
                            <p class="text-palm-green-600/80 leading-relaxed mb-6">
                                To become the leading provider of HR and Management Consultancy, Business Training, Career Advisory Services and Research and Development to public and private enterprises and to NGOs in the region.
                            </p>

                            <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Our Mission</h3>
                            <p class="text-palm-green-600/80 leading-relaxed">
                                To inform, inspire and empower people to be their best personally and professionally.
                                            </p>
                                        </div>

                        <div class="flex items-center space-x-6">
                            <div class="flex -space-x-4">
                                <div class="w-12 h-12 rounded-full bg-palm-green-200 border-4 border-white"></div>
                                <div class="w-12 h-12 rounded-full bg-palm-orange-200 border-4 border-white"></div>
                                <div class="w-12 h-12 rounded-full bg-palm-green-300 border-4 border-white"></div>
                                <div class="w-12 h-12 rounded-full bg-palm-orange-300 border-4 border-white"></div>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-palm-green-500">Experienced Team</div>
                                <div class="text-sm text-palm-green-600/70">Seasoned professionals dedicated to your success</div>
                            </div>
                                        </div>
                                    </div>

                    <div class="relative animate-on-scroll delay-200">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-6 mt-12">
                                <div class="bg-white rounded-2xl p-6 shadow-xl border border-palm-green-100 card-hover">
                                    <div class="text-4xl mb-3">🎯</div>
                                    <h4 class="text-lg font-bold text-palm-green-500 mb-2">Strategic Focus</h4>
                                    <p class="text-sm text-palm-green-600/70">Aligning HR with business objectives</p>
                                </div>
                                <div class="bg-white rounded-2xl p-6 shadow-xl border border-palm-orange-100 card-hover">
                                    <div class="text-4xl mb-3">💡</div>
                                    <h4 class="text-lg font-bold text-palm-green-500 mb-2">Innovation</h4>
                                    <p class="text-sm text-palm-green-600/70">Creative solutions for modern challenges</p>
                                </div>
                            </div>
                            <div class="space-y-6">
                                <div class="bg-white rounded-2xl p-6 shadow-xl border border-palm-orange-100 card-hover">
                                    <div class="text-4xl mb-3">🤝</div>
                                    <h4 class="text-lg font-bold text-palm-green-500 mb-2">Partnership</h4>
                                    <p class="text-sm text-palm-green-600/70">Working together for lasting success</p>
                                </div>
                                <div class="bg-white rounded-2xl p-6 shadow-xl border border-palm-green-100 card-hover">
                                    <div class="text-4xl mb-3">📈</div>
                                    <h4 class="text-lg font-bold text-palm-green-500 mb-2">Results-Driven</h4>
                                    <p class="text-sm text-palm-green-600/70">Measurable impact on your organization</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trusted By Section -->
        <section class="py-20 bg-gradient-to-br from-white via-palm-cream-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12 animate-on-scroll">
                    <div class="inline-block bg-palm-green-100 text-palm-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        Trusted Partnerships
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-palm-green-500 mb-4">
                        Trusted by Leading Organizations
                    </h2>
                    <p class="text-lg text-palm-green-600/80 max-w-2xl mx-auto">
                        We're proud to partner with forward-thinking organizations across sectors
                    </p>
                </div>

                <!-- Client Logos Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center justify-items-center opacity-60 hover:opacity-100 transition-opacity duration-300">
                    <div class="w-full h-24 bg-gradient-to-br from-palm-green-100 to-palm-cream-100 rounded-xl flex items-center justify-center border border-palm-green-200 card-hover">
                        <span class="text-2xl font-bold text-palm-green-500">Banking</span>
                    </div>
                    <div class="w-full h-24 bg-gradient-to-br from-palm-orange-100 to-palm-cream-100 rounded-xl flex items-center justify-center border border-palm-orange-200 card-hover">
                        <span class="text-2xl font-bold text-palm-green-500">NGOs</span>
                    </div>
                    <div class="w-full h-24 bg-gradient-to-br from-palm-green-100 to-palm-cream-100 rounded-xl flex items-center justify-center border border-palm-green-200 card-hover">
                        <span class="text-2xl font-bold text-palm-green-500">Tech</span>
                    </div>
                    <div class="w-full h-24 bg-gradient-to-br from-palm-orange-100 to-palm-cream-100 rounded-xl flex items-center justify-center border border-palm-orange-200 card-hover">
                        <span class="text-2xl font-bold text-palm-green-500">Government</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <x-testimonials />

        <!-- Why Choose Us Section -->
        <section class="py-24 bg-palm-green-500 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl animate-pulse-slow"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-palm-orange-400 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1s;"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16 animate-on-scroll">
                    <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">
                        Why Choose Palm Human Resources Consultancy?
                    </h2>
                    <p class="text-xl text-white/90 max-w-3xl mx-auto">
                        Anchored by a team of seasoned professionals, we revolutionize the training landscape by utilizing our creativity and tapping into indigenous knowledge systems.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 card-hover animate-on-scroll hover:bg-white/20">
                        <div class="text-5xl mb-4">✨</div>
                        <h3 class="text-2xl font-bold text-white mb-4">Unique Approach</h3>
                        <p class="text-white/80 leading-relaxed">
                            We combine international best practices with local expertise and indigenous knowledge systems to deliver contextually relevant solutions.
                        </p>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 card-hover animate-on-scroll delay-100 hover:bg-white/20">
                        <div class="text-5xl mb-4">🎓</div>
                        <h3 class="text-2xl font-bold text-white mb-4">Expert Team</h3>
                        <p class="text-white/80 leading-relaxed">
                            Our team comprises seasoned professionals with extensive experience across various organizations and sectors.
                        </p>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 card-hover animate-on-scroll delay-200 hover:bg-white/20">
                        <div class="text-5xl mb-4">🌍</div>
                        <h3 class="text-2xl font-bold text-white mb-4">Regional Impact</h3>
                        <p class="text-white/80 leading-relaxed">
                            Serving public and private enterprises, as well as NGOs across the region with proven, transformative results.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-24 bg-gradient-to-br from-palm-cream-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-start">
                    <div class="animate-on-scroll">
                        <div class="inline-block bg-palm-green-100 text-palm-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                            Get In Touch
                        </div>
                        <h2 class="text-4xl lg:text-5xl font-bold text-palm-green-500 mb-6">
                            Ready to Transform Your Organization?
                        </h2>
                        <p class="text-xl text-palm-green-600/80 mb-8 leading-relaxed">
                            Let's discuss how we can help you grow your business by growing your people. Contact us today for a consultation.
                        </p>

                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-palm-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-palm-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-palm-green-500 mb-1">Address</h3>
                                    <p class="text-palm-green-600/80">121A Harare Drive Marlborough, Harare, Zimbabwe</p>
                                </div>
                                </div>

                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-palm-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-palm-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-palm-green-500 mb-1">Phone</h3>
                                    <p class="text-palm-green-600/80">077 245 1144</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-palm-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-palm-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-palm-green-500 mb-1">Email</h3>
                                    <p class="text-palm-green-600/80">info@palmhrconsultancy.co.zw</p>
                                </div>
                                </div>

                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-palm-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-palm-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-palm-green-500 mb-1">Website</h3>
                                    <p class="text-palm-green-600/80">palmhrconsultancy.co.zw</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 p-6 bg-palm-green-50 rounded-2xl border border-palm-green-100">
                            <h3 class="font-bold text-palm-green-500 mb-2">Business Hours</h3>
                            <p class="text-palm-green-600/80">Monday - Friday: 8:00 AM - 5:00 PM</p>
                            <p class="text-palm-green-600/80">Saturday: 9:00 AM - 1:00 PM</p>
                            <p class="text-palm-green-600/80">Sunday: Closed</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-2xl p-8 border border-palm-green-100 animate-on-scroll delay-200">
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-6">Send us a Message</h3>
                        <form class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-palm-green-500 mb-2">Your Name</label>
                                <input type="text" class="w-full px-4 py-3 rounded-lg border border-palm-cream-300 focus:ring-2 focus:ring-palm-green-500 focus:border-transparent transition-all" placeholder="John Doe">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-palm-green-500 mb-2">Email Address</label>
                                <input type="email" class="w-full px-4 py-3 rounded-lg border border-palm-cream-300 focus:ring-2 focus:ring-palm-green-500 focus:border-transparent transition-all" placeholder="john@example.com">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-palm-green-500 mb-2">Phone Number</label>
                                <input type="tel" class="w-full px-4 py-3 rounded-lg border border-palm-cream-300 focus:ring-2 focus:ring-palm-green-500 focus:border-transparent transition-all" placeholder="+263 77 123 4567">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-palm-green-500 mb-2">Service Interested In</label>
                                <select class="w-full px-4 py-3 rounded-lg border border-palm-cream-300 focus:ring-2 focus:ring-palm-green-500 focus:border-transparent transition-all">
                                    <option>HR Consultancy</option>
                                    <option>HR Advisory</option>
                                    <option>Career Development Advisory</option>
                                    <option>Talent Development</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-palm-green-500 mb-2">Message</label>
                                <textarea rows="4" class="w-full px-4 py-3 rounded-lg border border-palm-cream-300 focus:ring-2 focus:ring-palm-green-500 focus:border-transparent transition-all" placeholder="Tell us about your needs..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-palm-green-500 text-white px-8 py-4 rounded-lg hover:bg-palm-green-600 transition-all hover:shadow-lg font-semibold">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-palm-green-500 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <img src="{{ asset('logo.png') }}" alt="Palm HR" class="h-16 w-auto mb-4 brightness-0 invert">
                        <p class="text-white/80 text-sm">
                            Empowering businesses through strategic HR consultation and talent development.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-bold mb-4">Services</h4>
                        <ul class="space-y-2 text-sm text-white/80">
                            <li><a href="#services" class="hover:text-palm-orange-400 transition-colors">HR Consultancy</a></li>
                            <li><a href="#services" class="hover:text-palm-orange-400 transition-colors">HR Advisory</a></li>
                            <li><a href="#services" class="hover:text-palm-orange-400 transition-colors">Career Development</a></li>
                            <li><a href="#services" class="hover:text-palm-orange-400 transition-colors">Talent Development</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold mb-4">Company</h4>
                        <ul class="space-y-2 text-sm text-white/80">
                            <li><a href="#about" class="hover:text-palm-orange-400 transition-colors">About Us</a></li>
                            <li><a href="#contact" class="hover:text-palm-orange-400 transition-colors">Contact</a></li>
                            <li><a href="#" class="hover:text-palm-orange-400 transition-colors">Careers</a></li>
                            <li><a href="#" class="hover:text-palm-orange-400 transition-colors">Blog</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold mb-4">Connect</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-palm-orange-400 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-palm-orange-400 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-palm-orange-400 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="border-t border-white/20 pt-8 text-center text-sm text-white/80">
                    <p>&copy; {{ date('Y') }} Palm Human Resources Consultancy. All rights reserved.</p>
                    <p class="mt-2">If you want to grow your business, grow your people.</p>
            </div>
        </div>
        </footer>

        <script>
            // Mobile menu toggle
            document.getElementById('mobile-menu-btn').addEventListener('click', function() {
                document.getElementById('mobile-menu').classList.toggle('hidden');
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        // Close mobile menu if open
                        document.getElementById('mobile-menu').classList.add('hidden');
                    }
                });
            });

            // Navbar background on scroll
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('shadow-lg');
                } else {
                    navbar.classList.remove('shadow-lg');
                }
            });

            // Form submission (placeholder)
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for your message! We will get back to you soon.');
                this.reset();
            });
        </script>
    </body>
</html>
