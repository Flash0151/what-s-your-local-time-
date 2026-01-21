@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Hero Section -->
    <div class="text-center mb-12 md:mb-16">
        <div class="inline-flex flex-col items-center">
            <span class="text-[10px] md:text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.5em] mb-4">Legal Info</span>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white tracking-tighter flex items-center justify-center gap-2 md:gap-4 leading-none uppercase">
                Privacy <span class="text-blue-600 dark:text-blue-400">Policy</span>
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

        <div class="space-y-12 text-slate-600 dark:text-slate-400 leading-relaxed relative z-10">
            <section class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">1. Information We Collect</h2>
                <p class="text-lg">
                    We collect minimal data to provide our service. This includes:
                </p>
                <ul class="list-disc pl-6 space-y-2 text-lg">
                    <li><strong>Timezone Preferences:</strong> We store your selected timezones locally in your browser to make the app faster for you.</li>
                    <li><strong>Shared Links:</strong> When you create a shared link, we store the selected time and timezones so the link can be viewed by others.</li>
                </ul>
            </section>

            <section class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">2. Google Analytics & Ads</h2>
                <p class="text-lg">
                    We use Google services to analyze traffic and show advertisements. These services may use cookies to collect data about your visit. This helps us improve the site and keep it free for everyone.
                </p>
            </section>

            <section class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">3. Data Security</h2>
                <p class="text-lg">
                    We take reasonable measures to protect any data we store. However, please remember that no method of transmission over the internet is 100% secure.
                </p>
            </section>

            <section class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">4. Contact Us</h2>
                <p class="text-lg">
                    If you have any questions about this Privacy Policy, you can reach out to us through the <a href="{{ route('report.show') }}" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">Report Problem</a> page.
                </p>
            </section>
        </div>
    </div>

    <div class="mt-16 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-blue-600 dark:bg-blue-500 text-white font-black text-lg rounded-3xl transition-all shadow-[0_20px_50px_-10px_rgba(37,99,235,0.4)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.5)] hover:-translate-y-1 active:scale-95 group">
            <span>Back to Home</span>
        </a>
    </div>
</div>
@endsection
