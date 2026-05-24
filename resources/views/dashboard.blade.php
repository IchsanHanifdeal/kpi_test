<x-dashboard.main title="KPI Marketing Dashboard">

    @if(session('success'))
        <script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({title:'Berhasil!',text:"{{ session('success') }}",icon:'success',confirmButtonColor:'#3b82f6',buttonsStyling:true}));</script>
    @endif
    @if(session('error'))
        <script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({title:'Gagal!',text:"{{ session('error') }}",icon:'error',confirmButtonColor:'#ef4444'}));</script>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <div class="w-1 h-6 bg-primary rounded-full"></div>
                <h1 class="text-lg font-bold text-base-content font-[Onest] tracking-tight">KPI Marketing Analisis</h1>
            </div>
            <p class="text-sm text-base-content/50 pl-3">Pantau performa, pencapaian target, dan tingkat ketepatan waktu divisi marketing.</p>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-base-100 rounded-2xl border border-base-200 p-5 flex flex-col gap-3 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-base-content/50 tracking-wide uppercase">Total Karyawan</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-bold text-base-content font-[Onest] leading-none">{{ $company_stats['total_employees'] }}</p>
                <p class="text-xs text-base-content/40 mt-1.5">orang di divisi</p>
            </div>
        </div>

        <div class="bg-base-100 rounded-2xl border border-base-200 p-5 flex flex-col gap-3 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-base-content/50 tracking-wide uppercase">Total Tasklist</span>
                <div class="w-9 h-9 rounded-xl bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 text-violet-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-bold text-base-content font-[Onest] leading-none">{{ $company_stats['total_tasks'] }}</p>
                <p class="text-xs text-base-content/40 mt-1.5">total tugas</p>
            </div>
        </div>

        <div class="bg-base-100 rounded-2xl border border-base-200 p-5 flex flex-col gap-3 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-base-content/50 tracking-wide uppercase">Ontime Tasks</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-bold text-base-content font-[Onest] leading-none">{{ $company_stats['ontime_count'] }}</p>
                <p class="text-xs text-emerald-500 font-semibold mt-1.5">tepat waktu</p>
            </div>
        </div>

        <div class="bg-base-100 rounded-2xl border border-base-200 p-5 flex flex-col gap-3 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-base-content/50 tracking-wide uppercase">Ontime Rate</span>
                <div class="w-9 h-9 rounded-xl bg-primary/8 flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/></svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-bold text-base-content font-[Onest] leading-none">
                    {{ $company_stats['ontime_percentage'] }}<span class="text-lg font-semibold">%</span>
                </p>
                <div class="mt-2.5">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] text-base-content/35">Pencapaian</span>
                        <span class="text-[10px] font-semibold text-primary">{{ $company_stats['ontime_percentage'] }}%</span>
                    </div>
                    <div class="w-full h-1.5 bg-base-200 rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full transition-all duration-700" style="width: {{ $company_stats['ontime_percentage'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
            <div class="px-5 pt-5 pb-4 border-b border-base-200 flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-bold text-base-content font-[Onest]">Skor Final KPI Karyawan</h3>
                    <p class="text-xs text-base-content/45 mt-0.5">Distribusi skor pencapaian KPI total divisi Marketing</p>
                </div>
                <span class="badge badge-primary badge-soft text-[10px] font-bold px-2.5">Bar Chart</span>
            </div>
            <div class="p-4">
                <div id="scoresChart" class="min-h-64"></div>
            </div>
        </div>

        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
            <div class="px-5 pt-5 pb-4 border-b border-base-200 flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-bold text-base-content font-[Onest]">Tingkat Ketepatan Waktu Tasklist</h3>
                    <p class="text-xs text-base-content/45 mt-0.5">Rasio perbandingan jumlah task Ontime vs Late per Karyawan</p>
                </div>
                <span class="badge badge-secondary badge-soft text-[10px] font-bold px-2.5">Stacked Bar</span>
            </div>
            <div class="p-4">
                <div id="accuracyChart" class="min-h-64"></div>
            </div>
        </div>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-base-content font-[Onest]">Rekap Perhitungan KPI</h3>
                <p class="text-xs text-base-content/45 mt-0.5">Rincian pencapaian, jumlah late, penalti, bobot, dan skor KPI akhir</p>
            </div>
            <label class="flex items-center gap-2 bg-base-200 rounded-xl px-3 py-2 w-full sm:w-60 border border-transparent focus-within:border-primary focus-within:bg-base-100 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/35 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="searchInput" class="bg-transparent outline-none text-sm w-full placeholder:text-base-content/35" placeholder="Cari karyawan..." />
            </label>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full" id="dataTable" style="border-collapse:separate;border-spacing:0;">
                <thead>
                    <tr>
                        <th rowspan="2" class="bg-base-200/70 font-bold text-base-content text-sm border-b-2 border-base-200 z-10 align-bottom pb-3 pl-5 whitespace-nowrap" style="position:sticky;left:0;">
                            Karyawan
                        </th>
                        <th colspan="7" class="text-center text-xs font-bold border-b border-l border-r border-base-200 py-2.5 bg-blue-50 dark:bg-blue-900/10 text-blue-600 dark:text-blue-400">
                            🎯 KPI Sales &nbsp;—&nbsp; Target: 2 &nbsp;|&nbsp; Bobot: 50% &nbsp;|&nbsp; Penalti: -7% per Late
                        </th>
                        <th colspan="7" class="text-center text-xs font-bold border-b border-r border-base-200 py-2.5 bg-violet-50 dark:bg-violet-900/10 text-violet-600 dark:text-violet-400">
                            📋 KPI Report &nbsp;—&nbsp; Target: 2 &nbsp;|&nbsp; Bobot: 50% &nbsp;|&nbsp; Penalti: -5% per Late
                        </th>
                        <th rowspan="2" class="bg-base-200/70 font-bold text-base-content text-center text-xs border-b-2 border-base-200 align-bottom pb-3 pr-5 whitespace-nowrap">
                            Skor KPI
                        </th>
                    </tr>
                    <tr class="text-[10px] font-bold uppercase tracking-wider text-base-content/40">
                        <th class="text-center py-2.5 border-l border-b-2 border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Target</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Actual</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Achieve</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Bobot</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Late</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Penalti</th>
                        <th class="text-center py-2.5 border-b-2 border-r border-base-200 bg-blue-50/50 dark:bg-blue-900/5">Total</th>

                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Target</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Actual</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Achieve</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Bobot</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Late</th>
                        <th class="text-center py-2.5 border-b-2 border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Penalti</th>
                        <th class="text-center py-2.5 border-b-2 border-r border-base-200 bg-violet-50/50 dark:bg-violet-900/5">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kpi_calculations as $i => $calc)
                        <tr class="{{ $i % 2 === 0 ? 'bg-base-100' : 'bg-base-200/20' }} hover:bg-primary/3 transition-colors border-b border-base-200/50">

                            <td class="py-3.5 pl-5 font-[Onest] {{ $i % 2 === 0 ? 'bg-base-100' : 'bg-base-200/20' }}" style="position:sticky;left:0;">
                                <div class="flex items-center gap-2.5 whitespace-nowrap">
                                    <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[10px] font-bold text-primary">{{ strtoupper(substr($calc->karyawan, 0, 2)) }}</span>
                                    </div>
                                    <span class="font-semibold text-sm text-base-content">{{ $calc->karyawan }}</span>
                                </div>
                            </td>

                            <td class="text-center text-sm text-base-content/50 border-l border-base-200/40">{{ $calc->target_sales }}</td>
                            <td class="text-center text-sm font-semibold text-base-content">{{ $calc->actual_sales }}</td>
                            <td class="text-center">
                                @php $ps = round($calc->pencapaian_sales); @endphp
                                <span @class(['inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-full border',
                                    'bg-emerald-50 text-emerald-600 border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800' => $ps >= 100,
                                    'bg-amber-50 text-amber-600 border-amber-200 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-800' => $ps >= 50 && $ps < 100,
                                    'bg-rose-50 text-rose-600 border-rose-200 dark:bg-rose-900/20 dark:text-rose-400 dark:border-rose-800' => $ps < 50,
                                ])>{{ $ps }}%</span>
                            </td>
                            <td class="text-center text-xs text-base-content/45">{{ round($calc->bobot_sales) }}%</td>
                            <td class="text-center">
                                @if($calc->late_sales > 0)
                                    <span class="inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200 dark:bg-rose-900/20 dark:text-rose-400 dark:border-rose-800">
                                        {{ $calc->late_sales }} Late
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800">
                                        Ontime
                                    </span>
                                @endif
                            </td>
                            <td class="text-center text-xs font-semibold {{ $calc->penalti_sales != 0 ? 'text-rose-500' : 'text-base-content/25' }}">
                                {{ $calc->penalti_sales != 0 ? round($calc->penalti_sales).'%' : '—' }}
                            </td>
                            <td class="text-center font-bold text-sm text-blue-600 dark:text-blue-400 border-r border-base-200/40">
                                {{ round($calc->total_bobot_sales) }}%
                            </td>

                            <td class="text-center text-sm text-base-content/50">{{ $calc->target_report }}</td>
                            <td class="text-center text-sm font-semibold text-base-content">{{ $calc->actual_report }}</td>
                            <td class="text-center">
                                @php $pr = round($calc->pencapaian_report); @endphp
                                <span @class(['inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-full border',
                                    'bg-emerald-50 text-emerald-600 border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800' => $pr >= 100,
                                    'bg-amber-50 text-amber-600 border-amber-200 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-800' => $pr >= 50 && $pr < 100,
                                    'bg-rose-50 text-rose-600 border-rose-200 dark:bg-rose-900/20 dark:text-rose-400 dark:border-rose-800' => $pr < 50,
                                ])>{{ $pr }}%</span>
                            </td>
                            <td class="text-center text-xs text-base-content/45">{{ round($calc->bobot_report) }}%</td>
                            <td class="text-center">
                                @if($calc->late_report > 0)
                                    <span class="inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200 dark:bg-rose-900/20 dark:text-rose-400 dark:border-rose-800">
                                        {{ $calc->late_report }} Late
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800">
                                        Ontime
                                    </span>
                                @endif
                            </td>
                            <td class="text-center text-xs font-semibold {{ $calc->penalti_report != 0 ? 'text-rose-500' : 'text-base-content/25' }}">
                                {{ $calc->penalti_report != 0 ? round($calc->penalti_report).'%' : '—' }}
                            </td>
                            <td class="text-center font-bold text-sm text-violet-600 dark:text-violet-400 border-r border-base-200/40">
                                {{ round($calc->total_bobot_report) }}%
                            </td>

                            <td class="text-center pr-5 py-3.5">
                                @php $s = round($calc->skor_kpi); @endphp
                                <div class="flex flex-col items-center gap-1">
                                    <span @class(['text-sm font-extrabold font-[Onest]',
                                        'text-emerald-600 dark:text-emerald-400' => $s >= 90,
                                        'text-blue-600 dark:text-blue-400' => $s >= 70 && $s < 90,
                                        'text-amber-600 dark:text-amber-400' => $s >= 50 && $s < 70,
                                        'text-rose-600 dark:text-rose-400' => $s < 50,
                                    ])>{{ $s }}%</span>
                                    <div class="w-14 h-1 bg-base-200 rounded-full overflow-hidden">
                                        <div @class(['h-full rounded-full',
                                            'bg-emerald-500' => $s >= 90,
                                            'bg-blue-500' => $s >= 70 && $s < 90,
                                            'bg-amber-500' => $s >= 50 && $s < 70,
                                            'bg-rose-500' => $s < 50,
                                        ]) style="width:{{ min($s, 100) }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="16" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3 text-base-content/35">
                                    <div class="w-14 h-14 rounded-2xl bg-base-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/></svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm">Belum ada data KPI</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-base-content font-[Onest] flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"/><line x1="12" x2="20" y1="19" y2="19"/></svg>
                    Raw SQL Query Showcase
                </h3>
                <p class="text-xs text-base-content/45 mt-0.5">Query SQL untuk menghitung data KPI secara efisien (MySQL & PostgreSQL).</p>
            </div>
            <div class="flex bg-base-200 p-1 rounded-xl gap-1">
                <button onclick="switchTab('sql-calc-tab')" id="tab-btn-sql-calc-tab"
                    class="sql-tab-btn text-xs font-semibold px-3.5 py-1.5 rounded-lg bg-base-100 text-base-content shadow-sm transition-all">
                    Query 1: Perhitungan KPI
                </button>
                <button onclick="switchTab('sql-ontime-tab')" id="tab-btn-sql-ontime-tab"
                    class="sql-tab-btn text-xs font-semibold px-3.5 py-1.5 rounded-lg text-base-content/50 hover:text-base-content transition-all">
                    Query 2: Ontime &amp; Late Stats
                </button>
            </div>
        </div>

        <div id="sql-calc-tab" class="sql-tab-content p-5">
            <div class="rounded-xl overflow-hidden border border-slate-700/30">
                <div class="flex items-center justify-between px-4 py-2.5 bg-slate-900 border-b border-slate-700/50">
                    <div class="flex items-center gap-3">
                        <div class="flex gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-rose-500/70"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500/70"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500/70"></span>
                        </div>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">MySQL &amp; PostgreSQL — KPI Aggregation</span>
                    </div>
                    <button onclick="copySql('sql-code-1')" id="copy-btn-1" class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 hover:text-white transition-colors px-2.5 py-1 rounded-lg hover:bg-white/5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                        Salin
                    </button>
                </div>
                <pre class="p-5 bg-slate-950 text-[12px] font-mono text-emerald-400 overflow-x-auto leading-relaxed select-all" id="sql-code-1">SELECT karyawan,
  MAX(s_target) AS target_sales,
  COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) AS actual_sales,
  LEAST(actual_sales * 100.0 / NULLIF(MAX(s_target), 0), 100) AS pencapaian_sales,
  MAX(s_weight) AS bobot_sales,
  COALESCE(SUM(CASE WHEN kpi = 'Sales' AND aktual > deadline THEN 1 ELSE 0 END), 0) AS late_sales,
  (late_sales * MAX(s_penalty)) AS penalti_sales,
  (LEAST(actual_sales * MAX(s_weight) / NULLIF(MAX(s_target), 0), MAX(s_weight)) + penalti_sales) AS total_bobot_sales,
  -- (diulang untuk KPI Report) --
  (total_bobot_sales + total_bobot_report) AS skor_kpi
