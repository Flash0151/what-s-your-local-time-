@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white mb-6 tracking-tight">
            Privacy <span class="text-blue-600 dark:text-blue-400">Policy</span>
        </h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 font-medium">
            Your trust is our priority. Here is how we handle your data.
        </p>
    </div>

    <div class="space-y-12 text-slate-600 dark:text-slate-400 leading-relaxed">
        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">1. Information We Collect</h2>
            <p>
                We collect minimal data to provide our service. This includes:
            </p>
            <ul class="list-disc pl-6 space-y-2">
                <li><strong>Timezone Preferences:</strong> We store your selected timezones locally in your browser to make the app faster for you.</li>
                <li><strong>Shared Links:</strong> When you create a shared link, we store the selected time and timezones so the link can be viewed by others.</li>
            </ul>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">2. Google Analytics & Ads</h2>
            <p>
                We use Google services to analyze traffic and show advertisements. These services may use cookies to collect data about your visit. This helps us improve the site and keep it free for everyone.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">3. Data Security</h2>
            <p>
                We take reasonable measures to protect any data we store. However, please remember that no method of transmission over the internet is 100% secure.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">4. Contact Us</h2>
            <p>
                If you have any questions about this Privacy Policy, you can reach out to us through the <a href="{{ route('report.show') }}" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">Report Problem</a> page.
            </p>
        </section>
    </div>

    <div class="mt-16 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-500 dark:to-blue-600 text-white font-black text-lg rounded-3xl transition-all shadow-[0_20px_50px_-10px_rgba(37,99,235,0.4)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.5)] hover:-translate-y-1 active:scale-95 group">
            Back to Home
        </a>
    </div>
</div>
@endsection
