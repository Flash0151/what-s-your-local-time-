@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto" x-data="converterApp({{ json_encode($timezones) }})">
    <!-- Hero Section -->
    <div class="text-center mb-12 md:mb-16">
        <div class="inline-flex flex-col items-center">
            <span class="text-[10px] md:text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.5em] mb-4">What's your</span>
            <h1 class="text-4xl sm:text-6xl md:text-8xl font-black text-slate-900 dark:text-white tracking-tighter flex items-center justify-center gap-2 md:gap-4 leading-none">
                <span>L</span>
                <div class="relative w-[0.85em] h-[0.85em] flex items-center justify-center">
                    <svg class="w-full h-full text-blue-600 dark:text-blue-400 drop-shadow-[0_0_15px_rgba(37,99,235,0.2)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="12" x2="12" y2="6" class="animate-minute"></line>
                        <line x1="12" y1="12" x2="16" y2="12" class="animate-hour"></line>
                    </svg>
                </div>
                <span>CAL TIME</span>
                <span class="text-blue-600 dark:text-blue-400 relative flex items-center ml-1 md:ml-2">
                    <svg class="w-[0.5em] h-[0.7em] md:w-[0.6em] md:h-[0.8em]" viewBox="0 0 24 32" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 28v.01M12 4c5 0 8 3 8 7 0 5-8 7-8 12" />
                        <path d="M12 11l3 2" class="opacity-40" stroke-width="3" />
                    </svg>
                </span>
            </h1>
        </div>
        <p class="text-base md:text-xl text-slate-500 dark:text-slate-400 font-medium max-w-2xl mx-auto mt-6 md:mt-8 px-6">
            The simplest way to convert and share meeting times across timezones.
        </p>
    </div>

    <!-- Main Converter Card -->
    <form action="{{ route('convert') }}" method="POST" class="relative">
        @csrf
        <div class="bg-white dark:bg-slate-900/55 backdrop-blur-2xl rounded-[2.5rem] md:rounded-[4rem]
                    shadow-[0_40px_120px_-25px_rgba(0,0,0,0.18)] dark:shadow-[0_40px_120px_-25px_rgba(0,0,0,0.65)]
                    p-8 sm:p-12 md:p-20 border border-white/60 dark:border-slate-800/60 transition-all duration-700
                    relative overflow-hidden group/card">
            <!-- Subtle Glow Effect -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/5 dark:bg-blue-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-blue-500/10 transition-colors duration-700"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/5 dark:bg-indigo-400/5 blur-[100px] rounded-full pointer-events-none group-hover/card:bg-indigo-500/10 transition-colors duration-700"></div>

            <div class="space-y-16 md:space-y-24 relative z-10">
                <!-- Two Column Comparison Input -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 md:gap-24 items-start relative">
                <!-- Left: From -->
                <div class="space-y-8">
                    <div class="flex items-center gap-3 text-blue-600 dark:text-blue-400 font-bold tracking-widest text-xs uppercase">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Your Location</span>
                    </div>
                    
                    <div class="space-y-6">
                        <!-- Custom Searchable Dropdown: From -->
                        <div x-data="timezoneDropdown('from_timezone')" class="relative">
                            <input type="hidden" name="from_timezone" :value="selected">
                            <div class="relative group">
                                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" x-model="search" @focus="open = true; if(!isMulti) search = ''" @click.away="open = false; if(!isMulti) search = selectedData.city"
                                       @keydown.enter.prevent="if(filteredTimezones.length > 0) select(filteredTimezones[0])"
                                       placeholder="Search city or country..."
                                       class="w-full pl-16 pr-6 py-6 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-[2.2rem]
                                              text-xl font-black text-slate-900 dark:text-white shadow-[0_12px_35px_-15px_rgba(0,0,0,0.08)]
                                              focus:shadow-[0_20px_50px_-20px_rgba(37,99,235,0.18)] focus:border-blue-500/40 transition-all outline-none">
                            </div>

                            <!-- Dropdown Results -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute z-[110] left-0 right-0 mt-4 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-[2.5rem]
                                        shadow-[0_30px_70px_-25px_rgba(0,0,0,0.25)] dark:shadow-[0_30px_70px_-25px_rgba(0,0,0,0.75)]
                                        overflow-hidden max-h-[400px] flex flex-col backdrop-blur-xl">
                                <div class="overflow-y-auto py-4">
                                    <div x-show="filteredTimezones.length === 0" class="px-8 py-4 text-slate-400 italic text-sm">No results found...</div>
                                    <template x-for="tz in filteredTimezones" :key="tz.id">
                                        <button type="button" @click="select(tz)"
                                                class="w-full flex items-center gap-4 px-8 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-all text-left group">
                                            <span x-text="tz.flag" class="text-3xl filter grayscale group-hover:grayscale-0 transition-all"></span>
                                            <div class="flex flex-col min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span x-text="tz.city" class="font-black text-slate-900 dark:text-white text-lg group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"></span>
                                                    <span x-text="tz.abbr" class="text-[10px] font-black px-2 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500 uppercase tracking-tighter"></span>
                                                </div>
                                                <span x-text="tz.country" class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]"></span>
                                            </div>
                                            <div x-show="selected === tz.id" class="ml-auto">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 shadow-[0_0_10px_rgba(37,99,235,0.5)]"></div>
                                            </div>
                                            <!-- Favorite Toggle -->
                                            <button type="button" @click.stop="toggleFavorite(tz.id)" 
                                                    class="ml-2 p-2 rounded-xl hover:bg-white dark:hover:bg-slate-700 shadow-sm transition-all active:scale-90">
                                                <svg class="w-5 h-5" :class="isFavorite(tz.id) ? 'fill-yellow-400 text-yellow-400' : 'text-slate-200 dark:text-slate-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                                </svg>
                                            </button>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            
                            <!-- Quick Select Chips: Favorites & Recents -->
                            <div class="mt-6 flex flex-wrap gap-3 px-6">
                                <template x-for="tzId in favorites" :key="'fav-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-2.5 px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-[10px] font-black text-slate-600 dark:text-slate-300 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-[0_10px_20px_-5px_rgba(37,99,235,0.15)] dark:hover:shadow-[0_10px_20px_-5px_rgba(37,99,235,0.3)] transition-all active:scale-90 group">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag" class="text-base filter grayscale group-hover:grayscale-0 transition-all"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                                <template x-for="tzId in recents.slice(0, 4)" :key="'rec-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-2.5 px-4 py-2.5 bg-slate-50 dark:bg-slate-800/40 border border-slate-200/50 dark:border-slate-700/30 rounded-2xl text-[10px] font-black text-slate-400 dark:text-slate-500 hover:border-blue-500/50 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-[0_10px_20px_-5px_rgba(37,99,235,0.1)] transition-all active:scale-90 group">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag" class="text-base filter grayscale group-hover:grayscale-0 transition-all"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                            </div>
                        
                        <!-- Current Selection Display (Small) -->
                        <div x-show="!open" class="mt-6 ml-6 flex items-center gap-4 text-slate-400 dark:text-slate-500">
                            <div class="relative flex items-center justify-center">
                                <span x-text="selectedData.flag" class="text-3xl"></span>
                                <div class="absolute -bottom-1 -right-1 bg-white dark:bg-slate-800 rounded-full p-1 shadow-md border border-slate-100 dark:border-slate-700">
                                    <svg class="w-3 h-3 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <span x-text="selectedData.city" class="text-sm font-black text-slate-900 dark:text-white"></span>
                                    <span x-text="selectedData.abbr" class="text-[10px] font-black px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 uppercase tracking-tighter"></span>
                                </div>
                                <span x-text="selectedData.country" class="text-[9px] font-bold uppercase tracking-[0.2em] opacity-60"></span>
                            </div>
                            <span class="text-[10px] uppercase tracking-widest font-black opacity-20 ml-auto mr-6">Selected</span>
                        </div>
                        

                            <div class="flex flex-col md:flex-row gap-6 md:gap-4">
                            <div class="flex-1 space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-6">Date</label>
                                <div class="relative group">
                                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 group-focus-within:text-blue-600 transition-colors pointer-events-none z-10">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <input type="text" name="date" x-model="date" id="date-picker" required
                                           class="w-full pl-14 pr-8 py-5 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-slate-900 dark:text-white font-black text-lg focus:bg-white dark:focus:bg-slate-900/70 focus:shadow-[0_20px_40px_-15px_rgba(37,99,235,0.12)] focus:border-blue-500/40 transition-all outline-none cursor-pointer">
                                </div>
                            </div>
                            <div class="flex-[1.5] space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-6">Time</label>
                                <div class="flex gap-1 p-1.5 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-2xl group-focus-within:border-blue-500/40 group-focus-within:bg-white dark:group-focus-within:bg-slate-900/70 transition-all">
                                    <input type="text" name="hour" x-model="hour" @input="hour = hour.replace(/[^0-9]/g, '').slice(0, 2); if(parseInt(hour) > 12) hour = '12'; if(parseInt(hour) === 0) hour = '01'" 
                                           placeholder="12" maxlength="2" required 
                                           class="flex-1 bg-transparent py-3.5 text-slate-900 dark:text-white font-black text-lg outline-none text-center appearance-none cursor-text w-12">
                                    <span class="py-3.5 text-slate-300 dark:text-slate-600 font-black text-lg">:</span>
                                    <input type="text" name="minute" x-model="minute" @input="minute = minute.replace(/[^0-9]/g, '').slice(0, 2); if(parseInt(minute) > 59) minute = '59'" 
                                           @blur="minute = minute.padStart(2, '0')"
                                           placeholder="00" maxlength="2" required 
                                           class="flex-1 bg-transparent py-3.5 text-slate-900 dark:text-white font-black text-lg outline-none text-center appearance-none cursor-text w-12">
                                    <select name="ampm" x-model="ampm" required class="flex-1 bg-blue-600 text-white py-3.5 px-4 rounded-xl font-black text-sm outline-none text-center appearance-none cursor-pointer hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all active:scale-95">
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
                            class="w-14 h-14 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-full flex items-center justify-center shadow-xl dark:shadow-2xl text-slate-300 dark:text-slate-600 hover:text-blue-600 dark:hover:text-blue-400 hover:scale-110 active:scale-95 transition-all group">
                        <svg class="w-6 h-6 rotate-90 md:rotate-0 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </button>
                </div>

                <!-- Right: To -->
                <div class="space-y-8">
                    <div class="flex items-center justify-between text-slate-400 dark:text-slate-600 font-bold tracking-widest text-xs uppercase">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Converted Locations</span>
                        </div>
                        <span x-text="to_timezones.length + ' selected'"></span>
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
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </div>
                                <input type="text" x-model="search" @focus="open = true; if(!isMulti) search = ''" @click.away="open = false; if(!isMulti) search = selectedData.city"
                                       @keydown.enter.prevent="if(filteredTimezones.length > 0) { select(filteredTimezones[0]); }"
                                       placeholder="Add another city or country..."
                                       class="w-full pl-16 pr-6 py-6 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/60 rounded-[2.2rem]
                                              text-xl font-black text-slate-900 dark:text-white shadow-[0_12px_35px_-15px_rgba(0,0,0,0.08)]
                                              focus:shadow-[0_20px_50px_-20px_rgba(37,99,235,0.18)] focus:border-blue-500/40 transition-all outline-none">
                            </div>

                            <!-- Dropdown Results -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute z-[110] left-0 right-0 mt-4 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-[2.5rem]
                                        shadow-[0_30px_70px_-25px_rgba(0,0,0,0.25)] dark:shadow-[0_30px_70px_-25px_rgba(0,0,0,0.75)]
                                        overflow-hidden max-h-[400px] flex flex-col backdrop-blur-xl">
                                <div class="overflow-y-auto py-4">
                                    <div x-show="filteredTimezones.length === 0" class="px-8 py-4 text-slate-400 italic text-sm">No results found...</div>
                                    <template x-for="tz in filteredTimezones" :key="tz.id">
                                        <button type="button" @click="select(tz)"
                                                class="w-full flex items-center gap-4 px-8 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-all text-left group">
                                            <span x-text="tz.flag" class="text-3xl filter grayscale group-hover:grayscale-0 transition-all"></span>
                                            <div class="flex flex-col min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span x-text="tz.city" class="font-black text-slate-900 dark:text-white text-lg group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"></span>
                                                    <span x-text="tz.abbr" class="text-[10px] font-black px-2 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500 uppercase tracking-tighter"></span>
                                                </div>
                                                <span x-text="tz.country" class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]"></span>
                                            </div>
                                            <div x-show="to_timezones.includes(tz.id)" class="ml-auto">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 shadow-[0_0_10px_rgba(37,99,235,0.5)]"></div>
                                            </div>
                                            <!-- Favorite Toggle -->
                                            <button type="button" @click.stop="toggleFavorite(tz.id)" 
                                                    class="ml-2 p-2 rounded-xl hover:bg-white dark:hover:bg-slate-700 shadow-sm transition-all active:scale-90">
                                                <svg class="w-5 h-5" :class="isFavorite(tz.id) ? 'fill-yellow-400 text-yellow-400' : 'text-slate-200 dark:text-slate-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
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
                                            class="flex items-center gap-2 px-3 py-2 bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/50 rounded-2xl text-[10px] font-black text-slate-600 dark:text-slate-300 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-xl hover:shadow-blue-500/10 transition-all active:scale-95 group">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag" class="filter grayscale group-hover:grayscale-0 transition-all"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                                <template x-for="tzId in recents.slice(0, 5)" :key="'rec-to-'+tzId">
                                    <button type="button" @click="select(timezones.find(t => t.id === tzId))"
                                            class="flex items-center gap-2 px-3 py-2 bg-slate-100/50 dark:bg-slate-800/30 border border-slate-200/50 dark:border-slate-700/30 rounded-2xl text-[10px] font-black text-slate-400 dark:text-slate-500 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-xl hover:shadow-blue-500/10 transition-all active:scale-95 group">
                                        <span x-text="timezones.find(t => t.id === tzId)?.flag" class="filter grayscale group-hover:grayscale-0 transition-all"></span>
                                        <span x-text="timezones.find(t => t.id === tzId)?.city"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Selected Timezones List -->
                        <div class="space-y-4">
                            <template x-for="(tzId, index) in to_timezones" :key="tzId">
                                <div class="flex items-center justify-between p-6 bg-slate-50/50 dark:bg-slate-800/20 rounded-[2rem] border border-slate-200/50 dark:border-slate-700/30 group transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] dark:hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.3)] hover:border-blue-500/20">
                                    <div class="flex items-center gap-5">
                                        <div class="relative flex items-center justify-center">
                                            <span x-text="timezones.find(t => t.id === tzId)?.flag" class="text-4xl filter drop-shadow-sm group-hover:scale-110 transition-transform duration-300"></span>
                                            <div class="absolute -bottom-1 -right-1 bg-white dark:bg-slate-800 rounded-full p-1 shadow-md border border-slate-100 dark:border-slate-700">
                                                <svg class="w-3 h-3 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12 6 12 12 16 14"></polyline>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex flex-col">
                                            <div class="flex items-center gap-2">
                                                <span x-text="timezones.find(t => t.id === tzId)?.city" class="font-black text-slate-900 dark:text-white text-lg tracking-tight"></span>
                                                <!-- Dynamic Day/Night Icon -->
                                                <template x-if="calculateLiveResult(tzId).isNight">
                                                    <svg class="w-4 h-4 text-indigo-400 animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                                                    </svg>
                                                </template>
                                                <template x-if="!calculateLiveResult(tzId).isNight">
                                                    <svg class="w-4 h-4 text-amber-400 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="5"></circle>
                                                        <path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M17.66 6.34l1.42-1.42"></path>
                                                    </svg>
                                                </template>
                                            </div>
                                            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400 dark:text-slate-500">
                                                <span x-text="timezones.find(t => t.id === tzId)?.abbr"></span>
                                                <span class="opacity-30">•</span>
                                                <span x-text="timezones.find(t => t.id === tzId)?.country"></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center gap-8">
                                        <div class="text-right flex flex-col items-end">
                                            <div x-text="calculateLiveResult(tzId).time" class="text-2xl md:text-3xl font-black text-blue-600 dark:text-blue-400 tabular-nums tracking-tighter drop-shadow-sm"></div>
                                            <div x-show="calculateLiveResult(tzId).dayWarning" 
                                                 x-text="calculateLiveResult(tzId).dayWarning"
                                                 :class="calculateLiveResult(tzId).dayWarningColor"
                                                 class="text-[10px] font-black uppercase tracking-widest mt-1"></div>
                                        </div>
                                        
                                        <button type="button" @click="removeTimezone(index)" x-show="to_timezones.length > 1"
                                                class="opacity-0 group-hover:opacity-100 p-2.5 text-slate-300 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-all active:scale-90">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Favorite Countries / Quick Select -->
                <div class="pt-12 border-t border-slate-100 dark:border-slate-800/50">
                    <h3 class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.4em] mb-8 text-center">Quick Add Popular</h3>
                    <div class="flex flex-wrap justify-center gap-3">
                        <template x-for="tz in popularTimezones" :key="tz.id">
                            <button type="button" @click="addTimezone(tz.id)"
                                    :class="to_timezones.includes(tz.id) ? 'bg-blue-600 border-blue-600 text-white shadow-[0_15px_30px_-10px_rgba(37,99,235,0.4)] scale-105' : 'bg-white dark:bg-slate-800/40 border-slate-200 dark:border-slate-700/50 text-slate-600 dark:text-slate-400 hover:border-blue-500/50 hover:text-blue-600 dark:hover:text-blue-400 hover:shadow-xl hover:shadow-blue-500/5'"
                                    class="flex items-center gap-3 px-5 py-4 rounded-2xl border font-black text-sm transition-all hover:-translate-y-1 active:scale-95 group">
                                <span x-text="tz.flag" class="text-xl filter grayscale group-hover:grayscale-0 transition-all" :class="to_timezones.includes(tz.id) && 'grayscale-0'"></span>
                                <span x-text="tz.city"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-12 flex justify-center">
                    <button type="submit" 
                            class="w-full md:max-w-2xl bg-blue-600 dark:bg-blue-500 text-white py-8 px-10 md:px-16 rounded-[2.5rem] md:rounded-[3.5rem] font-black text-xl md:text-3xl tracking-tight transition-all duration-300 shadow-[0_20px_50px_-10px_rgba(37,99,235,0.45)] dark:shadow-[0_20px_50px_-10px_rgba(37,99,235,0.3)] hover:shadow-[0_30px_60px_-10px_rgba(37,99,235,0.55)] hover:-translate-y-1 active:scale-95 active:translate-y-[1px] flex items-center justify-between gap-6 group">
                        <div class="flex flex-col items-start text-left leading-[1.1]">
                            <span class="drop-shadow-sm">Convert & Create</span>
                            <span class="drop-shadow-sm">Share Link</span>
                        </div>
                        <svg class="w-8 h-8 md:w-10 md:h-10 group-hover:translate-x-3 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </form>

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
                // Reset feedback dismissal when starting fresh
                localStorage.removeItem('feedback_dismissed');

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

                    const targetHour = utcDate.getUTCHours();
                    const isNight = targetHour < 6 || targetHour >= 18;

                    return {
                        time: timeStr,
                        dayWarning: dayWarning,
                        dayWarningColor: dayWarningColor,
                        isNight: isNight
                    };
                } catch (e) {
                    return { time: '--:--', dayWarning: '', dayWarningColor: '', isNight: false };
                }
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
