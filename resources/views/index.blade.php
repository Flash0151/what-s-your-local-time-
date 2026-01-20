@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto" x-data="converterApp({{ json_encode($timezones) }})">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <div class="inline-flex flex-col items-center">
            <span class="text-xs md:text-sm font-bold text-blue-600 dark:text-blue-400 uppercase tracking-[0.5em] mb-4 bg-blue-50 dark:bg-blue-900/20 px-4 py-1.5 rounded-full">Fast • Clean • Smooth</span>
            <h1 class="text-5xl md:text-8xl font-black text-slate-900 dark:text-white tracking-tighter flex items-center justify-center gap-2 md:gap-4 leading-none">
                <span>L</span>
                <div class="relative w-[0.85em] h-[0.85em] flex items-center justify-center">
                    <i data-lucide="clock" class="w-full h-full text-blue-600 dark:text-blue-400 animate-pulse"></i>
                </div>
                <span>CAL TIME</span>
                <span class="text-blue-600 dark:text-blue-400 relative flex items-center ml-2">
                    <i data-lucide="help-circle" class="w-[0.7em] h-[0.7em]"></i>
                </span>
            </h1>
        </div>
        <p class="text-lg md:text-xl text-slate-500 dark:text-slate-400 font-medium max-w-2xl mx-auto mt-8 leading-relaxed">
            The professional way to convert and share meeting times across <span class="text-slate-900 dark:text-white font-bold">global timezones</span>.
        </p>
    </div>

    <!-- Main Converter Card -->
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-[0_40px_100px_-15px_rgba(0,0,0,0.08)] dark:shadow-[0_40px_100px_-15px_rgba(0,0,0,0.4)] p-8 md:p-16 border border-slate-100 dark:border-slate-800 transition-all duration-500 hover:shadow-[0_50px_120px_-20px_rgba(0,0,0,0.12)]">
        <form action="{{ route('convert') }}" method="POST" class="space-y-12 md:space-y-16">
            @csrf
            
            <!-- Two Column Comparison Input -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-start relative">
                <!-- Left: From -->
                <div class="space-y-6 md:space-y-8">
                    <div class="flex items-center gap-3 text-blue-600 dark:text-blue-400 font-bold tracking-widest text-[10px] uppercase bg-blue-50 dark:bg-blue-900/20 w-fit px-3 py-1 rounded-lg">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>Your Location</span>
                    </div>
                    
                    <div class="space-y-6">
                        <!-- Custom Searchable Dropdown: From -->
                        <div x-data="timezoneDropdown('from_timezone')" class="relative">
                            <input type="hidden" name="from_timezone" :value="selected">
                            <div class="relative group">
                                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                    <i data-lucide="search" class="w-5 h-5"></i>
                                </div>
                                <input type="text" x-model="search" @focus="open = true; if(!isMulti) search = ''" @click.away="open = false; if(!isMulti) search = selectedData.city"
                                       @keydown.enter.prevent="if(filteredTimezones.length > 0) select(filteredTimezones[0])"
                                       placeholder="Search city or country..."
                                       class="w-full pl-14 pr-6 py-5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-lg font-bold text-slate-900 dark:text-white shadow-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            </div>

                            <!-- Dropdown Results -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute z-50 left-0 right-0 mt-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl shadow-2xl overflow-hidden max-h-[400px] flex flex-col">
                                <div class="overflow-y-auto py-2">
                                    <div x-show="filteredTimezones.length === 0" class="px-8 py-6 text-slate-400 italic text-sm text-center">No results found...</div>
                                    <template x-for="tz in filteredTimezones" :key="tz.id">
                                        <button type="button" @click="select(tz)"
                                                class="w-full flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors text-left group">
                                            <span x-text="tz.flag" class="text-2xl"></span>
                                            <div class="flex flex-col min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span x-text="tz.city" class="font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"></span>
                                                    <span x-text="tz.abbr" class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 uppercase"></span>
                                                </div>
                                                <span x-text="tz.country" class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider"></span>
                                            </div>
                                            <div x-show="selected === tz.id" class="ml-auto">
                                                <i data-lucide="check" class="w-4 h-4 text-blue-600"></i>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                                            <!-- Favorite Toggle -->
                                            <button type="button" @click.stop="toggleFavorite(tz.id)" 
                                                    class="ml-2 p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                                <svg class="w-5 h-5" :class="isFavorite(tz.id) ? 'fill-yellow-400 text-yellow-400' : 'text-slate-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                                </svg>
                                            </button>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            
                            <!-- Quick Select Chips: Favorites & Recents -->
                            <div class="mt-4 flex flex-wrap gap-2 px-6">
                                <template x-for="tzId in favorites" :key="'fav-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-1.5 px-3 py-1.5 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-100 dark:border-yellow-900/30 rounded-full text-[10px] font-bold text-yellow-700 dark:text-yellow-500 hover:scale-105 transition-transform">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                                <template x-for="tzId in recents.slice(0, 5)" :key="'rec-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-full text-[10px] font-bold text-slate-500 dark:text-slate-400 hover:scale-105 transition-transform">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                            </div>

                            <!-- Current Selection Display (Small) -->
                            <div x-show="!open" class="mt-4 ml-6 flex items-center gap-2 text-slate-400 dark:text-slate-500">
                                <span x-text="selectedData.flag"></span>
                                <span x-text="selectedData.city" class="text-sm font-bold"></span>
                                <span class="text-xs opacity-50">•</span>
                                <span x-text="selectedData.abbr" class="text-[10px] font-black uppercase tracking-widest"></span>
                                <span class="text-[10px] uppercase tracking-widest opacity-30 ml-auto mr-6">Selected</span>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-1 space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-4">Date</label>
                                <div class="relative group">
                                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors pointer-events-none z-10">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text" name="date" x-model="date" id="date-picker" required
                                           class="w-full pl-14 pr-4 py-4 bg-slate-100/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white font-bold focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none cursor-pointer text-sm md:text-base">
                                </div>
                            </div>
                            <div class="flex-[1.5] space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-4">Time</label>
                                <div class="flex items-center gap-1 p-1 bg-slate-100/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus-within:ring-4 focus-within:ring-blue-500/10 transition-all">
                                    <input type="text" name="hour" x-model="hour" @input="hour = hour.replace(/[^0-9]/g, '').slice(0, 2); if(parseInt(hour) > 12) hour = '12'; if(parseInt(hour) === 0) hour = '01'" 
                                           placeholder="12" maxlength="2" required 
                                           class="flex-1 bg-transparent py-3 text-slate-900 dark:text-white font-bold outline-none text-center appearance-none cursor-text w-10 text-lg md:text-xl">
                                    <span class="text-slate-300 dark:text-slate-700 font-bold">:</span>
                                    <input type="text" name="minute" x-model="minute" @input="minute = minute.replace(/[^0-9]/g, '').slice(0, 2); if(parseInt(minute) > 59) minute = '59'" 
                                           @blur="minute = minute.padStart(2, '0')"
                                           placeholder="00" maxlength="2" required 
                                           class="flex-1 bg-transparent py-3 text-slate-900 dark:text-white font-bold outline-none text-center appearance-none cursor-text w-10 text-lg md:text-xl">
                                    <select name="ampm" x-model="ampm" required class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-2 rounded-xl font-bold outline-none text-center appearance-none cursor-pointer transition-colors text-sm md:text-base">
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Arrow & Swap Divider -->
                <div class="hidden md:flex absolute left-1/2 top-[108px] -translate-x-1/2 -translate-y-1/2 flex-col items-center gap-4 z-10">
                    <button type="button" @click="swap()"
                            class="w-12 h-12 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl dark:shadow-2xl text-slate-400 dark:text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 hover:scale-110 active:scale-95 transition-all group overflow-hidden relative">
                        <div class="absolute inset-0 bg-blue-50 dark:bg-blue-900/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <i data-lucide="arrow-left-right" class="w-5 h-5 relative group-hover:rotate-180 transition-transform duration-500"></i>
                    </button>
                </div>

                <!-- Right: To -->
                <div class="space-y-6 md:space-y-8">
                    <div class="flex items-center justify-between text-slate-400 dark:text-slate-600 font-bold tracking-widest text-[10px] uppercase bg-slate-50 dark:bg-slate-800/50 w-fit px-3 py-1 rounded-lg">
                        <div class="flex items-center gap-3">
                            <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                            <span>Converted Locations</span>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Custom Searchable Dropdown: To (Adds to list) -->
                        <div x-data="timezoneDropdown('to_timezones')" class="relative">
                            <!-- Multi-timezone Hidden Inputs -->
                            <template x-for="tzId in to_timezones" :key="'input-'+tzId">
                                <input type="hidden" name="to_timezones[]" :value="tzId">
                            </template>
                            
                            <div class="relative group">
                                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                                </div>
                                <input type="text" x-model="search" @focus="open = true; if(!isMulti) search = ''" @click.away="open = false; if(!isMulti) search = selectedData.city"
                                       @keydown.enter.prevent="if(filteredTimezones.length > 0) { select(filteredTimezones[0]); }"
                                       placeholder="Add another city or country..."
                                       class="w-full pl-14 pr-6 py-5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-lg font-bold text-slate-900 dark:text-white shadow-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            </div>

                            <!-- Dropdown Results -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute z-50 left-0 right-0 mt-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl shadow-2xl overflow-hidden max-h-[400px] flex flex-col">
                                <div class="overflow-y-auto py-2">
                                    <div x-show="filteredTimezones.length === 0" class="px-8 py-6 text-slate-400 italic text-sm text-center">No results found...</div>
                                    <template x-for="tz in filteredTimezones" :key="tz.id">
                                        <button type="button" @click="select(tz)"
                                                class="w-full flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors text-left group">
                                            <span x-text="tz.flag" class="text-2xl"></span>
                                            <div class="flex flex-col min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span x-text="tz.city" class="font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"></span>
                                                    <span x-text="tz.abbr" class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 uppercase"></span>
                                                </div>
                                                <span x-text="tz.country" class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider"></span>
                                            </div>
                                            <div x-show="to_timezones.includes(tz.id)" class="ml-auto">
                                                <i data-lucide="check" class="w-4 h-4 text-blue-600"></i>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                                            <!-- Favorite Toggle -->
                                            <button type="button" @click.stop="toggleFavorite(tz.id)" 
                                                    class="ml-2 p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                                <svg class="w-5 h-5" :class="isFavorite(tz.id) ? 'fill-yellow-400 text-yellow-400' : 'text-slate-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                                </svg>
                                            </button>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Quick Select Chips: Favorites & Recents -->
                            <div class="mt-4 flex flex-wrap gap-2 px-6">
                                <template x-for="tzId in favorites" :key="'fav-to-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-1.5 px-3 py-1.5 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-100 dark:border-yellow-900/30 rounded-full text-[10px] font-bold text-yellow-700 dark:text-yellow-500 hover:scale-105 transition-transform">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                                <template x-for="tzId in recents.slice(0, 5)" :key="'rec-to-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-full text-[10px] font-bold text-slate-500 dark:text-slate-400 hover:scale-105 transition-transform">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Selected Timezones List -->
                        <div class="space-y-3">
                            <template x-for="(tzId, index) in to_timezones" :key="tzId">
                                <div class="flex items-center justify-between p-5 bg-slate-50/50 dark:bg-slate-800/30 rounded-3xl border border-slate-100 dark:border-slate-700 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg">
                                    <div class="flex items-center gap-4">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag" class="text-3xl"></span>
                                        <div class="flex flex-col">
                                            <div class="flex items-center gap-2">
                                                <span x-text="timezones.find(t => t.id === tzId)?.city" class="font-bold text-slate-900 dark:text-white"></span>
                                                <span x-text="calculateLiveResult(tzId).emoji" class="text-sm"></span>
                                            </div>
                                            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                                <span x-text="timezones.find(t => t.id === tzId)?.abbr"></span>
                                                <span>•</span>
                                                <span x-text="timezones.find(t => t.id === tzId)?.country"></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center gap-6">
                                        <div class="text-right">
                                            <div x-text="calculateLiveResult(tzId).time" class="text-xl font-black text-blue-600 dark:text-blue-400 tabular-nums"></div>
                                            <div x-show="calculateLiveResult(tzId).dayWarning" 
                                                 x-text="calculateLiveResult(tzId).dayWarning"
                                                 :class="calculateLiveResult(tzId).dayWarningColor"
                                                 class="text-[10px] font-bold uppercase tracking-tighter"></div>
                                        </div>
                                        
                                        <button type="button" @click="removeTimezone(index)" x-show="to_timezones.length > 1"
                                                class="opacity-0 group-hover:opacity-100 p-2 text-slate-300 hover:text-red-500 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Favorite Countries / Quick Select -->
            <div class="pt-8 border-t border-slate-50 dark:border-slate-800">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6 text-center">Quick Add Popular</h3>
                <div class="flex flex-wrap justify-center gap-3">
                    <template x-for="tz in popularTimezones" :key="tz.id">
                        <button type="button" @click="addTimezone(tz.id)"
                                :class="to_timezones.includes(tz.id) ? 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400' : 'bg-white dark:bg-slate-800 border-slate-100 dark:border-slate-700 text-slate-600 dark:text-slate-400'"
                                class="flex items-center gap-2 px-4 py-3 rounded-2xl border font-bold text-sm transition-all hover:scale-105 active:scale-95 shadow-sm">
                            <span x-text="tz.flag"></span>
                            <span x-text="tz.city"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Convert Button -->
            <div class="pt-8 md:pt-12">
                <button type="submit" 
                        class="w-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 py-6 rounded-[2rem] text-xl font-black hover:bg-blue-600 dark:hover:bg-blue-400 hover:text-white dark:hover:text-slate-900 transition-all duration-300 shadow-[0_20px_40px_-10px_rgba(0,0,0,0.1)] hover:shadow-[0_25px_50px_-12px_rgba(37,99,235,0.25)] hover:-translate-y-1 flex items-center justify-center gap-4 group">
                    <span>CONVERT NOW</span>
                    <i data-lucide="arrow-right" class="w-6 h-6 group-hover:translate-x-2 transition-transform"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- AdSense Placeholder (Visible in code only as requested) -->
    @if(false)
    <div class="mt-16 mb-24 md:mb-16 p-8 bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 rounded-[2.5rem] text-center">
        <span class="text-[10px] uppercase tracking-widest font-bold text-slate-300 dark:text-slate-700 mb-4 block">ADVERTISEMENT</span>
        <div class="h-24 flex items-center justify-center text-slate-200 dark:text-slate-800 italic font-medium">
            Google AdSense Space
        </div>
    </div>
    @endif
