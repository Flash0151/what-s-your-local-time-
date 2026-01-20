<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" 
      x-init="$watch('darkMode', val => { 
          localStorage.setItem('darkMode', val);
          if (val) document.documentElement.classList.add('dark');
          else document.documentElement.classList.remove('dark');
      })"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="q6vhzzbYKut63vBSu3iIqvzzvop2wlU5GGvcjDxt0Js" />
    <title>What's your local time? — Simple Timezone Sharing</title>
    <!-- SVG Favicon/Logo -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%232563eb%22 stroke-width=%223%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><circle cx=%2212%22 cy=%2212%22 r=%2210%22></circle><polyline points=%2212 6 12 12 16 14%22></polyline></svg>">
    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6513942264663434"
      crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Modern Flatpickr Custom Styling (Matching Screenshot) */
        .flatpickr-calendar {
            background: #ffffff !important;
            border-radius: 1.5rem !important;
            border: none !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
            width: 320px !important;
            overflow: hidden !important;
        }
        .flatpickr-months {
            background: #3b82f6 !important;
            padding: 1rem 0 !important;
            height: 70px !important;
            display: flex !important;
            align-items: center !important;
        }
        .flatpickr-month {
            color: white !important;
            fill: white !important;
            height: 40px !important;
        }
        .flatpickr-current-month {
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            left: 0 !important;
            font-size: 1.25rem !important;
            font-weight: 800 !important;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months {
            font-weight: 800 !important;
            color: white !important;
            padding: 0.5rem !important;
        }
        .numInputWrapper input.cur-year {
            font-weight: 800 !important;
            color: white !important;
        }
        .flatpickr-prev-month, .flatpickr-next-month {
            padding: 1.5rem !important;
            color: rgba(255, 255, 255, 0.8) !important;
            fill: rgba(255, 255, 255, 0.8) !important;
        }
        .flatpickr-prev-month:hover, .flatpickr-next-month:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1) !important;
        }
        .flatpickr-weekdays {
            background: #60a5fa !important;
            padding: 0.5rem 0 !important;
            height: 35px !important;
            display: flex !important;
            align-items: center !important;
        }
        span.flatpickr-weekday {
            color: white !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
        }
        .flatpickr-days {
            width: 100% !important;
            padding: 1rem 0.5rem !important;
        }
        .flatpickr-day {
            border-radius: 12px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            border: 1px solid transparent !important;
            max-width: 40px !important;
            height: 40px !important;
            line-height: 38px !important;
            margin: 2px !important;
        }
        .flatpickr-day.today {
            border-color: #e2e8f0 !important;
            color: #3b82f6 !important;
        }
        .flatpickr-day.selected, .flatpickr-day.selected:hover {
            background: #3b82f6 !important;
            border-color: #3b82f6 !important;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3) !important;
        }
        .flatpickr-day:hover {
            background: #f8fafc !important;
            border-color: #f1f5f9 !important;
        }
        .flatpickr-day.nextMonthDay, .flatpickr-day.prevMonthDay {
            color: #cbd5e1 !important;
        }

        /* Dark Mode Fixes */
        .dark .flatpickr-calendar {
            background: #0f172a !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
        }
        .dark .flatpickr-day { color: #94a3b8 !important; }
        .dark .flatpickr-day:hover { background: #1e293b !important; }
        .dark .flatpickr-day.today { border-color: #334155 !important; }
        .dark .flatpickr-day.nextMonthDay, .dark .flatpickr-day.prevMonthDay { color: #334155 !important; }

        @keyframes rotate-hour {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes rotate-minute {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-hour {
            animation: rotate-hour 96s linear infinite;
            transform-origin: center;
        }
        .animate-minute {
            animation: rotate-minute 16s linear infinite;
            transform-origin: center;
        }
    </style>
</head>
<body class="bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 selection:bg-blue-100 dark:selection:bg-blue-900 selection:text-blue-700 dark:selection:text-blue-200 transition-colors duration-300">
    <!-- Background Glow -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-blue-50/50 dark:bg-blue-900/10 blur-[120px] rounded-full"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-indigo-50/50 dark:bg-indigo-900/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false }">
        <header class="py-6 border-b border-slate-50 dark:border-slate-900 backdrop-blur-sm sticky top-0 z-50">
            <div class="container mx-auto px-6 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex flex-col group">
                    <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.3em] leading-none mb-1">What's your</span>
                    <div class="flex items-center text-xl font-black text-slate-900 dark:text-white tracking-tighter leading-none">
                        <span>L</span>
                        <span class="mx-0.5 text-blue-600 dark:text-blue-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="12" x2="12" y2="7" class="animate-minute"></line>
                                <line x1="12" y1="12" x2="15" y2="12" class="animate-hour"></line>
                            </svg>
                        </span>
                        <span>CAL TIME</span>
                        <span class="ml-1 text-blue-600 dark:text-blue-400 inline-flex">
                            <svg class="w-4 h-6" viewBox="0 0 24 32" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 26v.01M12 4c5 0 8 3 8 7 0 5-8 7-8 12" />
                            </svg>
                        </span>
                    </div>
                </a>
                
                <div class="flex items-center gap-6">
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="{{ route('home') }}" class="text-sm font-medium {{ Request::routeIs('home') ? 'text-blue-600 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }} hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
                        <a href="{{ route('about') }}" class="text-sm font-medium {{ Request::routeIs('about') ? 'text-blue-600 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }} hover:text-blue-600 dark:hover:text-blue-400 transition-colors">About</a>
                        <a href="{{ route('how-it-works') }}" class="text-sm font-medium {{ Request::routeIs('how-it-works') ? 'text-blue-600 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }} hover:text-blue-600 dark:hover:text-blue-400 transition-colors">How it works</a>
                        <a href="{{ route('privacy') }}" class="text-sm font-medium {{ Request::routeIs('privacy') ? 'text-blue-600 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }} hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Privacy Policy</a>
                        <a href="{{ route('report.show') }}" class="text-sm font-medium {{ Request::routeIs('report.show') ? 'text-blue-600 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }} hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Report Problem</a>
                    </nav>

                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" 
                            type="button"
                            role="switch"
                            :aria-checked="darkMode"
                            aria-label="Toggle dark mode"
                            class="p-2 rounded-xl bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-300 border border-slate-200 dark:border-slate-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-950">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m3.343-5.657l-.707.707m12.728 12.728l-.707.707M6.343 17.657l-.707-.707M17.657 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </button>

                    <button class="md:hidden p-2 text-slate-600 dark:text-slate-400" @click="mobileMenuOpen = !mobileMenuOpen">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="md:hidden absolute top-full left-0 right-0 bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 p-6 space-y-4 shadow-xl">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="block text-base font-bold {{ Request::routeIs('home') ? 'text-blue-600' : 'text-slate-600 dark:text-slate-400' }} hover:text-blue-600 transition-colors">Home</a>
                <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="block text-base font-bold {{ Request::routeIs('about') ? 'text-blue-600' : 'text-slate-600 dark:text-slate-400' }} hover:text-blue-600 transition-colors">About</a>
                <a href="{{ route('how-it-works') }}" @click="mobileMenuOpen = false" class="block text-base font-bold {{ Request::routeIs('how-it-works') ? 'text-blue-600' : 'text-slate-600 dark:text-slate-400' }} hover:text-blue-600 transition-colors">How it works</a>
                <a href="{{ route('privacy') }}" @click="mobileMenuOpen = false" class="block text-base font-bold {{ Request::routeIs('privacy') ? 'text-blue-600' : 'text-slate-600 dark:text-slate-400' }} hover:text-blue-600 transition-colors">Privacy Policy</a>
                <a href="{{ route('report.show') }}" @click="mobileMenuOpen = false" class="block text-base font-bold {{ Request::routeIs('report.show') ? 'text-blue-600' : 'text-slate-600 dark:text-slate-400' }} hover:text-blue-600 transition-colors">Report Problem</a>
            </div>
        </header>

        <main class="flex-grow container mx-auto px-6 py-12">
            @yield('content')
        </main>

        <footer class="py-12 border-t border-slate-50 dark:border-slate-900">
            <div class="container mx-auto px-6 text-center space-y-8">
                <!-- Engagement Signal -->
                <div class="py-8 px-10 bg-slate-50 dark:bg-slate-900/40 rounded-[2.5rem] inline-block border border-slate-100 dark:border-slate-800/50 shadow-sm">
                    <p class="text-slate-600 dark:text-slate-300 font-black text-lg tracking-tight mb-6">Was this tool helpful?</p>
                    <div class="flex flex-wrap items-center justify-center gap-4">
                        <button class="px-8 py-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-black text-slate-600 dark:text-slate-300 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-xl hover:shadow-blue-500/10 transition-all active:scale-95 group">
                            <span class="flex items-center gap-2">Yes, definitely! <span class="group-hover:scale-125 transition-transform">👍</span></span>
                        </button>
                        <button class="px-8 py-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-black text-slate-600 dark:text-slate-300 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-xl hover:shadow-blue-500/10 transition-all active:scale-95 group">
                            <span class="flex items-center gap-2">Could be better <span class="group-hover:scale-125 transition-transform">😕</span></span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4">
                    <a href="{{ route('home') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">Home</a>
                    <a href="{{ route('about') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">About</a>
                    <a href="{{ route('how-it-works') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">How it works</a>
                    <a href="{{ route('privacy') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">Privacy Policy</a>
                    <a href="{{ route('report.show') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">Report Problem</a>
                </div>
                <p class="text-slate-400 dark:text-slate-600 text-sm font-medium">
                    &copy; {{ date('Y') }} What's your local time? — Fast. Clean. Smooth.
                </p>
            </div>
        </footer>
    </div>
</body>
</html>
