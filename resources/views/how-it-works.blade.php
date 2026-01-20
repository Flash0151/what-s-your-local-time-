@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white mb-6 tracking-tight">
            How it <span class="text-blue-600 dark:text-blue-400">Works</span>
        </h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 font-medium">
            Planning a meeting with someone in another country can be confusing. This tool instantly converts your local time to their local time, shows day changes, and lets you share the exact moment without mistakes.
        </p>
    </div>

    <div class="space-y-12">
        <!-- Step 1 -->
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-blue-500/20">
                1
            </div>
            <div class="space-y-3">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white">Select Your Local Time</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                    Pick the date and time you want to share. The app automatically detects your current timezone, so you don't have to search for it.
                </p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-blue-500/20">
                2
            </div>
            <div class="space-y-3">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white">Add Target Timezones</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                    Add the cities or countries you want to convert the time for. You can add as many as you need, and the conversion happens instantly.
                </p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-blue-500/20">
                3
            </div>
            <div class="space-y-3">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white">Share the Link</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                    Click "Convert & Share" to generate a unique page. Copy the URL and send it to your friends, colleagues, or family. They'll see the exact time in their own timezone, plus a countdown and a Google Calendar link!
                </p>
            </div>
        </div>

        <!-- Extra Features -->
        <div class="mt-16 p-8 rounded-3xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Pro Features</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-400">Dark Mode Support</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-400">Automatic Favorites & Recents</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-400">One-Click Calendar Export</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-400">Mobile Optimized Design</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-16 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-500 dark:to-blue-600 text-white font-black text-lg rounded-3xl transition-all shadow-[0_20px_50px_-10px_rgba(37,99,235,0.4)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.5)] hover:-translate-y-1 active:scale-95 group">
            <span>Start Converting Now</span>
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>
</div>
@endsection
