@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl p-8 md:p-12 border border-slate-100 dark:border-slate-700">
        <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-6">How It Works</h1>
        
        <p class="text-lg text-slate-600 dark:text-slate-300 mb-8 leading-relaxed">
            Planning a meeting with someone in another country can be confusing. TimeForYou instantly converts your local time to their local time, shows day changes, and lets you share the exact moment without mistakes.
        </p>

        <div class="grid md:grid-cols-3 gap-8 mb-12">
            <div class="p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl">
                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center text-white mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">1. Pick Time</h3>
                <p class="text-slate-600 dark:text-slate-400">Select the date and time you want to convert from your own perspective.</p>
            </div>

            <div class="p-6 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl">
                <div class="w-12 h-12 bg-indigo-500 rounded-xl flex items-center justify-center text-white mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">2. Choose Place</h3>
                <p class="text-slate-600 dark:text-slate-400">Choose one or more target cities or timezones to see the equivalent time there.</p>
            </div>

            <div class="p-6 bg-purple-50 dark:bg-purple-900/20 rounded-2xl">
                <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center text-white mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">3. Share Link</h3>
                <p class="text-slate-600 dark:text-slate-400">Get a unique shareable link that shows the exact moment to everyone in their own time.</p>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-blue-200 dark:shadow-none transform hover:-translate-y-1">
                Try the Converter Now
            </a>
        </div>
    </div>
</div>
@endsection
