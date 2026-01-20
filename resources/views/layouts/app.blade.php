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
    <title>What's your local time? — Simple Timezone Sharing</title>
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
    <script src="https://unpkg.com/lucide@latest"></script>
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
                            <i data-lucide="clock" class="w-5 h-5 animate-pulse"></i>
                        </span>
                        <span>CAL TIME</span>
                        <span class="ml-1 text-blue-600 dark:text-blue-400 inline-flex">
                            <i data-lucide="help-circle" class="w-4 h-6"></i>
                        </span>
                    </div>
                </a>
                
                <div class="flex items-center gap-6">
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="{{ route('how-it-works') }}" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors flex items-center gap-2">
                            <i data-lucide="info" class="w-4 h-4"></i>
                            How it works
                        </a>
                        <a href="{{ route('report.show') }}" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            Report Problem
                        </a>
                    </nav>

                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" 
                            type="button"
                            role="switch"
                            :aria-checked="darkMode"
                            aria-label="Toggle dark mode"
                            class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-300 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md focus:outline-none">
                        <i x-show="!darkMode" data-lucide="moon" class="w-5 h-5"></i>
                        <i x-show="darkMode" data-lucide="sun" class="w-5 h-5"></i>
                    </button>

                    <button class="md:hidden p-2 text-slate-600 dark:text-slate-400" @click="mobileMenuOpen = !mobileMenuOpen">
                        <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-6 h-6"></i>
                        <i x-show="mobileMenuOpen" data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="md:hidden absolute top-full left-0 right-0 bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 p-6 space-y-4 shadow-xl">
                <a href="{{ route('how-it-works') }}" @click="mobileMenuOpen = false" class="block text-base font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 transition-colors">How it works</a>
                <a href="{{ route('report.show') }}" @click="mobileMenuOpen = false" class="block text-base font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 transition-colors">Report Problem</a>
            </div>
        </header>

        <main class="flex-grow container mx-auto px-6 py-12">
            @yield('content')
        </main>

        <footer class="py-12 border-t border-slate-50 dark:border-slate-900">
            <div class="container mx-auto px-6 text-center space-y-4">
                <div class="flex items-center justify-center gap-6">
                    <a href="{{ route('home') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">Home</a>
                    <a href="{{ route('how-it-works') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">How it works</a>
                    <a href="{{ route('report.show') }}" class="text-xs font-bold text-slate-400 dark:text-slate-600 hover:text-blue-600 transition-colors uppercase tracking-widest">Report Problem</a>
                </div>
                <p class="text-slate-400 dark:text-slate-600 text-sm font-medium">
                    &copy; {{ date('Y') }} What's your local time? — Fast. Clean. Smooth.
                </p>
            </div>
        </footer>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
