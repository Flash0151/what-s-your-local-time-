@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl p-8 md:p-12 border border-slate-100 dark:border-slate-700">
        <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-6">About TimeForYou</h1>
        
        <div class="prose prose-lg dark:prose-invert max-w-none">
            <p class="text-lg text-slate-600 dark:text-slate-300 mb-6 leading-relaxed">
                TimeForYou was born out of a simple frustration: <strong>"What time is that for you?"</strong>
            </p>
            
            <p class="text-slate-600 dark:text-slate-400 mb-6">
                In a world that's more connected than ever, we still struggle with the basics of scheduling across borders. Whether you're a remote worker, a gamer, or just trying to call family abroad, timezones are the silent friction in our daily lives.
            </p>

            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-10 mb-4">The Problem We're Solving</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-6">
                Most timezone converters are built for machines, not people. They give you a list of offsets and GMT values, but they don't help you understand if it's tomorrow for your friend or if they'll be sleeping when you want to talk.
            </p>

            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-10 mb-4">Our Mission</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-8">
                We built this tool to be the simplest, most intuitive way to share moments across time. We focus on clarity, beautiful design, and one-click sharing so you can spend less time calculating and more time connecting.
            </p>

            <div class="p-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl text-white">
                <h3 class="text-xl font-bold mb-2">Join us in making time simple.</h3>
                <p class="opacity-90 mb-6">No more mistakes. No more "Wait, is that today or tomorrow?"</p>
                <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-white text-blue-600 font-bold rounded-xl hover:bg-slate-50 transition-colors">
                    Back to the Tool
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
