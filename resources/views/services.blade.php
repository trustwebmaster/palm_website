<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Our Services - Palm HR Consultancy</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-palm-cream-50">

        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <a href="/" class="flex items-center space-x-3">
                        <img src="{{ asset('logo.png') }}" alt="Palm HR" class="h-12 w-auto">
                        <div>
                            <h1 class="text-xl font-bold text-palm-green-500">Palm HR</h1>
                            <p class="text-xs text-palm-green-400">Human Resources Consultancy</p>
                        </div>
                    </a>

                    <div class="hidden md:flex items-center space-x-8">
                        <a href="/" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Home</a>
                        <a href="/services" class="text-palm-orange-400 font-semibold">Services</a>
                        <a href="/about" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">About</a>
                        <a href="/#contact" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Contact</a>
                        <a href="/#contact" class="bg-palm-orange-400 text-white px-6 py-2.5 rounded-full hover:bg-palm-orange-500 transition-all hover:shadow-lg">
                            Get Started
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="pt-32 pb-20 bg-gradient-to-br from-palm-green-500 via-palm-green-600 to-palm-green-700 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-palm-orange-400 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center animate-slide-down">
                    <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6">Our Services</h1>
                    <p class="text-xl text-white/90 max-w-3xl mx-auto">
                        Comprehensive HR solutions designed to empower your organization and unlock your team's full potential
                    </p>
                </div>
            </div>
        </section>

        <!-- Services Detail Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Service 1: HR Consultancy -->
                <div class="mb-20 animate-on-scroll">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div>
                            <div class="inline-block bg-palm-green-100 text-palm-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                                Core Service
                            </div>
                            <h2 class="text-4xl font-bold text-palm-green-500 mb-6">Human Resources Consultancy</h2>
                            <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                                Our HR Consultancy service provides strategic guidance to help your organization build robust HR frameworks that drive business success. We work closely with your leadership team to develop and implement policies that align with your organizational goals.
                            </p>

                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">HR Policy Development</h3>
                                        <p class="text-palm-green-600/70">Creating comprehensive policies that ensure compliance and best practices</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Organizational Structure Design</h3>
                                        <p class="text-palm-green-600/70">Optimizing your organizational hierarchy for efficiency and growth</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Workforce Planning</h3>
                                        <p class="text-palm-green-600/70">Strategic planning to ensure you have the right people at the right time</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Compliance & Legal Advisory</h3>
                                        <p class="text-palm-green-600/70">Ensuring your HR practices meet all regulatory requirements</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-3xl p-8 lg:p-12">
                            <img src="{{ asset('logo.png') }}" alt="HR Consultancy" class="w-full opacity-50">
                        </div>
                    </div>
                </div>

                <!-- Service 2: HR Advisory -->
                <div class="mb-20 animate-on-scroll">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="order-2 lg:order-1 bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-3xl p-8 lg:p-12">
                            <img src="{{ asset('logo.png') }}" alt="HR Advisory" class="w-full opacity-50">
                        </div>

                        <div class="order-1 lg:order-2">
                            <div class="inline-block bg-palm-orange-100 text-palm-orange-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                                Expert Guidance
                            </div>
                            <h2 class="text-4xl font-bold text-palm-green-500 mb-6">Human Resources Advisory</h2>
                            <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                                Navigate complex HR challenges with confidence. Our advisory services provide expert guidance on critical HR matters, helping you make informed decisions that benefit both your organization and employees.
                            </p>

                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Change Management</h3>
                                        <p class="text-palm-green-600/70">Guiding your organization through transitions smoothly and effectively</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Employee Relations</h3>
                                        <p class="text-palm-green-600/70">Building positive workplace relationships and resolving conflicts</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Performance Management</h3>
                                        <p class="text-palm-green-600/70">Implementing systems that drive employee excellence and accountability</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Best Practices Implementation</h3>
                                        <p class="text-palm-green-600/70">Adopting proven strategies that enhance organizational effectiveness</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service 3: Career Development -->
                <div class="mb-20 animate-on-scroll">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div>
                            <div class="inline-block bg-palm-green-100 text-palm-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                                Individual Growth
                            </div>
                            <h2 class="text-4xl font-bold text-palm-green-500 mb-6">Career Development Advisory</h2>
                            <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                                Empower your employees to reach their full potential. Our career development services help individuals and organizations create clear pathways for professional growth and advancement.
                            </p>

                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Personalized Career Coaching</h3>
                                        <p class="text-palm-green-600/70">One-on-one guidance to help employees navigate their career journey</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Skills Assessment</h3>
                                        <p class="text-palm-green-600/70">Identifying strengths and areas for development</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Career Path Planning</h3>
                                        <p class="text-palm-green-600/70">Creating strategic roadmaps for career progression</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-green-500 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Succession Planning</h3>
                                        <p class="text-palm-green-600/70">Preparing future leaders to ensure organizational continuity</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-3xl p-8 lg:p-12">
                            <img src="{{ asset('logo.png') }}" alt="Career Development" class="w-full opacity-50">
                        </div>
                    </div>
                </div>

                <!-- Service 4: Talent Development -->
                <div class="mb-20 animate-on-scroll">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="order-2 lg:order-1 bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-3xl p-8 lg:p-12">
                            <img src="{{ asset('logo.png') }}" alt="Talent Development" class="w-full opacity-50">
                        </div>

                        <div class="order-1 lg:order-2">
                            <div class="inline-block bg-palm-orange-100 text-palm-orange-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                                Team Excellence
                            </div>
                            <h2 class="text-4xl font-bold text-palm-green-500 mb-6">Talent Development</h2>
                            <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                                Build a high-performing workforce through comprehensive training and development programs. We harness the latent potential in your people through our creative and contextually relevant training initiatives.
                            </p>

                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Leadership Development</h3>
                                        <p class="text-palm-green-600/70">Cultivating effective leaders at all organizational levels</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Team Building Programs</h3>
                                        <p class="text-palm-green-600/70">Strengthening collaboration and team cohesion</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Skills Training Workshops</h3>
                                        <p class="text-palm-green-600/70">Practical, hands-on training for essential workplace skills</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-palm-orange-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-palm-green-500">Continuous Learning Programs</h3>
                                        <p class="text-palm-green-600/70">Creating a culture of ongoing professional development</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-palm-green-500 to-palm-green-600">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold text-white mb-6">Ready to Transform Your Organization?</h2>
                <p class="text-xl text-white/90 mb-8">
                    Let's discuss how our services can help you achieve your HR goals
                </p>
                <a href="/#contact" class="inline-block bg-white text-palm-green-500 px-8 py-4 rounded-full hover:bg-palm-cream-100 transition-all shadow-2xl text-lg font-semibold">
                    Schedule a Consultation
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-palm-green-500 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center text-sm text-white/80">
                    <p>&copy; {{ date('Y') }} Palm Human Resources Consultancy. All rights reserved.</p>
                    <p class="mt-2">If you want to grow your business, grow your people.</p>
                </div>
            </div>
        </footer>

    </body>
</html>

