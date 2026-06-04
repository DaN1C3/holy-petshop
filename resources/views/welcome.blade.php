<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Holy Petshop | Premium Care & Treats for Your Furry Friends</title>
    
    <!-- Vite CSS and JS assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-cream font-sans text-brand-dark overflow-x-hidden selection:bg-brand-peach/20 selection:text-brand-orange">

    <!-- 1. Header / Translucent Glassmorphic Navbar -->
    <header class="fixed top-0 left-0 right-0 z-50 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="#" class="flex items-center gap-2.5 group">
                    <div class="relative flex items-center justify-center w-11 h-11 bg-brand-orange rounded-2xl shadow-md transition-transform duration-300 group-hover:scale-105 group-hover:rotate-3">
                        <!-- Paw Icon SVG -->
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 14c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm-4.5-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm9 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm-11 5c-.83 0-1.5-.67-1.5-1.5v-1c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v1c0 .83-.67 1.5-1.5 1.5zm13 0c-.83 0-1.5-.67-1.5-1.5v-1c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v1c0 .83-.67 1.5-1.5 1.5z"/>
                        </svg>
                        <!-- Halo decoration -->
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-brand-gold rounded-full border-2 border-brand-cream flex items-center justify-center animate-pulse">
                            <span class="block w-1.5 h-1.5 bg-brand-orange rounded-full"></span>
                        </div>
                    </div>
                    <span class="font-display font-extrabold text-2xl tracking-tight bg-gradient-to-r from-brand-dark to-brand-dark-light bg-clip-text text-transparent">
                        Holy <span class="text-brand-orange">Petshop</span>
                    </span>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#home" class="text-sm font-semibold text-brand-orange transition-colors duration-200 hover:text-brand-orange">Home</a>
                    <a href="#services" class="text-sm font-medium text-brand-dark-light transition-colors duration-200 hover:text-brand-orange">Services</a>
                    <a href="#shop" class="text-sm font-medium text-brand-dark-light transition-colors duration-200 hover:text-brand-orange">Shop</a>
                    <a href="#adopt" class="text-sm font-medium text-brand-dark-light transition-colors duration-200 hover:text-brand-orange">Adoption</a>
                    <a href="#testimonials" class="text-sm font-medium text-brand-dark-light transition-colors duration-200 hover:text-brand-orange">Reviews</a>
                </nav>

                <!-- CTA and Mobile Button -->
                <div class="flex items-center gap-4">
                    <a href="#booking" class="hidden sm:inline-flex items-center justify-center px-6 py-3 bg-brand-dark hover:bg-brand-dark-light text-brand-cream text-sm font-semibold rounded-2xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                        Book Appointment
                    </a>
                    
                    <!-- Mobile Hamburger Button -->
                    <button id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu" class="md:hidden flex items-center justify-center p-2 rounded-xl text-brand-dark hover:bg-brand-dark/5 transition-colors focus:outline-none">
                        <svg id="menu-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="menu-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-brand-cream border-b border-brand-dark/5 shadow-lg">
            <div class="px-2 pt-2 pb-4 space-y-1 sm:px-3">
                <a href="#home" class="block px-4 py-3 rounded-xl text-base font-semibold text-brand-orange bg-brand-orange/5">Home</a>
                <a href="#services" class="block px-4 py-3 rounded-xl text-base font-medium text-brand-dark-light hover:bg-brand-dark/5 hover:text-brand-dark">Services</a>
                <a href="#shop" class="block px-4 py-3 rounded-xl text-base font-medium text-brand-dark-light hover:bg-brand-dark/5 hover:text-brand-dark">Shop</a>
                <a href="#adopt" class="block px-4 py-3 rounded-xl text-base font-medium text-brand-dark-light hover:bg-brand-dark/5 hover:text-brand-dark">Adoption</a>
                <a href="#testimonials" class="block px-4 py-3 rounded-xl text-base font-medium text-brand-dark-light hover:bg-brand-dark/5 hover:text-brand-dark">Reviews</a>
                <a href="#booking" class="block text-center mt-4 px-4 py-3 bg-brand-orange text-white rounded-xl text-base font-semibold shadow-sm">Book Appointment</a>
            </div>
        </div>
    </header>

    <!-- 2. Hero Section -->
    <section id="home" class="relative pt-32 pb-24 md:pt-40 md:pb-32 overflow-hidden">
        <!-- Floating shapes -->
        <div class="absolute -top-10 -left-10 w-72 h-72 bg-brand-gold/15 rounded-full filter blur-3xl"></div>
        <div class="absolute top-1/3 right-0 w-96 h-96 bg-brand-peach/10 rounded-full filter blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                <!-- Text contents -->
                <div class="lg:col-span-7 flex flex-col items-start text-left">
                    <!-- Top tag -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-brand-sage-light text-brand-sage rounded-full text-xs font-bold uppercase tracking-wider mb-6">
                        <span class="w-2 h-2 bg-brand-sage rounded-full animate-ping"></span>
                        Paw-approved Luxury Care
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-brand-dark leading-[1.1] tracking-tight mb-6">
                        Your Pet's <span class="bg-gradient-to-r from-brand-orange to-brand-peach bg-clip-text text-transparent">Holy Sanctuary</span> on Earth
                    </h1>
                    
                    <p class="text-base sm:text-lg text-brand-dark-light leading-relaxed mb-8 max-w-2xl">
                        At Holy Petshop, we offer premier veterinary medical care, professional pampering salon services, deluxe boarding facilities, and organic nutrition designed for your pet's happiness.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                        <a href="#shop" class="inline-flex items-center justify-center px-8 py-4 bg-brand-orange hover:bg-brand-peach text-white font-bold rounded-2xl shadow-lg hover:shadow-brand-orange/20 transition-all duration-300 transform hover:-translate-y-0.5 group">
                            Shop Premium Products
                            <svg class="w-5 h-5 ml-2 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="#adopt" class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-brand-gold-light border border-brand-dark/10 text-brand-dark font-bold rounded-2xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-sm">
                            Meet Adoptable Pets
                        </a>
                    </div>

                    <!-- Trust Stats -->
                    <div class="grid grid-cols-3 gap-6 sm:gap-8 mt-12 pt-8 border-t border-brand-dark/5 w-full">
                        <div>
                            <p class="text-3xl sm:text-4xl font-extrabold text-brand-dark">15k+</p>
                            <p class="text-xs sm:text-sm text-brand-dark-light font-medium mt-1">Happy Pets Served</p>
                        </div>
                        <div>
                            <p class="text-3xl sm:text-4xl font-extrabold text-brand-dark">99.8%</p>
                            <p class="text-xs sm:text-sm text-brand-dark-light font-medium mt-1">Five Star Reviews</p>
                        </div>
                        <div>
                            <p class="text-3xl sm:text-4xl font-extrabold text-brand-dark">12+</p>
                            <p class="text-xs sm:text-sm text-brand-dark-light font-medium mt-1">Expert Vet Doctors</p>
                        </div>
                    </div>
                </div>

                <!-- Hero visual elements -->
                <div class="lg:col-span-5 relative flex justify-center">
                    <div class="relative w-full max-w-[420px] aspect-square rounded-[2rem] bg-brand-gold/20 p-4 animate-float">
                        <!-- Background patterns -->
                        <div class="absolute inset-0 border-2 border-dashed border-brand-orange/30 rounded-[2rem] -rotate-3 scale-102"></div>
                        
                        <!-- Hero Image container -->
                        <div class="w-full h-full rounded-[1.7rem] overflow-hidden bg-brand-gold-light shadow-2xl relative">
                            <img src="/images/hero_pets.png" alt="Happy Cat and Dog" class="w-full h-full object-cover">
                            <!-- Overlay gradient -->
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/20 via-transparent to-transparent"></div>
                        </div>

                        <!-- Spinning badge -->
                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-brand-cream border border-brand-dark/10 rounded-full flex items-center justify-center shadow-lg animate-spin-slow">
                            <!-- Circular Text -->
                            <svg class="w-20 h-20 text-brand-dark font-bold text-[10px]" viewBox="0 0 100 100">
                                <path id="circlePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" fill="none" />
                                <text class="fill-current uppercase tracking-wider font-extrabold">
                                    <textPath href="#circlePath">
                                        • Holy Petshop • Premium Care •
                                    </textPath>
                                </text>
                            </svg>
                            <!-- Inside badge icon -->
                            <div class="absolute flex items-center justify-center">
                                🐾
                            </div>
                        </div>

                        <!-- Small info bubble -->
                        <div class="absolute -bottom-4 -left-6 bg-white/95 backdrop-blur-md px-5 py-3 rounded-2xl shadow-xl border border-brand-dark/5 flex items-center gap-3">
                            <span class="flex items-center justify-center w-8 h-8 bg-brand-sage-light text-brand-sage rounded-full text-base">🛡️</span>
                            <div>
                                <p class="text-xs text-gray-500 font-medium leading-none">Vet Certified</p>
                                <p class="text-sm font-bold text-brand-dark mt-0.5">100% Guaranteed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Perks / Mini Benefit Grid -->
    <section class="py-12 bg-white border-y border-brand-dark/5 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-4 divide-y md:divide-y-0 md:divide-x divide-brand-dark/5">
                <!-- Perk 1 -->
                <div class="flex items-center gap-4 justify-center px-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-brand-orange/10 text-brand-orange rounded-xl shrink-0">
                        🩺
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-brand-dark">Expert Vets</h4>
                        <p class="text-xs text-brand-dark-light mt-0.5">Certified medical checkups</p>
                    </div>
                </div>
                <!-- Perk 2 -->
                <div class="flex items-center gap-4 justify-center px-4 pt-6 md:pt-0">
                    <div class="flex items-center justify-center w-12 h-12 bg-brand-sage-light text-brand-sage rounded-xl shrink-0">
                        🥦
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-brand-dark">100% Organic</h4>
                        <p class="text-xs text-brand-dark-light mt-0.5">Premium healthy nutrition</p>
                    </div>
                </div>
                <!-- Perk 3 -->
                <div class="flex items-center gap-4 justify-center px-4 pt-6 md:pt-0">
                    <div class="flex items-center justify-center w-12 h-12 bg-brand-gold/20 text-brand-orange rounded-xl shrink-0">
                        🏡
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-brand-dark">Deluxe Suites</h4>
                        <p class="text-xs text-brand-dark-light mt-0.5">Cozy home-like boarding</p>
                    </div>
                </div>
                <!-- Perk 4 -->
                <div class="flex items-center gap-4 justify-center px-4 pt-6 md:pt-0">
                    <div class="flex items-center justify-center w-12 h-12 bg-brand-peach/10 text-brand-peach rounded-xl shrink-0">
                        🚚
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-brand-dark">Fast Shipping</h4>
                        <p class="text-xs text-brand-dark-light mt-0.5">On all premium pet supplies</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Services Section -->
    <section id="services" class="py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-brand-orange text-sm font-extrabold uppercase tracking-wider">What We Offer</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 mb-4">Our Holy Pet Care Services</h2>
                <p class="text-brand-dark-light text-base leading-relaxed">
                    Designed with pure compassion and scientific methodologies to ensure your companions are vibrant, fresh, and energetic.
                </p>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Service 1: Grooming -->
                <div class="group bg-white rounded-3xl p-6 shadow-sm border border-brand-dark/5 hover:shadow-xl hover:border-brand-peach/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="rounded-2xl overflow-hidden h-44 mb-6 relative bg-brand-gold-light">
                        <img src="/images/grooming_service.png" alt="Grooming Salon" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3 bg-brand-orange text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md">Best Seller</div>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Professional Grooming</h3>
                    <p class="text-brand-dark-light text-sm leading-relaxed mb-6">
                        Indulge your pets with mineral baths, styled haircuts, massage therapies, and customized herbal shampoos.
                    </p>
                    <a href="#booking" class="inline-flex items-center text-sm font-bold text-brand-orange hover:text-brand-peach transition-colors">
                        Book Appointment
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 2: Vet Clinic -->
                <div class="group bg-white rounded-3xl p-6 shadow-sm border border-brand-dark/5 hover:shadow-xl hover:border-brand-peach/10 transition-all duration-300 transform hover:-translate-y-1">
                    <!-- Icon placeholder style with custom organic color background -->
                    <div class="rounded-2xl h-44 mb-6 flex items-center justify-center bg-brand-sage-light text-5xl group-hover:scale-105 transition-transform duration-500">
                        🩺🐾
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Veterinary Clinic</h3>
                    <p class="text-brand-dark-light text-sm leading-relaxed mb-6">
                        Empathetic veterinarians conducting checkups, routine vaccinations, diagnostics, and customized treatment plans.
                    </p>
                    <a href="#booking" class="inline-flex items-center text-sm font-bold text-brand-orange hover:text-brand-peach transition-colors">
                        Book Appointment
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 3: Pet Hotel -->
                <div class="group bg-white rounded-3xl p-6 shadow-sm border border-brand-dark/5 hover:shadow-xl hover:border-brand-peach/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="rounded-2xl h-44 mb-6 flex items-center justify-center bg-brand-gold-light text-5xl group-hover:scale-105 transition-transform duration-500">
                        🏨🛌
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Deluxe Hotel Suites</h3>
                    <p class="text-brand-dark-light text-sm leading-relaxed mb-6">
                        Clean suites with temperature control, monitored CCTV access, and structured play sessions with our handlers.
                    </p>
                    <a href="#booking" class="inline-flex items-center text-sm font-bold text-brand-orange hover:text-brand-peach transition-colors">
                        Book Appointment
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Service 4: Training -->
                <div class="group bg-white rounded-3xl p-6 shadow-sm border border-brand-dark/5 hover:shadow-xl hover:border-brand-peach/10 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="rounded-2xl h-44 mb-6 flex items-center justify-center bg-brand-peach/10 text-5xl group-hover:scale-105 transition-transform duration-500">
                        🎾🎯
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Positive Training</h3>
                    <p class="text-brand-dark-light text-sm leading-relaxed mb-6">
                        Structured agility training, obedience foundations, and socialization programs using positive reinforcement.
                    </p>
                    <a href="#booking" class="inline-flex items-center text-sm font-bold text-brand-orange hover:text-brand-peach transition-colors">
                        Book Appointment
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Featured Shop Section -->
    <section id="shop" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
                <div class="max-w-xl">
                    <span class="text-brand-orange text-sm font-extrabold uppercase tracking-wider">Our Store</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 mb-4">Featured Organic Pet Supplies</h2>
                    <p class="text-brand-dark-light text-base">
                        Each item has been curated and approved by veterinarians to ensure standard digestion, safety, and endless entertainment.
                    </p>
                </div>
                <div class="mt-6 md:mt-0">
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 bg-brand-cream border border-brand-dark/10 hover:bg-brand-gold-light text-brand-dark font-bold text-sm rounded-xl transition-all duration-300">
                        View Full Shop
                    </a>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Product 1 -->
                <div class="group flex flex-col justify-between h-full bg-brand-cream-light rounded-3xl p-4 border border-brand-dark/5 hover:shadow-lg transition-all duration-300">
                    <div>
                        <div class="rounded-2xl overflow-hidden h-52 mb-4 bg-white relative">
                            <img src="/images/pet_food.png" alt="Milo's Choice dry kibble" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-2 right-2 bg-brand-sage text-white text-[9px] font-bold uppercase px-2 py-0.5 rounded">100% Organic</span>
                        </div>
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="text-brand-gold text-sm">★★★★★</span>
                            <span class="text-xs text-gray-500 font-semibold">(48)</span>
                        </div>
                        <h3 class="font-bold text-brand-dark text-base mb-1">Milo's Special Grain-free Salmon</h3>
                        <p class="text-brand-dark-light text-xs line-clamp-2 leading-relaxed">
                            Dry food enriched with ocean salmon, wild berries, and prebiotics for pristine digestion and coat luster.
                        </p>
                    </div>
                    <div class="flex items-center justify-between mt-6 pt-3 border-t border-brand-dark/5">
                        <span class="text-lg font-extrabold text-brand-dark">$28.90</span>
                        <button class="add-to-cart-btn bg-brand-dark hover:bg-brand-orange text-brand-cream p-2.5 rounded-xl transition-colors duration-300 focus:outline-none" data-product-name="Milo's Special Grain-free Salmon">
                            <!-- Shopping cart SVG -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="group flex flex-col justify-between h-full bg-brand-cream-light rounded-3xl p-4 border border-brand-dark/5 hover:shadow-lg transition-all duration-300">
                    <div>
                        <div class="rounded-2xl h-52 mb-4 flex items-center justify-center bg-white text-5xl">
                            🪶🔔
                        </div>
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="text-brand-gold text-sm">★★★★★</span>
                            <span class="text-xs text-gray-500 font-semibold">(32)</span>
                        </div>
                        <h3 class="font-bold text-brand-dark text-base mb-1">Interactive Feather Wand</h3>
                        <p class="text-brand-dark-light text-xs line-clamp-2 leading-relaxed">
                            Crafted with organic wooden rods, real bird feathers, and natural catnip bells to satisfy play instincts.
                        </p>
                    </div>
                    <div class="flex items-center justify-between mt-6 pt-3 border-t border-brand-dark/5">
                        <span class="text-lg font-extrabold text-brand-dark">$12.50</span>
                        <button class="add-to-cart-btn bg-brand-dark hover:bg-brand-orange text-brand-cream p-2.5 rounded-xl transition-colors duration-300 focus:outline-none" data-product-name="Interactive Feather Wand">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="group flex flex-col justify-between h-full bg-brand-cream-light rounded-3xl p-4 border border-brand-dark/5 hover:shadow-lg transition-all duration-300">
                    <div>
                        <div class="rounded-2xl h-52 mb-4 flex items-center justify-center bg-white text-5xl">
                            🛏️💤
                        </div>
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="text-brand-gold text-sm">★★★★☆</span>
                            <span class="text-xs text-gray-500 font-semibold">(76)</span>
                        </div>
                        <h3 class="font-bold text-brand-dark text-base mb-1">Cloud9 Orthopedic Bed</h3>
                        <p class="text-brand-dark-light text-xs line-clamp-2 leading-relaxed">
                            High-density orthopedic memory foam with cooling gel layer and removable machine-washable cotton cover.
                        </p>
                    </div>
                    <div class="flex items-center justify-between mt-6 pt-3 border-t border-brand-dark/5">
                        <span class="text-lg font-extrabold text-brand-dark">$55.00</span>
                        <button class="add-to-cart-btn bg-brand-dark hover:bg-brand-orange text-brand-cream p-2.5 rounded-xl transition-colors duration-300 focus:outline-none" data-product-name="Cloud9 Orthopedic Bed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="group flex flex-col justify-between h-full bg-brand-cream-light rounded-3xl p-4 border border-brand-dark/5 hover:shadow-lg transition-all duration-300">
                    <div>
                        <div class="rounded-2xl h-52 mb-4 flex items-center justify-center bg-white text-5xl">
                            🎗️🏷️
                        </div>
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="text-brand-gold text-sm">★★★★★</span>
                            <span class="text-xs text-gray-500 font-semibold">(24)</span>
                        </div>
                        <h3 class="font-bold text-brand-dark text-base mb-1">Rustic Leather Stitch Collar</h3>
                        <p class="text-brand-dark-light text-xs line-clamp-2 leading-relaxed">
                            Handcrafted using eco-friendly tanned leather with sturdy brass metal buckles and custom name tag option.
                        </p>
                    </div>
                    <div class="flex items-center justify-between mt-6 pt-3 border-t border-brand-dark/5">
                        <span class="text-lg font-extrabold text-brand-dark">$18.99</span>
                        <button class="add-to-cart-btn bg-brand-dark hover:bg-brand-orange text-brand-cream p-2.5 rounded-xl transition-colors duration-300 focus:outline-none" data-product-name="Rustic Leather Stitch Collar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Adoption Section -->
    <section id="adopt" class="py-24 relative overflow-hidden">
        <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-brand-sage-light/20 rounded-full filter blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-brand-orange text-sm font-extrabold uppercase tracking-wider">Adopt a Life</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 mb-4">Angels Awaiting a Caring Home</h2>
                <p class="text-brand-dark-light text-base leading-relaxed">
                    By adopting, you give a second chance to a pure soul waiting for warmth, family cuddles, and healthy running grounds.
                </p>
            </div>

            <!-- Pet grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Pet 1 -->
                <div class="group bg-white rounded-3xl overflow-hidden shadow-sm border border-brand-dark/5 hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden relative bg-brand-gold-light">
                            <img src="/images/adoption_milo.png" alt="Milo adoption" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 left-4 bg-brand-orange text-white text-xs font-bold px-3 py-1 rounded-full">Golden Retriever</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-2xl font-bold text-brand-dark">Milo</h3>
                                <span class="bg-brand-sage-light text-brand-sage text-xs font-semibold px-2.5 py-0.5 rounded-full">3 Months</span>
                            </div>
                            <p class="text-brand-dark-light text-sm leading-relaxed">
                                Extremely playful, friendly with children, fully vaccinated, and loves taking long afternoon naps in the sun.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <button class="open-adopt-modal w-full inline-flex items-center justify-center px-6 py-3 bg-brand-dark hover:bg-brand-orange text-brand-cream hover:text-white font-bold text-sm rounded-xl transition-all duration-300" data-pet-id="milo">
                            Meet Milo 🐾
                        </button>
                    </div>
                </div>

                <!-- Pet 2 -->
                <div class="group bg-white rounded-3xl overflow-hidden shadow-sm border border-brand-dark/5 hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden relative bg-brand-gold-light">
                            <img src="/images/hero_pets.png" alt="Luna adoption" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 left-4 bg-brand-orange text-white text-xs font-bold px-3 py-1 rounded-full">Calico Kitten</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-2xl font-bold text-brand-dark">Luna</h3>
                                <span class="bg-brand-sage-light text-brand-sage text-xs font-semibold px-2.5 py-0.5 rounded-full">2 Months</span>
                            </div>
                            <p class="text-brand-dark-light text-sm leading-relaxed">
                                Gentle, curious, house-trained calico kitten seeking a quiet apartment with plenty of window sill spots to sit in.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <button class="open-adopt-modal w-full inline-flex items-center justify-center px-6 py-3 bg-brand-dark hover:bg-brand-orange text-brand-cream hover:text-white font-bold text-sm rounded-xl transition-all duration-300" data-pet-id="luna">
                            Meet Luna 🐾
                        </button>
                    </div>
                </div>

                <!-- Pet 3 -->
                <div class="group bg-white rounded-3xl overflow-hidden shadow-sm border border-brand-dark/5 hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden relative bg-brand-gold-light">
                            <img src="/images/grooming_service.png" alt="Rocky adoption" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 left-4 bg-brand-orange text-white text-xs font-bold px-3 py-1 rounded-full">Border Collie</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-2xl font-bold text-brand-dark">Rocky</h3>
                                <span class="bg-brand-sage-light text-brand-sage text-xs font-semibold px-2.5 py-0.5 rounded-full">1 Year</span>
                            </div>
                            <p class="text-brand-dark-light text-sm leading-relaxed">
                                Intelligent, obedient, knows hand signals and sits on command. Perfect for outdoor-loving active families.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <button class="open-adopt-modal w-full inline-flex items-center justify-center px-6 py-3 bg-brand-dark hover:bg-brand-orange text-brand-cream hover:text-white font-bold text-sm rounded-xl transition-all duration-300" data-pet-id="rocky">
                            Meet Rocky 🐾
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Testimonials Grid Section -->
    <section id="testimonials" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-brand-orange text-sm font-extrabold uppercase tracking-wider">Happy Club</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 mb-4">Heartfelt Words from Pet Parents</h2>
                <p class="text-brand-dark-light text-base">
                    Read the verified reviews of our clients who trust us with their beloved dog and cat companions.
                </p>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-brand-cream-light p-8 rounded-3xl border border-brand-dark/5 shadow-sm relative flex flex-col justify-between">
                    <div>
                        <!-- Quote Icon -->
                        <div class="text-5xl text-brand-peach/20 font-serif leading-none absolute top-4 left-4 font-extrabold">“</div>
                        <div class="flex items-center gap-1 text-brand-gold text-sm mb-4 relative z-10">★★★★★</div>
                        <p class="text-brand-dark-light text-sm italic leading-relaxed mb-6 relative z-10">
                            "The grooming salon at Holy Petshop is exceptional! My Samoyed, Snowy, came out smelling like lavender and looking like a fluffy cloud. The organic shampoo did wonders for her skin."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 border-t border-brand-dark/5 pt-4">
                        <div class="w-11 h-11 bg-brand-peach text-white flex items-center justify-center rounded-full font-bold text-sm">
                            SD
                        </div>
                        <div>
                            <h4 class="font-bold text-brand-dark text-sm leading-none">Sarah Davids</h4>
                            <span class="text-xs text-gray-500 font-medium"> Snowy's Parent</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-brand-cream-light p-8 rounded-3xl border border-brand-dark/5 shadow-sm relative flex flex-col justify-between">
                    <div>
                        <div class="text-5xl text-brand-peach/20 font-serif leading-none absolute top-4 left-4 font-extrabold">“</div>
                        <div class="flex items-center gap-1 text-brand-gold text-sm mb-4 relative z-10">★★★★★</div>
                        <p class="text-brand-dark-light text-sm italic leading-relaxed mb-6 relative z-10">
                            "The veterinary checkup was so stress-free. Usually, my cat, Oliver, hides under cabinets, but the doctors here knew exactly how to handle and soothe him. Truly a holy sanctuary for pets."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 border-t border-brand-dark/5 pt-4">
                        <div class="w-11 h-11 bg-brand-sage text-white flex items-center justify-center rounded-full font-bold text-sm">
                            JW
                        </div>
                        <div>
                            <h4 class="font-bold text-brand-dark text-sm leading-none">Jason Wong</h4>
                            <span class="text-xs text-gray-500 font-medium"> Oliver's Parent</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-brand-cream-light p-8 rounded-3xl border border-brand-dark/5 shadow-sm relative flex flex-col justify-between">
                    <div>
                        <div class="text-5xl text-brand-peach/20 font-serif leading-none absolute top-4 left-4 font-extrabold">“</div>
                        <div class="flex items-center gap-1 text-brand-gold text-sm mb-4 relative z-10">★★★★★</div>
                        <p class="text-brand-dark-light text-sm italic leading-relaxed mb-6 relative z-10">
                            "We adopted Milo last month through their portal, and the experience was amazing. The staff provided all vet records, a starter pack of organic kibbles, and helpful transition training advice."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 border-t border-brand-dark/5 pt-4">
                        <div class="w-11 h-11 bg-brand-gold text-white flex items-center justify-center rounded-full font-bold text-sm">
                            ET
                        </div>
                        <div>
                            <h4 class="font-bold text-brand-dark text-sm leading-none">Emily Taylor</h4>
                            <span class="text-xs text-gray-500 font-medium"> Milo's Parent</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Interactive Appointment Booking Section -->
    <section id="booking" class="py-24 relative overflow-hidden">
        <div class="absolute top-1/2 left-0 w-80 h-80 bg-brand-orange/10 rounded-full filter blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-[2.5rem] border border-brand-dark/5 shadow-xl overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <!-- Left Promo -->
                    <div class="lg:col-span-5 bg-brand-dark p-8 sm:p-12 text-brand-cream flex flex-col justify-between">
                        <div>
                            <span class="text-brand-gold text-xs font-bold uppercase tracking-wider">Instant Booking</span>
                            <h3 class="text-3xl font-bold text-brand-cream-light mt-3 mb-6 font-display">Schedule Your Pet's Salon or Vet Checkup</h3>
                            <p class="text-brand-cream-light/70 text-sm leading-relaxed mb-8">
                                Fill in details to book an appointment with our expert groomers or certified veterinary doctors. We will send a confirmation details on your phone and email.
                            </p>
                        </div>
                        <div class="space-y-4 pt-6 border-t border-white/10">
                            <div class="flex items-center gap-3">
                                <span class="text-brand-gold text-lg">📞</span>
                                <span class="text-sm font-semibold text-brand-cream-light">+1 (234) 567-89-10</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-brand-gold text-lg">📍</span>
                                <span class="text-sm text-brand-cream-light/80">77 Holy Street, Pet Care Valley</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-brand-gold text-lg">⏰</span>
                                <span class="text-sm text-brand-cream-light/80">Mon - Sun: 08.00 AM - 09.00 PM</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Booking Form -->
                    <div class="lg:col-span-7 p-8 sm:p-12">
                        <form id="booking-form" class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-extrabold uppercase text-brand-dark tracking-wider mb-2">Pet Name</label>
                                    <input type="text" id="booking-pet-name" placeholder="E.g. Snowy, Luna" required 
                                        class="w-full px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark placeholder-brand-dark/40">
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold uppercase text-brand-dark tracking-wider mb-2">Pet Type</label>
                                    <select required 
                                        class="w-full px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark">
                                        <option value="dog">Dog 🐕</option>
                                        <option value="cat">Cat 🐈</option>
                                        <option value="other">Other Pet 🐾</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-extrabold uppercase text-brand-dark tracking-wider mb-2">Select Service</label>
                                    <select id="booking-service" required 
                                        class="w-full px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark">
                                        <option value="Grooming Salon">Professional Grooming Salon</option>
                                        <option value="Veterinary Clinic">Certified Vet Checkup</option>
                                        <option value="Hotel Suites">Deluxe Pet Hotel Suites</option>
                                        <option value="Positive Training">Positive Agility Training</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold uppercase text-brand-dark tracking-wider mb-2">Choose Date</label>
                                    <input type="date" id="booking-date" required 
                                        class="w-full px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-extrabold uppercase text-brand-dark tracking-wider mb-2">Your Name</label>
                                    <input type="text" placeholder="E.g. Sarah Davids" required 
                                        class="w-full px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark placeholder-brand-dark/40">
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold uppercase text-brand-dark tracking-wider mb-2">Phone Number</label>
                                    <input type="tel" placeholder="E.g. +1 234 567 89" required 
                                        class="w-full px-4 py-3 bg-brand-cream border border-brand-dark/10 rounded-xl text-sm focus:outline-none focus:border-brand-peach text-brand-dark placeholder-brand-dark/40">
                                </div>
                            </div>

                            <div>
                                <button type="submit" 
                                    class="w-full py-4 bg-brand-orange hover:bg-brand-peach text-white text-sm font-bold rounded-2xl shadow-lg hover:shadow-brand-orange/20 transition-all duration-300 transform hover:-translate-y-0.5">
                                    Book Appointment Now
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Newsletter & Club signup -->
    <section class="py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-brand-peach to-brand-gold rounded-[2.5rem] p-8 sm:p-16 text-center text-brand-dark relative overflow-hidden shadow-lg">
                <!-- Background decoration -->
                <div class="absolute inset-0 bg-white/10 opacity-30 border border-white/20 rounded-[2.5rem]"></div>
                
                <h3 class="text-3xl sm:text-4xl font-extrabold mb-4 font-display relative z-10">Join the Holy Pet Club🐾</h3>
                <p class="text-brand-dark-light/90 text-sm sm:text-base max-w-xl mx-auto mb-8 relative z-10">
                    Get <strong>10% off</strong> on your first veterinary checkup or grooming salon visit. Plus receive weekly care guides and puppy training resources.
                </p>
                <form id="newsletter-form" class="max-w-md mx-auto flex flex-col sm:flex-row gap-3 relative z-10">
                    <input type="email" placeholder="Enter your email address" required 
                        class="flex-grow px-5 py-4 bg-white border-none rounded-2xl text-sm focus:outline-none text-brand-dark placeholder-brand-dark/40 shadow-sm">
                    <button type="submit" 
                        class="px-8 py-4 bg-brand-dark hover:bg-brand-dark-light text-brand-cream font-bold rounded-2xl shadow-md transition-all duration-300 transform hover:-translate-y-0.5 text-sm">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- 10. Footer Section -->
    <footer class="bg-brand-dark text-brand-cream/80 py-16 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-12 border-b border-white/10">
                <!-- Brand details -->
                <div class="md:col-span-5">
                    <a href="#" class="flex items-center gap-2.5 mb-6 group">
                        <div class="flex items-center justify-center w-9 h-9 bg-brand-orange rounded-xl">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 14c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm-4.5-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm9 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm-11 5c-.83 0-1.5-.67-1.5-1.5v-1c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v1c0 .83-.67 1.5-1.5 1.5zm13 0c-.83 0-1.5-.67-1.5-1.5v-1c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v1c0 .83-.67 1.5-1.5 1.5z"/>
                            </svg>
                        </div>
                        <span class="font-display font-extrabold text-xl tracking-tight text-brand-cream-light">
                            Holy <span class="text-brand-orange">Petshop</span>
                        </span>
                    </a>
                    <p class="text-sm text-brand-cream/60 leading-relaxed mb-6 max-w-sm">
                        A premium medical, dental, grooming, and luxury boarding sanctuary for domestic dogs and cats. Approved and backed by verified veterinary professionals.
                    </p>
                    <!-- Social icons -->
                    <div class="flex gap-4">
                        <a href="#" class="w-9 h-9 bg-white/5 hover:bg-brand-orange text-brand-cream hover:text-white rounded-full flex items-center justify-center transition-colors">📘</a>
                        <a href="#" class="w-9 h-9 bg-white/5 hover:bg-brand-orange text-brand-cream hover:text-white rounded-full flex items-center justify-center transition-colors">📸</a>
                        <a href="#" class="w-9 h-9 bg-white/5 hover:bg-brand-orange text-brand-cream hover:text-white rounded-full flex items-center justify-center transition-colors">🐤</a>
                        <a href="#" class="w-9 h-9 bg-white/5 hover:bg-brand-orange text-brand-cream hover:text-white rounded-full flex items-center justify-center transition-colors">📺</a>
                    </div>
                </div>

                <!-- Quick links -->
                <div class="md:col-span-3">
                    <h4 class="font-display font-extrabold text-brand-cream-light text-base mb-6">Our Services</h4>
                    <ul class="space-y-3.5 text-sm">
                        <li><a href="#services" class="hover:text-brand-orange transition-colors">Premium Grooming</a></li>
                        <li><a href="#services" class="hover:text-brand-orange transition-colors">Veterinary Diagnostics</a></li>
                        <li><a href="#services" class="hover:text-brand-orange transition-colors">Deluxe Boarding Suites</a></li>
                        <li><a href="#services" class="hover:text-brand-orange transition-colors">Behavioral Training</a></li>
                    </ul>
                </div>

                <!-- Navigation -->
                <div class="md:col-span-2">
                    <h4 class="font-display font-extrabold text-brand-cream-light text-base mb-6">Useful Links</h4>
                    <ul class="space-y-3.5 text-sm">
                        <li><a href="#home" class="hover:text-brand-orange transition-colors">About Us</a></li>
                        <li><a href="#shop" class="hover:text-brand-orange transition-colors">Featured Shop</a></li>
                        <li><a href="#adopt" class="hover:text-brand-orange transition-colors">Adoption Center</a></li>
                        <li><a href="#testimonials" class="hover:text-brand-orange transition-colors">Reviews Panel</a></li>
                    </ul>
                </div>

                <!-- Legal details -->
                <div class="md:col-span-2">
                    <h4 class="font-display font-extrabold text-brand-cream-light text-base mb-6">Support</h4>
                    <ul class="space-y-3.5 text-sm">
                        <li><a href="#" class="hover:text-brand-orange transition-colors">Help & FAQs</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition-colors">Care Policies</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition-colors">Contact Support</a></li>
                    </ul>
                </div>
            </div>

            <!-- Trademark details -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mt-12 text-xs text-brand-cream/40">
                <p>&copy; 2026 Holy Petshop Inc. All rights reserved.</p>
                <div class="flex gap-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-brand-orange">Privacy Policy</a>
                    <a href="#" class="hover:text-brand-orange">Terms of Service</a>
                    <a href="#" class="hover:text-brand-orange">Cookie Settings</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- 11. Adopt-a-Pet Modal Structure -->
    <div id="adoption-modal" class="fixed inset-0 z-50 bg-brand-dark/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-[2rem] w-full max-w-4xl p-6 sm:p-10 shadow-2xl relative animate-float/none transition-all duration-300 border border-brand-dark/5">
            <!-- Close button -->
            <button id="close-modal-btn" class="absolute top-4 right-4 p-2 bg-brand-cream hover:bg-brand-peach/10 text-brand-dark hover:text-brand-orange rounded-full transition-colors focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <!-- Modal Contents (Dynamically Populated) -->
            <div id="modal-card-content">
                <!-- Populated via Javascript -->
            </div>
        </div>
    </div>

    <!-- 12. Toast Notification Overlay Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3">
        <!-- Toast elements dynamically generated via javascript -->
    </div>

</body>
</html>
