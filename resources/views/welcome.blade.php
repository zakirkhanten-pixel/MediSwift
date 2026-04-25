<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediSwift - Online Medicine Search & Ordering</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f9fa] font-sans text-[#2c3e50]">
    <!-- Navigation -->
    <nav class="glass-nav fixed w-full z-50 py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-[#0066CC] flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
                MediSwift
            </a>
            
            <div class="hidden md:flex items-center gap-8 font-medium">
                <a href="#" class="hover:text-[#0066CC] transition">Search</a>
                <a href="#" class="hover:text-[#0066CC] transition">Pharmacies</a>
                <a href="#" class="hover:text-[#0066CC] transition">About</a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-medical">Dashboard</a>
                @else
                    <div class="flex gap-4">
                        <a href="{{ route('login') }}" class="px-6 py-2 rounded-lg hover:bg-gray-100 transition">Login</a>
                        <a href="{{ route('register') }}" class="btn-medical">Sign Up</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div class="text-left animate-in slide-in-from-left duration-1000">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 text-blue-600 font-bold text-xs uppercase tracking-widest mb-6">
                    <span class="flex h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Now Serving 50+ Cities
                </div>
                <h1 class="text-6xl md:text-7xl font-extrabold mb-8 leading-tight">
                    Premium <span class="text-blue-600">Healthcare</span> <br>at your doorstep.
                </h1>
                <p class="text-xl text-slate-500 mb-10 max-w-lg leading-relaxed">
                    MediSwift is Pakistan's most trusted medicine delivery platform. Real-time inventory from 1000+ pharmacies.
                </p>
                
                <div class="max-w-xl relative">
                    <div class="search-bar-container flex items-center gap-2 p-2">
                        <div class="flex-1 flex items-center gap-3 px-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" id="main-search" placeholder="Search Panadol, Augmentin..." class="w-full text-lg focus:outline-none text-slate-700 bg-transparent py-3">
                        </div>
                        <button class="btn-medical" onclick="window.location.href='/search?q=' + document.getElementById('main-search').value">
                            Search Now
                        </button>
                    </div>
                    
                    <!-- Search Suggestions Dropdown -->
                    <div id="search-suggestions" class="absolute w-full mt-3 bg-white rounded-3xl shadow-2xl z-50 overflow-hidden hidden border border-slate-100">
                        <!-- Results will be injected here -->
                    </div>
                </div>
            </div>
            <div class="hidden md:block relative animate-in zoom-in duration-1000">
                <div class="relative z-10">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/online-medicine-order-illustration-download-in-svg-png-gif-formats--pills-app-pharmacy-store-shopping-pack-healthcare-medical-illustrations-3343940.png" alt="Medical Illustration" class="w-full drop-shadow-3xl">
                </div>
                <div class="absolute -bottom-10 -left-10 bg-white p-6 rounded-3xl shadow-premium animate-bounce">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 p-3 rounded-2xl text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">15 Min Delivery</div>
                            <div class="text-xs text-slate-400">Guaranteed Speed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            const searchInput = document.getElementById('main-search');
            const suggestionsBox = document.getElementById('search-suggestions');
            let timeout = null;
            searchInput.addEventListener('input', function() {
                clearTimeout(timeout);
                const q = this.value;
                if (q.length < 2) { suggestionsBox.classList.add('hidden'); return; }
                timeout = setTimeout(() => {
                    fetch(`/api/search?q=${q}`).then(r => r.json()).then(data => {
                        if (data.length > 0) {
                            let html = '';
                            data.forEach(item => {
                                html += `<a href="/search?q=${item.name}" class="flex items-center gap-4 p-4 hover:bg-blue-50 transition border-b border-slate-50 last:border-0">
                                    <div class="bg-blue-50 p-2 rounded-xl text-blue-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg></div>
                                    <div class="text-left"><div class="font-bold text-slate-800">${item.name}</div><div class="text-xs text-slate-500">${item.generic_name} • ${item.dosage_form}</div></div></a>`;
                            });
                            suggestionsBox.innerHTML = html;
                            suggestionsBox.classList.remove('hidden');
                        } else { suggestionsBox.classList.add('hidden'); }
                    });
                }, 300);
            });
            searchInput.addEventListener('keydown', function(e) { if (e.key === 'Enter') window.location.href = '/search?q=' + this.value; });
            document.addEventListener('click', (e) => { if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) suggestionsBox.classList.add('hidden'); });
        </script>
    </section>

    <!-- Featured Medicines -->
    <section class="py-24 container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
            <div>
                <h2 class="section-title mb-4">Daily Essentials</h2>
                <p class="section-subtitle">Top rated medicines and healthcare products.</p>
            </div>
            <a href="{{ route('search.results') }}" class="btn-medical-outline">Explore All &rarr;</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @php
                $featuredMedicines = \App\Models\Medicine::whereNotNull('image')->limit(4)->get();
            @endphp
            @foreach($featuredMedicines as $med)
                <div class="product-card group">
                    <div class="product-image-container mb-6 relative">
                        <img src="{{ filter_var($med->image, FILTER_VALIDATE_URL) ? $med->image : asset('storage/' . $med->image) }}" alt="{{ $med->name }}">
                        <div class="absolute top-4 right-4">
                            <span class="bg-white/80 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold text-blue-600 shadow-sm border border-white/50">
                                {{ strtoupper($med->dosage_form) }}
                            </span>
                        </div>
                    </div>
                    <div class="px-2">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <div class="text-[10px] text-blue-500 font-bold uppercase tracking-wider mb-1">{{ $med->category->name }}</div>
                                <h3 class="font-bold text-xl text-slate-800 group-hover:text-blue-600 transition truncate w-40">{{ $med->name }}</h3>
                            </div>
                            <div class="text-right">
                                <div class="font-black text-slate-900">Rs. {{ number_format(rand(100, 2000)) }}</div>
                            </div>
                        </div>
                        <p class="text-slate-400 text-sm mb-6 line-clamp-1 font-medium">{{ $med->generic_name }}</p>
                        <a href="{{ route('medicines.show', $med->id) }}" class="w-full py-4 bg-slate-50 text-slate-900 rounded-2xl font-bold flex items-center justify-center gap-2 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                            Add to Cart
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Categories -->
    <section class="py-20 bg-[#f1f5f9]">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4 section-title mx-auto">Health Categories</h2>
                <p class="text-gray-500">Explore our wide range of medical solutions.</p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4">
                @php
                    $allCategories = \App\Models\Category::where('status', 'active')->get();
                @endphp
                @foreach($allCategories as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}" class="category-pill shadow-sm">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="bg-white py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4">How it Works</h2>
                <div class="w-20 h-1 bg-[#0066CC] mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12 text-center">
                <div>
                    <div class="text-4xl font-bold text-gray-200 mb-4">01</div>
                    <h3 class="text-xl font-bold mb-3">Search Medicine</h3>
                    <p class="text-gray-500">Find the medicine you need and check real-time availability in nearby pharmacies.</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-gray-200 mb-4">02</div>
                    <h3 class="text-xl font-bold mb-3">Upload Prescription</h3>
                    <p class="text-gray-500">Securely upload your doctor's prescription for verification by pharmacy staff.</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-gray-200 mb-4">03</div>
                    <h3 class="text-xl font-bold mb-3">Get Delivered</h3>
                    <p class="text-gray-500">Place your order and track it in real-time until it reaches your doorstep.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6 grid md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <a href="/" class="text-2xl font-bold text-blue-400 mb-4 inline-block">MediSwift</a>
                <p class="text-gray-400 max-w-xs mb-6">
                    Professional full-stack medicine search and ordering system for modern healthcare.
                </p>
                <div class="flex gap-4">
                    <!-- Social icons placeholders -->
                </div>
            </div>
            <div>
                <h4 class="font-bold mb-4">Quick Links</h4>
                <ul class="text-gray-400 space-y-2">
                    <li><a href="#" class="hover:text-white">Home</a></li>
                    <li><a href="#" class="hover:text-white">Search</a></li>
                    <li><a href="#" class="hover:text-white">Pharmacies</a></li>
                    <li><a href="#" class="hover:text-white">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-4">Support</h4>
                <ul class="text-gray-400 space-y-2">
                    <li><a href="#" class="hover:text-white">Help Center</a></li>
                    <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="container mx-auto px-6 border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} MediSwift. All rights reserved.
        </div>
    </footer>
</body>
</html>
