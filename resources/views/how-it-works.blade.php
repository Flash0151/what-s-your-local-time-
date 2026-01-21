@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Hero Section -->
    <div class="text-center mb-12 md:mb-16">
        <div class="inline-flex flex-col items-center">
            <span class="text-[10px] md:text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.5em] mb-4">Step by Step</span>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white tracking-tighter flex items-center justify-center gap-2 md:gap-4 leading-none uppercase">
                How it <span class="text-blue-600 dark:text-blue-400">Works</span>
            </h1>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900/55 backdrop-blur-2xl rounded-[2.5rem] md:rounded-[4rem]
                shadow-[0_40px_120px_-25px_rgba(0,0,0,0.18)] dark:shadow-[0_40px_120px_-25px_rgba(0,0,0,0.65)]
                p-8 sm:p-12 md:p-20 border border-white/60 dark:border-slate-800/60 transition-all duration-700
                relative overflow-hidden group/card">
        <!-- Subtle Glow Effect -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/5 dark:bg-blue-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-blue-500/10 transition-colors duration-700"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/5 dark:bg-indigo-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-indigo-500/10 transition-colors duration-700"></div>

        <div class="space-y-16 relative z-10">
            <div class="space-y-12">
                <!-- Step 1 -->
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-blue-500/20">
                        1
                    </div>
                    <div class="space-y-3">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Select Your Local Time</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-lg">
                            Pick the date and time you want to share. The app automatically detects your current timezone, so you don't have to search for it.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-blue-500/20">
                        2
                    </div>
                    <div class="space-y-3">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Add Target Timezones</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-lg">
                            Add the cities or countries you want to convert the time for. You can add as many as you need, and the conversion happens instantly.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-blue-500/20">
                        3
                    </div>
                    <div class="space-y-3">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Share the Link</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-lg">
                            Click "Convert & Share" to generate a unique page. Copy the URL and send it to your friends, colleagues, or family. They'll see the exact time in their own timezone, plus a countdown and a Google Calendar link!
                        </p>
                    </div>
                </div>
            </div>

            <!-- Extra Features -->
            <div class="p-8 rounded-3xl bg-slate-50/50 dark:bg-slate-800/20 border border-slate-100 dark:border-slate-800/50">
                <h3 class="text-lg font-black text-slate-900 dark:text-white mb-6 uppercase tracking-widest">Pro Features</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                        <span class="text-sm font-bold text-slate-600 dark:text-slate-400 uppercase tracking-tight">Dark Mode Support</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                        <span class="text-sm font-bold text-slate-600 dark:text-slate-400 uppercase tracking-tight">Automatic Favorites</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                        <span class="text-sm font-bold text-slate-600 dark:text-slate-400 uppercase tracking-tight">Calendar Export</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                        <span class="text-sm font-bold text-slate-600 dark:text-slate-400 uppercase tracking-tight">Mobile Optimized</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-16 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-blue-600 dark:bg-blue-500 text-white font-black text-lg rounded-3xl transition-all shadow-[0_20px_50px_-10px_rgba(37,99,235,0.4)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.5)] hover:-translate-y-1 active:scale-95 group">
            <span>Start Converting Now</span>
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>
</div>
@endsection
