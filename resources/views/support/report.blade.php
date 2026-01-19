@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-4">
            Report a <span class="text-blue-600 dark:text-blue-400">Problem</span>
        </h1>
        <p class="text-lg text-slate-500 dark:text-slate-400 font-medium">
            Found a bug or having trouble with the app? Let us know and we'll fix it!
        </p>
    </div>

    @if(session('success'))
        <div class="mb-8 p-6 bg-green-50 dark:bg-green-900/20 border border-green-100 dark:border-green-800 rounded-3xl flex items-center gap-4 text-green-700 dark:text-green-400">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <p class="font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-8 p-6 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 rounded-3xl flex items-center gap-4 text-red-700 dark:text-red-400">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white dark:bg-slate-900 rounded-[3rem] shadow-[0_40px_80px_-15px_rgba(0,0,0,0.05)] dark:shadow-[0_40px_80px_-15px_rgba(0,0,0,0.3)] p-8 md:p-12 border border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <form action="{{ route('report.submit') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-6">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-8 py-4 bg-slate-100 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white font-bold focus:bg-white dark:focus:bg-slate-800 focus:shadow-lg focus:shadow-blue-50/50 dark:focus:shadow-blue-900/10 transition-all outline-none">
                    @error('name') <p class="text-red-500 text-xs mt-1 ml-6">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-6">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-8 py-4 bg-slate-100 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white font-bold focus:bg-white dark:focus:bg-slate-800 focus:shadow-lg focus:shadow-blue-50/50 dark:focus:shadow-blue-900/10 transition-all outline-none">
                    @error('email') <p class="text-red-500 text-xs mt-1 ml-6">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Subject -->
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-6">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required
                       class="w-full px-8 py-4 bg-slate-100 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white font-bold focus:bg-white dark:focus:bg-slate-800 focus:shadow-lg focus:shadow-blue-50/50 dark:focus:shadow-blue-900/10 transition-all outline-none">
                @error('subject') <p class="text-red-500 text-xs mt-1 ml-6">{{ $message }}</p> @enderror
            </div>

            <!-- Message -->
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-6">What's the issue?</label>
                <textarea name="message" rows="6" required
                          class="w-full px-8 py-6 bg-slate-100 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-[2rem] text-slate-900 dark:text-white font-bold focus:bg-white dark:focus:bg-slate-800 focus:shadow-lg focus:shadow-blue-50/50 dark:focus:shadow-blue-900/10 transition-all outline-none resize-none">{{ old('message') }}</textarea>
                @error('message') <p class="text-red-500 text-xs mt-1 ml-6">{{ $message }}</p> @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-6 rounded-[2rem] text-xl shadow-[0_20px_40px_-10px_rgba(37,99,235,0.3)] hover:shadow-[0_25px_50px_-12px_rgba(37,99,235,0.4)] hover:-translate-y-1 active:scale-[0.98] transition-all flex items-center justify-center gap-3 group">
                    <span>Send Report</span>
                    <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <!-- Back to Home -->
    <div class="mt-12 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-blue-600 font-bold transition-colors group">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
            </svg>
            <span>Back to Converter</span>
        </a>
    </div>
</div>
@endsection