FROM table_kpi_marketing
CROSS JOIN (SELECT ... FROM kpi_settings) AS settings
GROUP BY karyawan;</pre>
            </div>
        </div>

        <div id="sql-ontime-tab" class="sql-tab-content p-5 hidden">
            <div class="rounded-xl overflow-hidden border border-slate-700/30">
                <div class="flex items-center justify-between px-4 py-2.5 bg-slate-900 border-b border-slate-700/50">
                    <div class="flex items-center gap-3">
                        <div class="flex gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-rose-500/70"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500/70"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500/70"></span>
                        </div>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">MySQL &amp; PostgreSQL — Ontime vs Late</span>
                    </div>
                    <button onclick="copySql('sql-code-2')" id="copy-btn-2" class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 hover:text-white transition-colors px-2.5 py-1 rounded-lg hover:bg-white/5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                        Salin
                    </button>
                </div>
                <pre class="p-5 bg-slate-950 text-[12px] font-mono text-emerald-400 overflow-x-auto leading-relaxed select-all" id="sql-code-2">SELECT
  karyawan,
  COUNT(*) AS total_task,
  COALESCE(SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END), 0) AS count_ontime,
  COALESCE(SUM(CASE WHEN aktual > deadline  THEN 1 ELSE 0 END), 0) AS count_late,
  ROUND(count_ontime * 100.0 / COUNT(*), 2) AS persentase_ontime,
  ROUND(count_late  * 100.0 / COUNT(*), 2) AS persentase_late