</div>

<script>
    function converterApp(timezones) {
        return {
            timezones: timezones,
            from_timezone: '{{ date_default_timezone_get() }}',
            to_timezones: ['UTC'],
            userCountry: '',
            date: '{{ date('Y-m-d') }}',
            hour: '{{ date('h') }}',
            minute: '{{ date('i') }}',
            ampm: '{{ date('A') }}',
            popularTimezones: [],
            favorites: [],
            recents: [],

            init() {
                // Try to detect user location and current time
                const now = new Date();
                const userTz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                
                // Set current time parts
                this.hour = now.getHours() % 12 || 12;
                this.minute = String(now.getMinutes()).padStart(2, '0');
                this.ampm = now.getHours() >= 12 ? 'PM' : 'AM';
                this.date = now.toISOString().split('T')[0];

                const match = this.timezones.find(t => t.id === userTz);
                if (match) {
                    this.userCountry = match.country_code;
                    this.from_timezone = userTz;
                }

                // Load from LocalStorage
                const savedFrom = localStorage.getItem('from_timezone');
                const savedTo = localStorage.getItem('to_timezones');
                const savedFavs = localStorage.getItem('favorite_timezones');
                const savedRecents = localStorage.getItem('recent_timezones');

                if (savedFrom) this.from_timezone = savedFrom;
                if (savedTo) {
                    try {
                        this.to_timezones = JSON.parse(savedTo);
                        if (!Array.isArray(this.to_timezones)) this.to_timezones = ['UTC'];
                    } catch(e) { this.to_timezones = ['UTC']; }
                }
                if (savedFavs) {
                    try { this.favorites = JSON.parse(savedFavs); } catch(e) { this.favorites = []; }
                }
                if (savedRecents) {
                    try { this.recents = JSON.parse(savedRecents); } catch(e) { this.recents = []; }
                }

                // Initialize Popular
                this.popularTimezones = this.timezones.filter(t => t.popular).slice(0, 12);

                // Initialize Flatpickr
                flatpickr("#date-picker", {
                    defaultDate: this.date,
                    onChange: (selectedDates, dateStr) => {
                        this.date = dateStr;
                    },
                    altInput: true,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    disableMobile: "true"
                });

                // Watch for changes and save
                this.$watch('from_timezone', val => {
                    localStorage.setItem('from_timezone', val);
                    this.addToRecents(val);
                });
                this.$watch('to_timezones', val => {
                    localStorage.setItem('to_timezones', JSON.stringify(val));
                    val.forEach(tz => this.addToRecents(tz));
                });
                this.$watch('favorites', val => localStorage.setItem('favorite_timezones', JSON.stringify(val)));
                this.$watch('recents', val => localStorage.setItem('recent_timezones', JSON.stringify(val)));
            },

            addToRecents(tzId) {
                if (!tzId) return;
                this.recents = [tzId, ...this.recents.filter(id => id !== tzId)].slice(0, 10);
            },

            toggleFavorite(tzId) {
                if (this.favorites.includes(tzId)) {
                    this.favorites = this.favorites.filter(id => id !== tzId);
                } else {
                    this.favorites.push(tzId);
                }
            },

            isFavorite(tzId) {
                return this.favorites.includes(tzId);
            },

            addTimezone(tzId) {
                if (!this.to_timezones.includes(tzId)) {
                    this.to_timezones.push(tzId);
                }
                this.addToRecents(tzId);
            },

            removeTimezone(index) {
                if (this.to_timezones.length > 1) {
                    this.to_timezones.splice(index, 1);
                }
            },

            swap() {
                // Swap with the first to_timezone
                let temp = this.from_timezone;
                this.from_timezone = this.to_timezones[0];
                this.to_timezones[0] = temp;
                
                this.$dispatch('tz-updated', { name: 'from_timezone', value: this.from_timezone });
            },

            calculateLiveResult(to_timezone) {
                try {
                    // 1. Get input values
                    let h = parseInt(this.hour);
                    if (this.ampm === 'PM' && h < 12) h += 12;
                    if (this.ampm === 'AM' && h === 12) h = 0;
                    const m = parseInt(this.minute) || 0;
                    const [year, month, day] = this.date.split('-').map(Number);

                    // 2. Get UTC time for the source time in the source timezone
                    const getUtcDate = (year, month, day, hour, minute, timeZone) => {
                    const date = new Date(Date.UTC(year, month - 1, day, hour, minute));
                    const formatter = new Intl.DateTimeFormat('en-US', {
                        timeZone,
                        year: 'numeric', month: 'numeric', day: 'numeric',
                        hour: 'numeric', minute: 'numeric', second: 'numeric',
                        hour12: false
                    });
                    const parts = formatter.formatToParts(date);
                    const map = Object.fromEntries(parts.map(p => [p.type, p.value]));
                    
                    // Fix for browsers that return "24" for midnight
                    let h = parseInt(map.hour);
                    if (h === 24) h = 0;
                    
                    const formattedDate = new Date(Date.UTC(parseInt(map.year), parseInt(map.month) - 1, parseInt(map.day), h, parseInt(map.minute)));
                    const offset = formattedDate.getTime() - date.getTime();
                    return new Date(date.getTime() - offset);
                };

                    const utcDate = getUtcDate(year, month, day, h, m, this.from_timezone);

                    // 3. Format for the target timezone
                    const targetFormatter = new Intl.DateTimeFormat('en-US', {
                        timeZone: to_timezone,
                        hour: 'numeric', minute: '2-digit', hour12: true
                    });
                    const timeStr = targetFormatter.format(utcDate);
                    
                    // 4. Day calculation using formatted strings for consistency
                    const getDayStr = (tz, date) => {
                        return new Intl.DateTimeFormat('en-US', { 
                            timeZone: tz, 
                            year: 'numeric', month: 'numeric', day: 'numeric' 
                        }).format(date);
                    };

                    const sourceDateStr = getDayStr(this.from_timezone, utcDate);
                    const targetDateStrFormatted = getDayStr(to_timezone, utcDate);
                    
                    const sDate = new Date(sourceDateStr);
                    const tDate = new Date(targetDateStrFormatted);
                    const diffDays = Math.round((tDate - sDate) / (1000 * 60 * 60 * 24));
                    
                    let dayWarning = '';
                    let dayWarningColor = 'text-slate-400';
                    if (diffDays > 0) {
                        dayWarning = 'Tomorrow';
                        dayWarningColor = 'text-blue-600 dark:text-blue-400';
                    } else if (diffDays < 0) {
                        dayWarning = 'Yesterday';
                        dayWarningColor = 'text-amber-600 dark:text-amber-400';
                    }

                    return {
                        time: timeStr,
                        dayWarning: dayWarning,
                        dayWarningColor: dayWarningColor,
                        emoji: this.getEmojiClock(utcDate.getUTCHours())
                    };
                } catch (e) {
                    return { time: '--:--', dayWarning: '', dayWarningColor: '', emoji: '⏰' };
                }
            },

            getEmojiClock(hour) {
                const clocks = ['🕛', '🕐', '🕑', '🕒', '🕓', '🕔', '🕕', '🕖', '🕗', '🕘', '🕙', '🕚'];
                return clocks[hour % 12] || '⏰';
            },
        }
    }

    function timezoneDropdown(name) {
        return {
            open: false,
            search: '',
            name: name,
            get isMulti() {
                return Array.isArray(this.$data[this.name]);
            },
            get selected() {
                return this.$data[this.name];
            },
            set selected(val) {
                this.$data[this.name] = val;
            },
            get selectedData() {
                if (this.isMulti) return null;
                return this.timezones.find(t => t.id === this.selected) || this.timezones[0];
            },
            get filteredTimezones() {
                const s = this.search.toLowerCase().trim();
                const terms = s === '' ? [] : s.split(/\s+/);
                
                return this.timezones
                    .filter(t => terms.every(term => t.search.includes(term)))
                    .map(t => {
                        let score = 0;
                        
                        // Priority 1: User Location
                        if (this.userCountry && t.country_code === this.userCountry) score += 20;
                        
                        // Priority 2: Popular Countries
                        if (t.popular) score += 10;
                        
                        // Priority 3: Match Quality
                        if (terms.length > 0) {
                            const firstTerm = terms[0];
                            const cityLower = t.city.toLowerCase();
                            const countryLower = t.country.toLowerCase();
                            
                            if (cityLower.startsWith(firstTerm)) score += 30;
                            else if (cityLower.includes(firstTerm)) score += 15;
                            else if (countryLower.startsWith(firstTerm)) score += 10;
                        }
                        
                        return { ...t, score };
                    })
                    .sort((a, b) => b.score - a.score || a.city.localeCompare(b.city))
                    .slice(0, 50);
            },
            select(tz) {
                if (this.isMulti) {
                    this.addTimezone(tz.id);
                } else {
                    this.selected = tz.id;
                    this.$dispatch('tz-updated', { name: this.name, value: tz.id });
                }
                this.search = '';
                this.open = false;
            },
            init() {
                // Set initial search value to the city name
                if (this.selectedData && !this.isMulti) {
                    this.search = this.selectedData.city;
                }

                this.$el.addEventListener('tz-updated', (e) => {
                    if (e.detail.name === this.name && !this.isMulti) {
                        this.search = this.selectedData.city;
                    }
                });
            }
        }
    }
</script>
@endsection
