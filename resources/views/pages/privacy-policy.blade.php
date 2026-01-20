@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl p-8 md:p-12 border border-slate-100 dark:border-slate-700">
        <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-6">Privacy Policy</h1>
        
        <div class="prose prose-slate dark:prose-invert max-w-none">
            <p class="text-slate-600 dark:text-slate-400 mb-6">Last Updated: January 20, 2026</p>

            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">1. Information We Collect</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-4">
                We believe in privacy by design. We do not require users to create accounts or provide personal identification to use our core conversion features.
            </p>
            <ul class="list-disc pl-6 text-slate-600 dark:text-slate-400 mb-6">
                <li><strong>Usage Data:</strong> We may collect anonymous information about how you interact with our site (e.g., page views, time spent on site) to improve our service.</li>
                <li><strong>Cookies:</strong> We use essential cookies to remember your dark mode preference and improve site performance.</li>
            </ul>

            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">2. Third-Party Services</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-4">
                We use Google AdSense to serve advertisements. Google may use cookies to serve ads based on your previous visits to our website or other websites.
            </p>

            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">3. Data Security</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-6">
                We implement standard security measures to protect your information. However, no method of transmission over the internet is 100% secure.
            </p>

            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-8 mb-4">4. Contact Us</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-8">
                If you have any questions about this Privacy Policy, please contact us through the <a href="{{ route('report.show') }}" class="text-blue-500 hover:underline">Report a Problem</a> page.
            </p>
        </div>
    </div>
</div>
@endsection
