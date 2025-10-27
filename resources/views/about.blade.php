<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>About Us - Palm HR Consultancy</title>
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
                        <a href="/services" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Services</a>
                        <a href="/about" class="text-palm-orange-400 font-semibold">About</a>
                        <a href="/#contact" class="text-palm-green-600 hover:text-palm-orange-400 transition-colors font-medium">Contact</a>
                        <a href="/#contact" class="bg-palm-orange-400 text-white px-6 py-2.5 rounded-full hover:bg-palm-orange-500 transition-all hover:shadow-lg">
                            Get Started
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="pt-32 pb-20 bg-gradient-to-br from-palm-cream-300 via-palm-cream-200 to-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-96 h-96 bg-palm-green-500 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-palm-orange-400 rounded-full blur-3xl"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center animate-slide-down">
                    <div class="inline-block bg-palm-green-100 text-palm-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                        Established 2008
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold text-palm-green-500 mb-6">About Palm HR Consultancy</h1>
                    <p class="text-xl text-palm-green-600/80 max-w-3xl mx-auto">
                        A wholly citizen-owned corporate consultancy and training firm dedicated to transforming organizations through people development
                    </p>
                </div>
            </div>
        </section>

        <!-- Our Story Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="animate-on-scroll">
                        <h2 class="text-4xl font-bold text-palm-green-500 mb-6">Our Story</h2>
                        <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                            Palm Human Resources Consultancy was founded in 2008 out of a pressing need to provide unique and distinctive services in training and consultancy to a wide cross-section of organisations in and around the region.
                        </p>
                        <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                            We recognized that human capital underpins any organisational growth and development. With this understanding, Palm positioned itself to become the apex of firms – both local and international – that harness the latent potential in people through various human capital development initiatives and strategies.
                        </p>
                        <p class="text-lg text-palm-green-600/80 mb-6 leading-relaxed">
                            Anchored by a team of seasoned professionals who have worked for various organisations and sectors throughout their careers, it is the intention of Palm to revolutionise the whole training play field by utilizing our creativity and tapping into indigenous knowledge systems.
                        </p>

                        <div class="grid grid-cols-2 gap-6 mt-8">
                            <div class="bg-palm-green-50 rounded-2xl p-6 border border-palm-green-100">
                                <div class="text-3xl font-bold text-palm-green-500 mb-2">15+</div>
                                <div class="text-sm text-palm-green-600/70">Years of Excellence</div>
                            </div>
                            <div class="bg-palm-orange-50 rounded-2xl p-6 border border-palm-orange-100">
                                <div class="text-3xl font-bold text-palm-orange-400 mb-2">500+</div>
                                <div class="text-sm text-palm-green-600/70">Clients Served</div>
                            </div>
                        </div>
                    </div>

                    <div class="animate-on-scroll delay-200">
                        <img src="{{ asset('logo.png') }}" alt="Palm HR" class="w-full max-w-md mx-auto">
                    </div>
                </div>
            </div>
        </section>

        <!-- Vision & Mission Section -->
        <section class="py-20 bg-gradient-to-br from-palm-green-500 to-palm-green-600 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-palm-orange-400 rounded-full blur-3xl"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 lg:p-12 border border-white/20 animate-on-scroll">
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-6">Our Vision</h2>
                        <p class="text-white/90 text-lg leading-relaxed">
                            To become the leading provider of HR and Management Consultancy, Business Training, Career Advisory Services and Research and Development to public and private enterprises and to NGOs in the region.
                        </p>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 lg:p-12 border border-white/20 animate-on-scroll delay-200">
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-6">Our Mission</h2>
                        <p class="text-white/90 text-lg leading-relaxed">
                            To inform, inspire and empower people to be their best personally and professionally.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Values Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 animate-on-scroll">
                    <h2 class="text-4xl lg:text-5xl font-bold text-palm-green-500 mb-6">Our Core Values</h2>
                    <p class="text-xl text-palm-green-600/80 max-w-3xl mx-auto">
                        The principles that guide everything we do
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-green-100 card-hover animate-on-scroll">
                        <div class="text-5xl mb-4">🎯</div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-3">Excellence</h3>
                        <p class="text-palm-green-600/70">
                            We strive for the highest quality in everything we deliver, ensuring exceptional results for our clients.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-orange-100 card-hover animate-on-scroll delay-100">
                        <div class="text-5xl mb-4">🤝</div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-3">Integrity</h3>
                        <p class="text-palm-green-600/70">
                            We operate with honesty, transparency, and ethical practices in all our professional relationships.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-green-100 card-hover animate-on-scroll delay-200">
                        <div class="text-5xl mb-4">💡</div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-3">Innovation</h3>
                        <p class="text-palm-green-600/70">
                            We embrace creativity and indigenous knowledge to deliver unique, contextually relevant solutions.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-orange-100 card-hover animate-on-scroll delay-300">
                        <div class="text-5xl mb-4">🌱</div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-3">Growth</h3>
                        <p class="text-palm-green-600/70">
                            We are committed to continuous learning and development for ourselves and our clients.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Approach Section -->
        <section class="py-20 bg-gradient-to-br from-palm-cream-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 animate-on-scroll">
                    <h2 class="text-4xl lg:text-5xl font-bold text-palm-green-500 mb-6">Our Unique Approach</h2>
                    <p class="text-xl text-palm-green-600/80 max-w-3xl mx-auto">
                        What sets us apart in the HR consultancy landscape
                    </p>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 shadow-xl border border-palm-green-100 animate-on-scroll">
                        <div class="w-12 h-12 bg-palm-green-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-palm-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Local Expertise</h3>
                        <p class="text-palm-green-600/80 leading-relaxed">
                            We understand the regional context and combine international best practices with indigenous knowledge systems for contextually relevant solutions.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-xl border border-palm-orange-100 animate-on-scroll delay-100">
                        <div class="w-12 h-12 bg-palm-orange-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-palm-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Experienced Team</h3>
                        <p class="text-palm-green-600/80 leading-relaxed">
                            Our team comprises seasoned professionals with extensive experience across various organisations and sectors, bringing diverse perspectives.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-xl border border-palm-green-100 animate-on-scroll delay-200">
                        <div class="w-12 h-12 bg-palm-green-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-palm-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-palm-green-500 mb-4">Innovative Methods</h3>
                        <p class="text-palm-green-600/80 leading-relaxed">
                            We utilize creativity and innovative training methodologies to revolutionize the training landscape and deliver transformative results.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section (Placeholder) -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 animate-on-scroll">
                    <h2 class="text-4xl lg:text-5xl font-bold text-palm-green-500 mb-6">Our Team</h2>
                    <p class="text-xl text-palm-green-600/80 max-w-3xl mx-auto">
                        Meet the seasoned professionals driving Palm HR's success
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Team member cards - placeholder design -->
                    <div class="bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-green-100 text-center card-hover animate-on-scroll">
                        <div class="w-24 h-24 bg-palm-green-200 rounded-full mx-auto mb-6"></div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-2">Leadership Team</h3>
                        <p class="text-palm-orange-400 font-semibold mb-4">Executive Management</p>
                        <p class="text-palm-green-600/70">
                            Decades of combined experience in HR management and organizational development.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-palm-orange-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-orange-100 text-center card-hover animate-on-scroll delay-100">
                        <div class="w-24 h-24 bg-palm-orange-200 rounded-full mx-auto mb-6"></div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-2">Consultancy Team</h3>
                        <p class="text-palm-orange-400 font-semibold mb-4">Senior Consultants</p>
                        <p class="text-palm-green-600/70">
                            Expert consultants with proven track records in delivering transformative HR solutions.
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-palm-green-50 to-palm-cream-100 rounded-2xl p-8 border border-palm-green-100 text-center card-hover animate-on-scroll delay-200">
                        <div class="w-24 h-24 bg-palm-green-300 rounded-full mx-auto mb-6"></div>
                        <h3 class="text-xl font-bold text-palm-green-500 mb-2">Training Team</h3>
                        <p class="text-palm-orange-400 font-semibold mb-4">Professional Trainers</p>
                        <p class="text-palm-green-600/70">
                            Skilled trainers passionate about empowering individuals and teams to excel.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-palm-green-500 to-palm-green-600">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold text-white mb-6">Partner With Us</h2>
                <p class="text-xl text-white/90 mb-8">
                    Join the hundreds of organizations that have transformed their workforce with Palm HR Consultancy
                </p>
                <a href="/#contact" class="inline-block bg-white text-palm-green-500 px-8 py-4 rounded-full hover:bg-palm-cream-100 transition-all shadow-2xl text-lg font-semibold">
                    Get in Touch Today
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

