@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')

    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-gauge text-blue-600"></i> Dashboard Utama Operasional CNS/A & ESS
            </h1>
            <p class="text-xs text-gray-500 mt-1">
                Ikhtisar sistem manajemen dokumen, status fasilitas navigasi, dan koordinasi tim teknisi.
            </p>
        </div>
        <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold px-3 py-1.5 rounded-lg">
            <i class="fa-regular fa-calendar-days text-slate-500"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5">
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Total Arsip Dokumen</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalDocs }} Dokumen</p>
                <a href="{{ route('arsip.index') }}" class="text-xs text-blue-600 hover:underline mt-1 inline-block">Lihat arsip &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-folder-tree"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Total Instruksi Kerja</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalTasks }} Tugas</p>
                <a href="{{ route('instruksi.index') }}" class="text-xs text-blue-600 hover:underline mt-1 inline-block">Kelola instruksi &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-list-check"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Kondisi Fasilitas</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Normal Operasional</p>
                <a href="{{ route('monitoring.index') }}" class="text-xs text-emerald-600 hover:underline mt-1 inline-block">Status fasilitas &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-shield-check"></i>
            </div>
        </div>
    </div>

    <!-- Ringkasan Dokumen & Tugas Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <!-- Dokumen Baru -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h2 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                <i class="fa-solid fa-file-lines text-blue-500"></i> Dokumen Terakhir Ditambahkan
            </h2>
            <div class="divide-y divide-gray-100 text-xs">
                @forelse($latestDocs as $doc)
                <div class="py-2.5 flex justify-between items-center gap-3">
                    <a href="{{ route('arsip.index') }}" class="font-medium text-gray-800 hover:text-blue-600 transition truncate">
                        {{ $doc->nama_dokumen ?? $doc->title ?? $doc->nama ?? $doc->judul ?? $doc->perihal ?? 'Dokumen' }}
                    </a>
                    <span class="text-gray-400 whitespace-nowrap">{{ isset($doc->created_at) ? $doc->created_at->format('d/m/Y') : '-' }}</span>
                </div>
                @empty
                <p class="text-gray-400 py-3 text-center">Belum ada dokumen.</p>
                @endforelse
            </div>
        </div>

        <!-- Tugas Baru -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h2 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                <i class="fa-solid fa-tasks text-emerald-500"></i> Instruksi Mantek Terbaru
            </h2>
            <div class="divide-y divide-gray-100 text-xs">
                @forelse($recentTasks as $task)
                <div class="py-2.5 flex justify-between items-center">
                    <div>
                        <span class="font-semibold text-gray-800 block">{{ $task->title }}</span>
                        <span class="text-gray-400">{{ $task->technician->name ?? 'Semua Teknisi' }}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">{{ $task->status_pengerjaan }}</span>
                </div>
                @empty
                <p class="text-gray-400 py-3 text-center">Belum ada tugas.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Kalender Reminder & Jadwal/Note Harian (Sinkron dari Panel Mantek) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <!-- MINI KALENDER REMINDER -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 bg-slate-50/70 flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 flex items-center gap-2">
                    <i class="fa-regular fa-calendar-days text-emerald-600"></i> Kalender Reminder
                </h2>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="dashChangeMonth(-1)" class="px-2 py-1 text-xs rounded border border-gray-200 hover:bg-gray-100 cursor-pointer">&lt;</button>
                    <span id="dashCalMonthLabel" class="text-xs font-bold text-gray-700 min-w-[110px] text-center"></span>
                    <button type="button" onclick="dashChangeMonth(1)" class="px-2 py-1 text-xs rounded border border-gray-200 hover:bg-gray-100 cursor-pointer">&gt;</button>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-gray-400 uppercase mb-2">
                    <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                </div>
                <div id="dashCalendarGrid" class="grid grid-cols-7 gap-1 text-xs"></div>
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100 text-[10px] text-gray-500">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Jadwal / Note</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Target Instruksi</span>
                    </div>
                    @if(in_array(strtolower(auth()->user()->role ?? ''), ['manager_teknik', 'manager teknik', 'mantek', 'admin']))
                        <a href="{{ route('manager-teknik.dashboard') }}" class="text-emerald-600 font-semibold hover:underline">Kelola di Panel Mantek &rarr;</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- JADWAL TEKNISI & NOTE HARIAN -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
            <div class="px-5 py-3.5 border-b border-gray-100 bg-slate-50/70 flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-user text-blue-600"></i> Jadwal & Note Harian
                </h2>
                <span id="dashSelectedDateBadge" class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full"></span>
            </div>
            <div class="p-4 flex-1">
                <div id="dashDailyAgendaList" class="space-y-2 max-h-60 overflow-y-auto pr-1"></div>
            </div>
        </div>
    </div>

    {{-- Hitung Dokumen Kedaluwarsa / Mendekati Batas untuk Notifikasi Dashboard Utama --}}
    @php
        $dashToday = \Carbon\Carbon::today();
        $dashTodayStr = $dashToday->format('Y-m-d');
        $dashTodayDMY = $dashToday->format('d/m/Y');

        $dashParseEnd = function ($raw) {
            if (!$raw) return null;
            $parts = preg_split('/\s+(?:s\.d\.|s\/d|-|sampai dengan|sampai)\s+/i', trim($raw));
            $endStr = end($parts);
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', trim($endStr))) {
                    return \Carbon\Carbon::createFromFormat('d/m/Y', trim($endStr))->startOfDay();
                }
                return \Carbon\Carbon::parse(trim($endStr))->startOfDay();
            } catch (\Exception $e) {
                return null;
            }
        };

        $dashReminderCount = 0;
        $dashAllDocs = \App\Models\Document::with('category')->get();
        foreach ($dashAllDocs as $d) {
            $exp = $dashParseEnd($d->tanggal_berlaku);
            if (!$exp) continue;
            $catLower = strtolower($d->category->name ?? '');
            $batas = 30;
            if (str_contains($catLower, 'uji riksa')) $batas = 90;
            elseif (str_contains($catLower, 'lisensi')) $batas = 60;
            elseif (str_contains($catLower, 'isr') || str_contains($catLower, 'kalibrasi')) $batas = 30;

            if ($dashToday->diffInDays($exp, false) <= $batas) {
                $dashReminderCount++;
            }
        }

        $dashTasksData = collect($recentTasks ?? [])->map(function($t) {
            return [
                'title' => $t->title,
                'date' => $t->target_date ? \Carbon\Carbon::parse($t->target_date)->format('Y-m-d') : null,
                'status' => $t->status_pengerjaan ?? 'Proses',
            ];
        })->filter(fn($t) => !empty($t['date']))->values();
    @endphp

    {{-- Pop-up Notifikasi Toast Gabungan (Pojok Kanan Bawah) --}}
    <div id="dashNotifContainer" class="fixed bottom-5 right-5 z-50 w-80 space-y-2.5 hidden">
        {{-- Card Notif Dokumen Kedaluwarsa --}}
        <div id="dashDocNotif" class="hidden bg-white border border-amber-300 rounded-2xl shadow-xl p-4 flex items-start gap-3">
            <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-file-circle-exclamation"></i>
            </div>
            <div class="flex-1 text-xs">
                <p class="font-bold text-slate-800">Reminder Dokumen!</p>
                <p class="text-slate-600 mt-0.5">
                    Ada <span class="font-bold text-rose-600">{{ $dashReminderCount }} dokumen</span> kedaluwarsa / mendekati batas waktu.
                </p>
                <a href="{{ route('arsip.index', ['tab' => 'reminder']) }}"
                   class="inline-block mt-1.5 text-amber-700 font-semibold hover:underline">
                    Cek Tab Reminder &rarr;
                </a>
            </div>
            <button type="button" onclick="this.closest('#dashDocNotif').remove(); checkDashNotifEmpty();"
                    class="text-slate-400 hover:text-slate-600 text-base leading-none font-bold cursor-pointer">&times;</button>
        </div>

        {{-- Card Notif Kalender / Jadwal / Target Hari Ini --}}
        <div id="dashCalNotif" class="hidden bg-white border border-blue-300 rounded-2xl shadow-xl p-4 flex items-start gap-3">
            <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <div class="flex-1 text-xs">
                <p class="font-bold text-slate-800">Agenda Kalender ({{ $dashTodayDMY }})</p>
                <p id="dashCalNotifText" class="text-slate-600 mt-0.5"></p>
                <button type="button" onclick="dashSelectDate('{{ $dashTodayStr }}'); document.getElementById('dashCalendarGrid').scrollIntoView({ behavior: 'smooth', block: 'center' });"
                        class="inline-block mt-1.5 text-blue-600 font-semibold hover:underline cursor-pointer">
                    Lihat di Kalender &rarr;
                </button>
            </div>
            <button type="button" onclick="this.closest('#dashCalNotif').remove(); checkDashNotifEmpty();"
                    class="text-slate-400 hover:text-slate-600 text-base leading-none font-bold cursor-pointer">&times;</button>
        </div>
    </div>

    <script>
        const dashServerTasks = @json($dashTasksData);
        const DASH_STORAGE_KEY = 'airnav_mantek_schedule_notes_v1';
        let dashMonth = new Date().getMonth();
        let dashYear = new Date().getFullYear();
        let dashSelectedDate = dashFormatDateKey(new Date());

        const dashMonthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function dashFormatDateKey(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function dashFormatDisplayDMY(dateStr) {
            const [y, m, d] = dateStr.split('-');
            return `${d}/${m}/${y}`;
        }

        function dashGetNotesMap() {
            try {
                return JSON.parse(localStorage.getItem(DASH_STORAGE_KEY) || '{}');
            } catch (e) {
                return {};
            }
        }

        function dashChangeMonth(delta) {
            dashMonth += delta;
            if (dashMonth < 0) {
                dashMonth = 11;
                dashYear -= 1;
            } else if (dashMonth > 11) {
                dashMonth = 0;
                dashYear += 1;
            }
            dashRenderCalendar();
        }

        function dashSelectDate(dateStr) {
            dashSelectedDate = dateStr;
            dashRenderCalendar();
            dashRenderDailyAgenda();
        }

        function dashRenderCalendar() {
            const label = document.getElementById('dashCalMonthLabel');
            const grid = document.getElementById('dashCalendarGrid');
            label.textContent = `${dashMonthNames[dashMonth]} ${dashYear}`;
            grid.innerHTML = '';

            const firstDay = new Date(dashYear, dashMonth, 1).getDay();
            const daysInMonth = new Date(dashYear, dashMonth + 1, 0).getDate();
            const notesMap = dashGetNotesMap();
            const todayStr = dashFormatDateKey(new Date());

            for (let i = 0; i < firstDay; i++) {
                const empty = document.createElement('div');
                empty.className = 'h-9';
                grid.appendChild(empty);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${dashYear}-${String(dashMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const hasNote = (notesMap[dateStr] || []).length > 0;
                const hasTask = dashServerTasks.some(t => t.date === dateStr);
                const isSelected = dateStr === dashSelectedDate;
                const isToday = dateStr === todayStr;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.onclick = () => dashSelectDate(dateStr);
                btn.className = `h-9 rounded-lg border flex flex-col items-center justify-center transition cursor-pointer ${
                    isSelected
                        ? 'bg-emerald-600 text-white border-emerald-600 font-bold shadow-sm'
                        : isToday
                            ? 'bg-emerald-50 text-emerald-800 border-emerald-300 font-semibold'
                            : 'bg-white text-gray-700 border-gray-100 hover:bg-slate-50'
                }`;

                let dots = '';
                if (hasNote || hasTask) {
                    dots = '<div class="flex gap-1 mt-0.5">';
                    if (hasNote) dots += `<span class="w-1.5 h-1.5 rounded-full ${isSelected ? 'bg-white' : 'bg-emerald-500'}"></span>`;
                    if (hasTask) dots += `<span class="w-1.5 h-1.5 rounded-full ${isSelected ? 'bg-amber-200' : 'bg-blue-500'}"></span>`;
                    dots += '</div>';
                }

                btn.innerHTML = `<span class="leading-none">${day}</span>${dots}`;
                grid.appendChild(btn);
            }
        }

        function dashRenderDailyAgenda() {
            document.getElementById('dashSelectedDateBadge').textContent = dashFormatDisplayDMY(dashSelectedDate);
            const list = document.getElementById('dashDailyAgendaList');
            const notesMap = dashGetNotesMap();
            const notes = notesMap[dashSelectedDate] || [];
            const tasksToday = dashServerTasks.filter(t => t.date === dashSelectedDate);

            let html = '';

            if (tasksToday.length > 0) {
                tasksToday.forEach(t => {
                    html += `
                        <div class="p-2.5 rounded-lg border border-blue-200 bg-blue-50/60 text-xs">
                            <span class="inline-block text-[10px] font-bold uppercase text-blue-700 mb-0.5">Target Instruksi Dinas</span>
                            <div class="font-semibold text-gray-800">${t.title}</div>
                            <span class="text-[10px] text-gray-500">Status: ${t.status}</span>
                        </div>
                    `;
                });
            }

            if (notes.length > 0) {
                notes.forEach(item => {
                    html += `
                        <div class="p-2.5 rounded-lg border border-emerald-200 bg-emerald-50/40 text-xs">
                            <div class="flex items-center gap-1.5 mb-0.5">
                                <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">Shift ${item.shift}</span>
                                <span class="font-semibold text-gray-800">${item.tech}</span>
                            </div>
                            <p class="text-gray-600 whitespace-pre-line">${item.note}</p>
                        </div>
                    `;
                });
            }

            if (!html) {
                html = `<div class="text-center py-8 text-xs text-gray-400">Belum ada jadwal atau note pada ${dashFormatDisplayDMY(dashSelectedDate)}.</div>`;
            }

            list.innerHTML = html;
        }

        function checkDashNotifEmpty() {
            const container = document.getElementById('dashNotifContainer');
            if (container && container.querySelectorAll(':scope > div:not(.hidden)').length === 0) {
                container.classList.add('hidden');
            }
        }

        function playDashNotifSound() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(784, ctx.currentTime);
                gain.gain.setValueAtTime(0.18, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.35);
            } catch (e) {}
        }

        function showDashNotifications() {
            const container = document.getElementById('dashNotifContainer');
            let hasNotif = false;

            const docCount = {{ $dashReminderCount }};
            if (docCount > 0) {
                document.getElementById('dashDocNotif').classList.remove('hidden');
                hasNotif = true;
            }

            const todayKey = '{{ $dashTodayStr }}';
            const notesToday = dashGetNotesMap()[todayKey] || [];
            const tasksToday = dashServerTasks.filter(t => t.date === todayKey);

            if (notesToday.length > 0 || tasksToday.length > 0) {
                const parts = [];
                if (notesToday.length > 0) parts.push(`<span class="font-bold text-emerald-700">${notesToday.length} jadwal/note</span>`);
                if (tasksToday.length > 0) parts.push(`<span class="font-bold text-blue-700">${tasksToday.length} target instruksi</span>`);
                document.getElementById('dashCalNotifText').innerHTML = `Ada ${parts.join(' dan ')} untuk hari ini.`;
                document.getElementById('dashCalNotif').classList.remove('hidden');
                hasNotif = true;
            }

            if (hasNotif) {
                container.classList.remove('hidden');
                playDashNotifSound();
            }
        }

        dashRenderCalendar();
        dashRenderDailyAgenda();
        showDashNotifications();
    </script>

@endsection
