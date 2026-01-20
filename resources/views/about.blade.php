@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white mb-6 tracking-tight">
            About <span class="text-blue-600 dark:text-blue-400">TimeForYou</span>
        </h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 font-medium">
            Solving the "what time is it for you?" problem, once and for all.
        </p>
    </div>

    <div class="space-y-12 text-slate-600 dark:text-slate-400 leading-relaxed">
        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">The Problem</h2>
            <p>
                Planning a meeting with someone in another country can be confusing. You find yourself searching "time in London" then "time in Tokyo," trying to figure out if it's the same day or if you're accidentally booking a 3 AM call.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Our Solution</h2>
            <p>
                This tool instantly converts your local time to their local time, shows day changes, and lets you share the exact moment without mistakes. No more "Wait, is that your time or my time?" or "Did we mean Tuesday or Wednesday?"
            </p>
            <p>
                We built <strong>What's your local time?</strong> to be the fastest, cleanest, and most reliable way to share time across the globe.
            </p>
        </section>

        <section class="space-y-4 p-8 rounded-3xl bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800">
            <h2 class="text-xl font-bold text-blue-900 dark:text-blue-100">Our Mission</h2>
            <p class="text-blue-800 dark:text-blue-200 font-medium">
                To eliminate timezone confusion and make global collaboration feel as simple as talking to someone in the next room.
            </p>
        </section>
    </div>

    <div class="mt-16 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-500 dark:to-blue-600 text-white font-black text-lg rounded-3xl transition-all shadow-[0_20px_50px_-10px_rgba(37,99,235,0.4)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.5)] hover:-translate-y-1 active:scale-95 group">
            <span>Back to Home</span>
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </a>
    </div>
</div>
@endsection
