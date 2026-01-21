@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Main Result Card -->
    <div class="bg-white dark:bg-slate-900/55 backdrop-blur-2xl rounded-[2.5rem] md:rounded-[4rem]
                shadow-[0_40px_120px_-25px_rgba(0,0,0,0.18)] dark:shadow-[0_40px_120px_-25px_rgba(0,0,0,0.65)]
                border border-white/60 dark:border-slate-800/60 transition-all duration-700
                relative overflow-hidden group/card">
        <!-- Subtle Glow Effect -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/5 dark:bg-blue-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-blue-500/10 transition-colors duration-700"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/5 dark:bg-indigo-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-indigo-500/10 transition-colors duration-700"></div>

        <div class="relative z-10">
            <!-- Origin Section -->
            <div class="p-12 md:p-16 bg-white/40 dark:bg-slate-800/20 border-b border-slate-100 dark:border-slate-800/50 backdrop-blur-sm">
                <div class="text-center space-y-4">
                    <div class="flex items-center justify-center gap-3 text-slate-400 dark:text-slate-500">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Original Meeting Time</span>
                    </div>
                    <div class="space-y-2">
                        <div class="relative inline-block">
                            <div class="absolute inset-0 bg-blue-500/10 blur-[60px] rounded-full"></div>
                            <h2 class="relative text-6xl font-black text-slate-900 dark:text-white tracking-tighter">
                                {{ $originalTime->format('h') }}:{{ $originalTime->format('i') }}<span class="text-slate-300 dark:text-slate-700 ml-1">{{ $originalTime->format('A') }}</span>
                            </h2>
                        </div>
                        <div class="flex items-center justify-center gap-3">
                            @php
                                $fromTzParts = explode('/', $conversion->from_timezone);
                                $fromCity = str_replace('_', ' ', end($fromTzParts));
                                $fromTzData = collect($results)->firstWhere('timezone', $conversion->from_timezone) 
                                    ?? collect($results)->first(); // Fallback
                            @endphp
                            <div class="relative flex items-center justify-center p-2">
                                <span class="text-3xl">{{ $fromTzData['flag'] ?? '🌐' }}</span>
                                <div class="absolute bottom-0 right-0 bg-white dark:bg-slate-900 rounded-full p-1 shadow-sm border border-slate-100 dark:border-slate-700">
                                    <svg class="w-3 h-3 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                </div>
                            </div>
                            <span class="text-lg font-bold text-slate-600 dark:text-slate-400">{{ $fromCity }}</span>
                            <span class="text-slate-300 dark:text-slate-700">•</span>
                            <span class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">{{ $originalTime->format('T') }}</span>
                        </div>
                        <p class="text-slate-400 dark:text-slate-500 font-medium">{{ $originalTime->format('l, F j') }}</p>
                    </div>
                </div>
            </div>

            <!-- Converted Results List -->
            <div class="divide-y divide-slate-50 dark:divide-slate-800/50">
                @foreach($results as $result)
                <div class="p-10 md:p-12 hover:bg-blue-50/30 dark:hover:bg-blue-900/10 transition-all duration-300">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="flex items-center gap-6 text-center md:text-left">
                            <div class="relative flex items-center justify-center p-4">
                                <span class="text-5xl drop-shadow-sm">{{ $result['flag'] }}</span>
                                <div class="absolute bottom-2 right-2 bg-white dark:bg-slate-900 rounded-full p-1.5 shadow-lg border border-slate-100 dark:border-slate-700">
                                    <svg class="w-4 h-4 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ $result['city'] }}</h3>
                                <div class="flex items-center justify-center md:justify-start gap-2 mt-1">
                                    <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">{{ $result['abbr'] }}</span>
                                    <span class="text-slate-300 dark:text-slate-700">•</span>
                                    <span class="text-xs font-bold {{ $result['warning'] ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400' }}">
                                        {{ $result['warning'] ?? 'Same Day' }}
                                    </span>
                                    <!-- Dynamic Day/Night Icon -->
                                    @php
                                        $targetHour = (int)$result['time']->format('H');
                                        $isNight = $targetHour < 6 || $targetHour >= 18;
                                    @endphp
                                    <span class="ml-1">
                                        @if($isNight)
                                            <svg class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="5"></circle>
                                                <path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M17.66 6.34l1.42-1.42"></path>
                                            </svg>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-6">
                            <div class="text-center md:text-right">
                                <div class="text-4xl font-black text-blue-600 dark:text-blue-400 tracking-tighter">
                                    {{ $result['time']->format('h') }}:{{ $result['time']->format('i') }}<span class="text-blue-400/50 dark:text-blue-600/50 ml-1 text-2xl">{{ $result['time']->format('A') }}</span>
                                </div>
                                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">
                                    {{ $result['time']->format('l, F j') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Share Link Box -->
            <div class="p-10 md:p-12 bg-white/40 dark:bg-slate-800/20 backdrop-blur-sm">
            <div class="max-w-2xl mx-auto space-y-8">
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 dark:text-slate-600 uppercase tracking-[0.2em] ml-1">Shareable Link</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" readonly value="{{ url()->current() }}" id="share-url"
                               class="flex-grow px-6 py-5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-[1.5rem] text-slate-600 dark:text-slate-400 font-bold outline-none shadow-sm focus:border-blue-500 transition-colors">
                        <button onclick="copyShareLink()" id="copy-btn"
                                class="px-10 py-5 bg-blue-600 dark:bg-blue-500 text-white rounded-[1.5rem] font-black hover:bg-blue-700 dark:hover:bg-blue-400 transition-all shadow-xl shadow-blue-500/20 whitespace-nowrap active:scale-95 active:translate-y-[1px]">
                            Copy Link
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="https://wa.me/?text={{ urlencode('Let\'s meet! Converted time: ' . url()->current()) }}" target="_blank"
                       class="flex items-center gap-3 px-8 py-4 bg-[#25D366] text-white rounded-[1.5rem] font-black text-sm hover:scale-[1.05] active:scale-95 transition-all shadow-lg shadow-[#25D366]/20">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        WhatsApp
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode('Let\'s meet!') }}" target="_blank"
                       class="flex items-center gap-3 px-8 py-4 bg-[#0088cc] text-white rounded-[1.5rem] font-black text-sm hover:scale-[1.05] active:scale-95 transition-all shadow-lg shadow-[#0088cc]/20">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.27-.02-.12.02-1.96 1.25-5.54 3.69-.52.35-.99.53-1.41.52-.46-.01-1.35-.26-2.01-.48-.81-.27-1.45-.42-1.39-.89.03-.24.36-.49.99-.75 3.88-1.69 6.46-2.8 7.76-3.35 3.7-1.56 4.46-1.83 4.96-1.84.11 0 .35.03.5.16.13.1.17.24.18.33.01.06.02.19.01.32z"/></svg>
                        Telegram
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Smart Touches Grid -->
    <div class="mt-12 flex flex-col items-center gap-8">
        <!-- Google Calendar -->
        <a href="{{ $googleCalendarUrl }}" target="_blank"
           class="w-full md:w-auto min-w-[300px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-8 rounded-[2rem] text-center space-y-3 hover:border-blue-200 dark:hover:border-blue-900 transition-all shadow-md hover:shadow-xl hover:-translate-y-1 active:translate-y-[1px] active:scale-[0.98] group">
            <div class="flex justify-center">
                <svg class="w-10 h-10 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="space-y-1">
                <h4 class="text-[10px] font-black text-slate-500 dark:text-slate-600 uppercase tracking-[0.2em]">Add To</h4>
                <p class="text-sm font-black text-slate-900 dark:text-white">Google Calendar</p>
            </div>
        </a>

        <!-- Feedback Section -->
        <div x-data="{ 
                feedbackSent: false, 
                confirming: false,
                dismissed: localStorage.getItem('feedback_dismissed') === 'true'
             }" 
             x-show="!dismissed"
             x-transition
             class="w-full max-w-md text-center space-y-6">
            <div x-show="!feedbackSent && !confirming" x-transition>
                <h3 class="text-slate-900 dark:text-white font-black text-lg tracking-tight mb-6 uppercase tracking-widest">Was this tool helpful?</h3>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button @click="feedbackSent = true; setTimeout(() => { dismissed = true; localStorage.setItem('feedback_dismissed', 'true') }, 4000)" class="flex-1 px-8 py-5 bg-white dark:bg-slate-900/40 hover:bg-blue-50 dark:hover:bg-blue-900/20 border border-slate-200 dark:border-slate-800 rounded-[2rem] font-black text-slate-700 dark:text-slate-300 transition-all active:scale-95 active:translate-y-[1px] flex items-center justify-center gap-2 group shadow-sm hover:shadow-md">
                        <span>Yes, definitely!</span>
                        <span class="group-hover:scale-125 transition-transform">👍</span>
                    </button>
                    <button @click="confirming = true" class="flex-1 px-8 py-5 bg-white dark:bg-slate-900/40 hover:bg-rose-50 dark:hover:bg-rose-900/20 border border-slate-200 dark:border-slate-800 rounded-[2rem] font-black text-slate-700 dark:text-slate-300 transition-all active:scale-95 active:translate-y-[1px] flex items-center justify-center gap-2 group shadow-sm hover:shadow-md">
                        <span>Could be better</span>
                        <span class="group-hover:rotate-12 transition-transform">😟</span>
                    </button>
                </div>
            </div>

            <!-- Confirmation View -->
            <div x-show="confirming" x-transition class="space-y-6">
                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 bg-rose-100 dark:bg-rose-900/30 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-slate-900 dark:text-white font-black text-lg tracking-tight">Help us improve</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">We're sorry to hear that! Would you like to tell us what went wrong on our report page?</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button @click="confirming = false; dismissed = true; localStorage.setItem('feedback_dismissed', 'true')" class="flex-1 py-4 px-6 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-black rounded-2xl text-sm hover:bg-slate-200 dark:hover:bg-slate-700 transition-all active:scale-95">Maybe Later</button>
                    <button @click="window.location.href='{{ route('report.show') }}'" class="flex-[2] py-4 px-6 bg-blue-600 text-white font-black rounded-2xl text-sm hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all active:scale-95 flex items-center justify-center gap-2">
                        <span>Yes, Take Me There</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Success Message -->
            <div x-show="feedbackSent" x-transition class="py-4">
                <div class="w-16 h-16 bg-emerald-50 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 dark:text-white font-black text-lg tracking-tight">Thanks for the feedback!</h3>
                <p class="text-sm text-slate-400 dark:text-slate-500 mt-2 font-medium">Your input helps us make this tool better for everyone.</p>
            </div>
        </div>
    </div>

    <!-- AdSense Placeholder (Visible in code only as requested) -->
    @if(false)
    <div class="mt-16 p-8 bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 rounded-[2.5rem] text-center">
        <span class="text-[10px] uppercase tracking-widest font-bold text-slate-300 dark:text-slate-700 mb-4 block">ADVERTISEMENT</span>
        <div class="h-24 flex items-center justify-center text-slate-200 dark:text-slate-800 italic font-medium">
            Google AdSense Space
        </div>
    </div>
    @endif
</div>

<style>
</style>

<script>
    function copyShareLink() {
        const btn = document.getElementById('copy-btn');
        const input = document.getElementById('share-url');
        
        navigator.clipboard.writeText(input.value).then(() => {
            const originalText = btn.innerText;
            btn.innerText = 'Copied!';
            btn.classList.replace('bg-blue-600', 'bg-emerald-500');
            
            setTimeout(() => {
                btn.innerText = originalText;
                btn.classList.replace('bg-emerald-500', 'bg-blue-600');
            }, 2000);
        });
    }
</script>
@endsection