FROM table_kpi_marketing
GROUP BY karyawan;</pre>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        function switchTab(tabId) {
            document.querySelectorAll('.sql-tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.sql-tab-btn').forEach(el => {
                el.classList.remove('bg-base-100', 'text-base-content', 'shadow-sm');
                el.classList.add('text-base-content/50');
            });
            document.getElementById(tabId).classList.remove('hidden');
            const btn = document.getElementById('tab-btn-' + tabId);
            btn.classList.add('bg-base-100', 'text-base-content', 'shadow-sm');
            btn.classList.remove('text-base-content/50');
        }

        function copySql(id) {
            navigator.clipboard.writeText(document.getElementById(id).innerText).then(() => {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Query berhasil disalin!', showConfirmButton: false, timer: 1800, timerProgressBar: true });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const inp = document.getElementById('searchInput');
            const tbl = document.getElementById('dataTable');
            if (inp && tbl) {
                inp.addEventListener('input', () => {
                    const q = inp.value.toLowerCase();
                    tbl.querySelectorAll('tbody tr').forEach(row => {
                        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
                    });
                });
            }
        });

        const calculations  = @json($kpi_calculations);
        const accuracyStats = @json($ontime_late_stats);
        const categories    = calculations.map(c => c.karyawan);
        const scores        = calculations.map(c => Math.round(c.skor_kpi));
        const ontimeCounts  = accuracyStats.map(a => a.count_ontime);
        const lateCounts    = accuracyStats.map(a => a.count_late);

        document.addEventListener('DOMContentLoaded', () => {
            const gridCol  = '#f1f5f9';
            const labelCol = '#94a3b8';
            const font     = 'Inter, sans-serif';

            const blue   = '#3b82f6';
            const violet = '#8b5cf6';
            const amber  = '#f59e0b';
            const cyan   = '#06b6d4';
            const emerald= '#10b981';
            const rose   = '#f43f5e';

            new ApexCharts(document.getElementById('scoresChart'), {
                series: [{ name: 'Skor KPI (%)', data: scores }],
                chart: {
                    type: 'bar', height: 260,
                    toolbar: { show: false },
                    fontFamily: font,
                    background: 'transparent',
                    animations: { enabled: true, easing: 'easeinout', speed: 600 }
                },
                colors: [blue, violet, amber, cyan, emerald],
                plotOptions: {
                    bar: {
                        borderRadius: 10,
                        columnWidth: '50%',
                        distributed: true,
                        dataLabels: { position: 'top' }
                    }
                },
                legend: { show: false },
                dataLabels: {
                    enabled: true,
                    formatter: v => v + '%',
                    offsetY: -20,
                    style: { fontSize: '11px', fontWeight: '700', colors: [labelCol] }
                },
                xaxis: {
                    categories,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: { style: { colors: labelCol, fontSize: '12px', fontWeight: '600', fontFamily: font } }
                },
                yaxis: {
                    max: 115,
                    labels: { formatter: v => v + '%', style: { colors: labelCol, fontSize: '11px', fontFamily: font } }
                },
                grid: { borderColor: gridCol, strokeDashArray: 4, padding: { top: 12, left: 4, right: 4 } },
                tooltip: {
                    y: { formatter: v => v + '%' },
                    style: { fontFamily: font },
                    theme: 'light'
                }
            }).render();

            new ApexCharts(document.getElementById('accuracyChart'), {
                series: [
                    { name: 'Ontime Tasks', data: ontimeCounts },
                    { name: 'Late Tasks',   data: lateCounts   }
                ],
                chart: {
                    type: 'bar', height: 260,
                    stacked: true,
                    toolbar: { show: false },
                    fontFamily: font,
                    background: 'transparent',
                    animations: { enabled: true, easing: 'easeinout', speed: 600 }
                },
                colors: [emerald, rose],
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        borderRadiusWhenStacked: 'last',
                        columnWidth: '50%'
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: v => v > 0 ? v : '',
                    style: { fontSize: '11px', fontWeight: '700', colors: ['#fff'] }
                },
                xaxis: {
                    categories,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: { style: { colors: labelCol, fontSize: '12px', fontWeight: '600', fontFamily: font } }
                },
                yaxis: {
                    tickAmount: 4,
                    labels: { style: { colors: labelCol, fontSize: '11px', fontFamily: font } }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    fontSize: '12px',
                    fontWeight: '600',
                    fontFamily: font,
                    markers: { size: 6, shape: 'circle' }
                },
                fill: { opacity: 1 },
                grid: { borderColor: gridCol, strokeDashArray: 4 },
                tooltip: {
                    y: { formatter: v => v + ' task' },
                    style: { fontFamily: font },
                    theme: 'light'
                }
            }).render();
        });
    </script>

</x-dashboard.main>
