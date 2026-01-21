@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <!-- Header -->
    <div class="text-center mb-12 md:mb-16">
        <div class="inline-flex flex-col items-center">
            <span class="text-[10px] md:text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.5em] mb-4">Support</span>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white tracking-tighter flex items-center justify-center gap-2 md:gap-4 leading-none uppercase">
                Report a <span class="text-blue-600 dark:text-blue-400">Problem</span>
            </h1>
        </div>
        <p class="text-lg text-slate-500 dark:text-slate-400 font-medium mt-6">
            Found a bug or having trouble? Let us know and we'll fix it!
        </p>
    </div>

    @if(session('success'))
        <div class="mb-8 p-6 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 rounded-3xl flex items-center gap-4 text-emerald-700 dark:text-emerald-400">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
            <p class="font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-8 p-6 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800 rounded-3xl flex items-center gap-4 text-rose-700 dark:text-rose-400">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white dark:bg-slate-900/55 backdrop-blur-2xl rounded-[2.5rem] md:rounded-[4rem]
                shadow-[0_40px_120px_-25px_rgba(0,0,0,0.18)] dark:shadow-[0_40px_120px_-25px_rgba(0,0,0,0.65)]
                p-8 sm:p-12 md:p-16 border border-white/60 dark:border-slate-800/60 transition-all duration-700
                relative overflow-hidden group/card">
        <!-- Subtle Glow Effect -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/5 dark:bg-blue-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-blue-500/10 transition-colors duration-700"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/5 dark:bg-indigo-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-indigo-500/10 transition-colors duration-700"></div>

        <form action="{{ route('report.submit') }}" method="POST" class="space-y-8 relative z-10">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-6">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-8 py-5 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-slate-900 dark:text-white font-black text-lg focus:bg-white dark:focus:bg-slate-900/70 focus:shadow-[0_20px_40px_-15px_rgba(37,99,235,0.12)] focus:border-blue-500/40 transition-all outline-none">
                    @error('name') <p class="text-rose-500 text-xs mt-1 ml-6 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-6">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-8 py-5 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-slate-900 dark:text-white font-black text-lg focus:bg-white dark:focus:bg-slate-900/70 focus:shadow-[0_20px_40px_-15px_rgba(37,99,235,0.12)] focus:border-blue-500/40 transition-all outline-none">
                    @error('email') <p class="text-rose-500 text-xs mt-1 ml-6 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Subject -->
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-6">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required
                       class="w-full px-8 py-5 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-slate-900 dark:text-white font-black text-lg focus:bg-white dark:focus:bg-slate-900/70 focus:shadow-[0_20px_40px_-15px_rgba(37,99,235,0.12)] focus:border-blue-500/40 transition-all outline-none">
                @error('subject') <p class="text-rose-500 text-xs mt-1 ml-6 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Message -->
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-6">What's the issue?</label>
                <textarea name="message" rows="6" required
                          class="w-full px-8 py-6 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-[2rem] text-slate-900 dark:text-white font-black text-lg focus:bg-white dark:focus:bg-slate-900/70 focus:shadow-[0_20px_40px_-15px_rgba(37,99,235,0.12)] focus:border-blue-500/40 transition-all outline-none resize-none">{{ old('message') }}</textarea>
                @error('message') <p class="text-rose-500 text-xs mt-1 ml-6 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-400 text-white font-black py-6 rounded-[2rem] text-xl shadow-[0_20px_50px_-10px_rgba(37,99,235,0.45)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.55)] hover:-translate-y-1 active:scale-95 active:translate-y-[1px] transition-all flex items-center justify-center gap-3 group">
                    <span class="drop-shadow-sm">Send Report</span>
                    <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <!-- Back to Home -->
    <div class="mt-16 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 font-black text-lg rounded-3xl transition-all shadow-md hover:shadow-xl hover:-translate-y-1 active:scale-95 group">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
            </svg>
            <span>Back to Converter</span>
        </a>
    </div>
</div>
@endsection
