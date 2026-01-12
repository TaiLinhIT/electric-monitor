@vite(['resources/css/app.css', 'resources/js/app.js'])

{{-- 1. Tích hợp Favicon --}}
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Roboto+Mono:wght@500;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
    .mono { font-family: 'Roboto Mono', monospace; }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #0f172a; }
    ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #475569; }
</style>

<div class="min-h-screen bg-slate-950 p-6 text-slate-200">

    @php
        $totalDevices = count($devices);
        $collection = collect($devices);
        $runningCount = $collection->where('status', 'Running')->count();
        $stoppedCount = $totalDevices - $runningCount;
    @endphp

    <div class="sticky top-0 z-50 bg-slate-950/95 backdrop-blur-md -mx-6 -mt-6 px-6 pt-6 pb-2 mb-6 border-b border-slate-800 shadow-2xl">

        <header class="mb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    <span class="text-yellow-400">⚡</span> AEMS Dashboard
                </h1>
                {{-- Đa ngôn ngữ: Tiêu đề --}}
                <p class="text-sm text-slate-400">{{ __('messages.dashboard_title') }} v2.0</p>
            </div>

            <div class="flex gap-3">
                {{-- 2. Bộ chuyển đổi ngôn ngữ (UI) --}}
                <div class="flex bg-slate-900 border border-slate-700 rounded-lg p-1 text-[10px] font-bold shadow-inner">
                    <a href="?lang=vi" class="px-3 py-1.5 {{ app()->getLocale() == 'vi' ? 'bg-blue-600 text-white' : 'text-slate-500 hover:text-slate-300' }} rounded transition-all">VI</a>
                    <a href="?lang=en" class="px-3 py-1.5 {{ app()->getLocale() == 'en' ? 'bg-blue-600 text-white' : 'text-slate-500 hover:text-slate-300' }} rounded ml-1 transition-all">EN</a>
                </div>

                <div class="bg-slate-900 border border-slate-700 rounded-lg p-1 flex items-center text-xs shadow-inner">
                    <div class="px-3 py-1.5 border-r border-slate-700">
                        <span class="text-slate-400 block text-[10px] uppercase">{{ __('messages.total_devices') }}</span>
                        <span class="text-white font-bold text-sm">{{ $totalDevices }}</span>
                    </div>
                    <div class="px-3 py-1.5 border-r border-slate-700">
                        <span class="text-slate-400 block text-[10px] uppercase">{{ __('messages.running') }}</span>
                        <span class="text-emerald-400 font-bold text-sm flex items-center gap-1">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            {{ $runningCount }}
                        </span>
                    </div>
                    <div class="px-3 py-1.5">
                        <span class="text-slate-400 block text-[10px] uppercase">{{ __('messages.stopped') }}</span>
                        <span class="text-red-400 font-bold text-sm">{{ $stoppedCount }}</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex flex-wrap items-center justify-between gap-4 bg-slate-900 p-3 rounded-xl border border-slate-800">
            <div class="flex flex-wrap items-center gap-3 flex-1">
                <div class="relative w-full md:w-64">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" id="searchInput" class="bg-slate-950 border border-slate-700 text-slate-200 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 outline-none transition-all" placeholder="{{ __('messages.search_placeholder') }}">
                </div>

                <div class="relative">
                    <select id="statusFilter" class="bg-slate-950 border border-slate-700 text-slate-200 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 pr-8 outline-none appearance-none cursor-pointer min-w-[150px]">
                        <option value="all">{{ __('messages.filter_all') }}</option>
                        <option value="Running">{{ __('messages.filter_running') }}</option>
                        <option value="Stop">{{ __('messages.filter_stop') }}</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2">
                <button onclick="window.location.reload()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 p-2.5 rounded-lg border border-slate-700 transition-colors" title="{{ __('messages.refresh') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </button>
                <button class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold py-2.5 px-4 rounded-lg transition-all shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    {{ __('messages.add_new') }}
                </button>
            </div>
        </div>
    </div>

    <div class="space-y-6 pt-2">
        @if(isset($devices) && count($devices) > 0)
            <div id="deviceContainer" class="space-y-6">
                @foreach($devices as $device)
                    <div class="device-card bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:border-slate-600 transition-all duration-300 shadow-xl"
                         data-name="{{ strtolower($device['name']) }}"
                         data-status="{{ $device['status'] ?? 'Stop' }}">

                        <div class="flex flex-col lg:flex-row">
                            {{-- Cột 1: Thông tin máy --}}
                            <div class="p-6 lg:w-72 border-b lg:border-b-0 lg:border-r border-slate-800 bg-slate-900/80 flex flex-col justify-between">
                                <div>
                                    <div class="text-[10px] font-bold text-blue-500 mono uppercase tracking-tighter">ID: {{ $device['devid'] }}</div>
                                    <h3 class="text-xl font-bold text-white mt-1 mb-3">{{ $device['name'] }}</h3>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-widest {{ ($device['status'] ?? 'Stop') === 'Running' ? 'text-emerald-400' : 'text-red-400' }}">
                                            {{ ($device['status'] ?? 'Stop') === 'Running' ? __('messages.running') : __('messages.stopped') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Cột 2: Thông số kỹ thuật --}}
                            <div class="flex-1 p-6 flex flex-col gap-6">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                    <div class="space-y-3">
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest flex items-center gap-2"><span class="w-1 h-3 bg-blue-500 rounded-full"></span> {{ __('messages.voltage') }} (V)</p>
                                        <div class="space-y-2">
                                            <div class="flex justify-between items-baseline border-b border-slate-800/50 pb-1"><span class="text-red-500 font-bold text-[10px]">Ua</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Ua'] ?? 0, 1) }}</b></div>
                                            <div class="flex justify-between items-baseline border-b border-slate-800/50 pb-1"><span class="text-yellow-500 font-bold text-[10px]">Ub</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Ub'] ?? 0, 1) }}</b></div>
                                            <div class="flex justify-between items-baseline pb-1"><span class="text-blue-500 font-bold text-[10px]">Uc</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Uc'] ?? 0, 1) }}</b></div>
                                        </div>
                                    </div>
                                    <div class="space-y-3 md:border-l md:border-slate-800 md:pl-8">
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest flex items-center gap-2"><span class="w-1 h-3 bg-emerald-500 rounded-full"></span> {{ __('messages.current') }} (A)</p>
                                        <div class="space-y-2">
                                            <div class="flex justify-between items-baseline border-b border-slate-800/50 pb-1"><span class="text-red-500 font-bold text-[10px]">Ia</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Ia'] ?? 0, 2) }}</b></div>
                                            <div class="flex justify-between items-baseline border-b border-slate-800/50 pb-1"><span class="text-yellow-500 font-bold text-[10px]">Ib</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Ib'] ?? 0, 2) }}</b></div>
                                            <div class="flex justify-between items-baseline pb-1"><span class="text-blue-500 font-bold text-[10px]">Ic</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Ic'] ?? 0, 2) }}</b></div>
                                        </div>
                                    </div>
                                    <div class="space-y-3 md:border-l md:border-slate-800 md:pl-8">
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest flex items-center gap-2"><span class="w-1 h-3 bg-purple-500 rounded-full"></span> {{ __('messages.power') }} (kW)</p>
                                        <div class="space-y-2">
                                            <div class="flex justify-between items-baseline border-b border-slate-800/50 pb-1"><span class="text-red-500 font-bold text-[10px]">Pa</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Pa'] ?? 0, 2) }}</b></div>
                                            <div class="flex justify-between items-baseline border-b border-slate-800/50 pb-1"><span class="text-yellow-500 font-bold text-[10px]">Pb</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Pb'] ?? 0, 2) }}</b></div>
                                            <div class="flex justify-between items-baseline pb-1"><span class="text-blue-500 font-bold text-[10px]">Pc</span><b class="mono text-lg text-slate-100">{{ number_format($device['values']['Pc'] ?? 0, 2) }}</b></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Thống kê Usage --}}
                                <div class="grid grid-cols-3 gap-4 bg-slate-950/50 rounded-xl p-4 border border-slate-800 shadow-inner">
                                    <div class="text-center">
                                        <p class="text-[9px] text-slate-500 uppercase font-bold tracking-widest mb-1">{{ __('messages.usage_day') }}</p>
                                        <div class="flex items-center justify-center gap-1">
                                            <span class="text-xl font-bold text-emerald-400 mono">{{ number_format($device['usage']['day'] ?? 0, 1) }}</span>
                                            <span class="text-[10px] text-slate-600">kWh</span>
                                        </div>
                                    </div>
                                    <div class="text-center border-l border-slate-800">
                                        <p class="text-[9px] text-slate-500 uppercase font-bold tracking-widest mb-1">{{ __('messages.usage_month') }}</p>
                                        <div class="flex items-center justify-center gap-1">
                                            <span class="text-xl font-bold text-blue-400 mono">{{ number_format($device['usage']['month'] ?? 0, 1) }}</span>
                                            <span class="text-[10px] text-slate-600">kWh</span>
                                        </div>
                                    </div>
                                    <div class="text-center border-l border-slate-800">
                                        <p class="text-[9px] text-slate-500 uppercase font-bold tracking-widest mb-1">{{ __('messages.usage_year') }}</p>
                                        <div class="flex items-center justify-center gap-1">
                                            <span class="text-xl font-bold text-purple-400 mono">{{ number_format($device['usage']['year'] ?? 0, 1) }}</span>
                                            <span class="text-[10px] text-slate-600">kWh</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Cột 3: Tổng năng lượng --}}
                            <div class="p-6 lg:w-80 bg-slate-800/40 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-slate-800">
                                <div>
                                    <div class="text-[10px] text-blue-400 font-bold uppercase tracking-widest mb-1 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                        {{ __('messages.total_energy') }}
                                    </div>
                                    <div class="text-3xl font-bold text-yellow-400 mono tracking-tighter">
                                        @php $totalEnergy = ($device['values']['Imp'] ?? 0) + ($device['values']['Exp'] ?? 0); @endphp
                                        {{ number_format($totalEnergy, 1) }} <span class="text-sm font-normal text-slate-500">kWh</span>
                                    </div>
                                </div>

                                <div class="mt-6 space-y-3">
                                    <div class="flex justify-between text-[11px] border-t border-slate-700 pt-3">
                                        <span class="text-slate-500 uppercase tracking-tighter font-semibold">{{ __('messages.active_power') }}</span>
                                        <span class="mono text-slate-300 font-bold">{{ number_format($device['values']['Pt'] ?? 0, 2) }} kW</span>
                                    </div>
                                    <div class="text-[10px] text-slate-600 italic text-right mt-2 flex items-center justify-end gap-1">
                                        <span class="mono">{{ $device['last_update'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Màn hình khi không có dữ liệu --}}
            <div class="text-center p-20 text-slate-500 bg-slate-900/50 rounded-2xl border border-slate-800">
                <svg class="w-12 h-12 mx-auto mb-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="text-lg font-medium text-slate-300">{{ __('messages.no_data') }}</h3>
                <p class="text-sm">{{ __('messages.no_data_sub') }}</p>
            </div>
        @endif
    </div>
</div>

<script>
    // Hàm lọc thiết bị
    window.filterDevices = function() {
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const deviceCards = document.querySelectorAll('.device-card');

        if (!searchInput || !statusFilter) return;

        const searchTerm = searchInput.value.toLowerCase().trim();
        const statusTerm = statusFilter.value;

        deviceCards.forEach(card => {
            const deviceName = (card.getAttribute('data-name') || '').toLowerCase();
            const deviceStatus = card.getAttribute('data-status') || '';
            const matchesSearch = deviceName.includes(searchTerm);
            const matchesStatus = (statusTerm === 'all' || deviceStatus === statusTerm);
            card.style.display = (matchesSearch && matchesStatus) ? 'block' : 'none';
        });
    }

    // Hàm tự động cập nhật Dashboard
    window.updateDashboard = function() {
        // Lấy tham số lang hiện tại để fetch đúng ngôn ngữ
        const urlParams = new URLSearchParams(window.location.search);
        const lang = urlParams.get('lang') || '';
        const fetchUrl = window.location.pathname + (lang ? '?lang=' + lang : '');

        fetch(fetchUrl)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newContainer = doc.getElementById('deviceContainer');
                const oldContainer = document.getElementById('deviceContainer');
                if (newContainer && oldContainer) {
                    oldContainer.innerHTML = newContainer.innerHTML;
                }

                const newStats = doc.querySelector('header .bg-slate-900');
                const oldStats = document.querySelector('header .bg-slate-900');
                if (newStats && oldStats) {
                    oldStats.innerHTML = newStats.innerHTML;
                }

                window.filterDevices();
            })
            .catch(err => console.error('Error auto-updating:', err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');

        if (searchInput) searchInput.addEventListener('input', window.filterDevices);
        if (statusFilter) statusFilter.addEventListener('change', window.filterDevices);

        setInterval(window.updateDashboard, 10000);
    });
</script>
