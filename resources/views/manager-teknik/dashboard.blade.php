@extends('layouts.app')

@section('title', 'Panel Perintah & Delegasi Manager Teknik')

@section('content')

    <!-- Header Panel Manager Teknik AirNav Indonesia Cabang Banjarmasin -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-950 rounded-xl shadow-md border border-emerald-900/40 p-6 text-white space-y-2">
        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 uppercase tracking-wider">
            Otoritas Eksekutif Operasional
        </span>
        <h1 class="text-xl font-bold mt-1 flex items-center gap-2">
            <i class="fa-solid fa-tower-observation text-emerald-400"></i> Panel Perintah Manager Teknik AirNav Indonesia Cabang Banjarmasin
        </h1>
        <p class="text-xs text-slate-300">
            Pusat instruksi dinas, jadwal teknisi, catatan harian, kalender reminder, dan pengawasan berkas operasional teknisi CNS/A & ESS.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        <!-- FORM KIRIM INSTRUKSI / PERINTAH KERJA (KIRI) -->
        <div class="lg:col-span-1 bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 flex items-center gap-2 border-b pb-3">
                <i class="fa-solid fa-paper-plane text-blue-600"></i> Kirim Perintah / Catatan / File ke Teknisi
            </h2>

            <form action="{{ route('manager-teknik.tasks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Perintah / Judul Tugas <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: Kalibrasi Sudut Elevasi GP RWY 10" class="w-full rounded-lg border border-gray-300 p-2.5 outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tugaskan Kepada <span class="text-rose-500">*</span></label>
                    <select name="assigned_to" required class="w-full rounded-lg border border-gray-300 p-2.5 outline-none bg-white font-medium">
                        <option value="">-- Pilih Penerima Tugas --</option>
                        <option value="all" class="font-bold text-emerald-700 bg-emerald-50">
                            Semua
                        </option>
                        <optgroup label="Teknisi">
                            @foreach($technicians as $tech)
                                @php
                                    $roleRaw = strtolower($tech->role ?? 'teknisi');
                                    $roleBadge = match($roleRaw) {
                                        'manager_teknik', 'mantek' => 'MANTEK',
                                        'admin' => 'ADMIN',
                                        default => 'TEKNISI',
                                    };
                                @endphp
                                <option value="{{ $tech->id }}">{{ $tech->name }} ({{ $roleBadge }})</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Target Tanggal Selesai <span class="text-rose-500">*</span></label>
                    <input type="date" name="target_date" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required class="w-full rounded-lg border border-gray-300 p-2.5 outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Instruksi Khusus / SOP</label>
                    <textarea name="instruction" rows="3" placeholder="Tuliskan petunjuk teknis spesifik untuk personil pelaksana..." class="w-full rounded-lg border border-gray-300 p-2.5 outline-none focus:border-blue-500"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Lampirkan Dokumen / Gambar (Word, PDF, Foto)</label>
                    <input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp" class="w-full text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 cursor-pointer border border-gray-200 rounded-lg p-1 bg-slate-50">
                </div>

                <div class="flex gap-2 pt-2 border-t">
                    <button type="submit" name="action" value="draft" class="w-1/2 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition text-center cursor-pointer">
                        Simpan Draf
                    </button>
                    <button type="submit" name="action" value="publish" class="w-1/2 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition text-center cursor-pointer">
                        Terbitkan
                    </button>
                </div>
            </form>
        </div>

        <!-- DAFTAR MONITORING TUGAS DINAS (KANAN) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Kartu Pantauan Instruksi -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100 bg-slate-50/70 flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800">Status Instruksi Dinas Terakhir</h2>
                    <a href="{{ route('instruksi.index') }}" class="text-[11px] text-blue-600 hover:underline font-semibold">Lihat Semua Rekap &rarr;</a>
                </div>
                <div class="overflow-x-auto p-4">
                    <table class="w-full text-left text-xs">
                        <thead class="uppercase bg-gray-50 text-gray-500 border-b">
                            <tr>
                                <th class="py-2.5 px-3">Perintah</th>
                                <th class="py-2.5 px-3">Pelaksana</th>
                                <th class="py-2.5 px-3">Target</th>
                                <th class="py-2.5 px-3">Status</th>
                                <th class="py-2.5 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($tasks as $t)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-2.5 px-3 font-semibold text-gray-800">{{ $t->title }}</td>
                                <td class="py-2.5 px-3">
                                    @if(empty($t->assigned_to) || $t->assigned_to === 'all')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Semua
                                        </span>
                                    @else
                                        <span class="text-gray-700 font-medium">
                                            {{ $t->technician->name ?? 'Semua' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-gray-500">{{ $t->target_date ? \Carbon\Carbon::parse($t->target_date)->format('d M Y') : '-' }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $t->status_pengerjaan === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $t->status_pengerjaan }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <form action="{{ route('manager-teknik.tasks.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus instruksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">Belum ada perintah dinas aktif.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MENU KHUSUS MANTEK: JADWAL TEKNISI, NOTE HARIAN & KALENDER REMINDER -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <!-- KALENDER REMINDER -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-100 bg-slate-50/70 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 flex items-center gap-2">
                            <i class="fa-regular fa-calendar-days text-emerald-600"></i> Kalender Reminder
                        </h2>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="changeMonth(-1)" class="px-2 py-1 text-xs rounded border border-gray-200 hover:bg-gray-100 cursor-pointer">&lt;</button>
                            <span id="calMonthLabel" class="text-xs font-bold text-gray-700 min-w-[110px] text-center"></span>
                            <button type="button" onclick="changeMonth(1)" class="px-2 py-1 text-xs rounded border border-gray-200 hover:bg-gray-100 cursor-pointer">&gt;</button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-gray-400 uppercase mb-2">
                            <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                        </div>
                        <div id="calendarGrid" class="grid grid-cols-7 gap-1 text-xs"></div>
                        <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-100 text-[10px] text-gray-500">
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Jadwal / Note</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Target Instruksi</span>
                        </div>
                    </div>
                </div>

                <!-- JADWAL TEKNISI & NOTE HARIAN -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-gray-100 bg-slate-50/70 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 flex items-center gap-2">
                            <i class="fa-solid fa-clipboard-user text-blue-600"></i> Jadwal & Note Harian
                        </h2>
                        <span id="selectedDateBadge" class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full"></span>
                    </div>

                    <div class="p-4 space-y-3 flex-1 flex flex-col">
                        <!-- Form Tambah Jadwal / Note -->
                        <div class="space-y-2 text-xs bg-slate-50 p-3 rounded-lg border border-slate-200">
                            <div class="grid grid-cols-2 gap-2">
                                <select id="schedTech" class="rounded-lg border border-gray-300 p-2 bg-white outline-none focus:border-emerald-500">
                                    <option value="">-- Pilih Teknisi --</option>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->name }}">{{ $tech->name }}</option>
                                    @endforeach
                                </select>
                                <select id="schedShift" class="rounded-lg border border-gray-300 p-2 bg-white outline-none focus:border-emerald-500">
                                    <option value="Pagi">Shift Pagi</option>
                                    <option value="Siang">Shift Siang</option>
                                    <option value="Malam">Shift Malam</option>
                                </select>
                            </div>
                            <textarea id="schedNote" rows="2" placeholder="Note harian: apa saja yang dikerjakan hari ini..." class="w-full rounded-lg border border-gray-300 p-2 outline-none focus:border-emerald-500"></textarea>
                            <button type="button" onclick="saveScheduleNote()" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition cursor-pointer">
                                + Simpan ke Tanggal Ini
                            </button>
                        </div>

                        <!-- Daftar Reminder & Jadwal pada Tanggal Terpilih -->
                        <div class="space-y-2 overflow-y-auto max-h-56 pr-1" id="dailyAgendaList"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifikasi Pop-up Dashboard: Dokumen Kedaluwarsa & Agenda Kalender Hari Ini --}}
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

        $serverTasksData = $tasks->map(function($t) {
            return [
                'title' => $t->title,
                'date' => $t->target_date ? \Carbon\Carbon::parse($t->target_date)->format('Y-m-d') : null,
                'status' => $t->status_pengerjaan ?? 'Proses',
            ];
        })->filter(fn($t) => !empty($t['date']))->values();
    @endphp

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
                <button type="button" onclick="selectDate('{{ $dashTodayStr }}'); document.getElementById('calendarGrid').scrollIntoView({ behavior: 'smooth', block: 'center' });"
                        class="inline-block mt-1.5 text-blue-600 font-semibold hover:underline cursor-pointer">
                    Lihat di Kalender &rarr;
                </button>
            </div>
            <button type="button" onclick="this.closest('#dashCalNotif').remove(); checkDashNotifEmpty();"
                    class="text-slate-400 hover:text-slate-600 text-base leading-none font-bold cursor-pointer">&times;</button>
        </div>
    </div>

    <script>
        const serverTasks = @json($serverTasksData);
        const STORAGE_KEY = 'airnav_mantek_schedule_notes_v1';
        let currentMonth = new Date().getMonth();
        let currentYear = new Date().getFullYear();
        let selectedDate = formatDateKey(new Date());

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function formatDateKey(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function formatDisplayDMY(dateStr) {
            const [y, m, d] = dateStr.split('-');
            return `${d}/${m}/${y}`;
        }

        function getNotesMap() {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
            } catch (e) {
                return {};
            }
        }

        function saveNotesMap(map) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(map));
        }

        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear -= 1;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear += 1;
            }
            renderCalendar();
        }

        function selectDate(dateStr) {
            selectedDate = dateStr;
            renderCalendar();
            renderDailyAgenda();
        }

        function renderCalendar() {
            const label = document.getElementById('calMonthLabel');
            const grid = document.getElementById('calendarGrid');
            label.textContent = `${monthNames[currentMonth]} ${currentYear}`;
            grid.innerHTML = '';

            const firstDay = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            const notesMap = getNotesMap();
            const todayStr = formatDateKey(new Date());

            for (let i = 0; i < firstDay; i++) {
                const empty = document.createElement('div');
                empty.className = 'h-10';
                grid.appendChild(empty);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const hasNote = (notesMap[dateStr] || []).length > 0;
                const hasTask = serverTasks.some(t => t.date === dateStr);
                const isSelected = dateStr === selectedDate;
                const isToday = dateStr === todayStr;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.onclick = () => selectDate(dateStr);
                btn.className = `h-10 rounded-lg border flex flex-col items-center justify-center transition cursor-pointer ${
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

        function saveScheduleNote() {
            const tech = document.getElementById('schedTech').value.trim();
            const shift = document.getElementById('schedShift').value;
            const note = document.getElementById('schedNote').value.trim();

            if (!tech && !note) {
                alert('Pilih teknisi atau isi note harian terlebih dahulu.');
                return;
            }

            const notesMap = getNotesMap();
            if (!notesMap[selectedDate]) notesMap[selectedDate] = [];
            notesMap[selectedDate].push({
                id: Date.now(),
                tech: tech || 'Semua Teknisi',
                shift: shift,
                note: note || '-'
            });
            saveNotesMap(notesMap);

            document.getElementById('schedNote').value = '';
            renderCalendar();
            renderDailyAgenda();
        }

        function deleteScheduleNote(id) {
            const notesMap = getNotesMap();
            notesMap[selectedDate] = (notesMap[selectedDate] || []).filter(item => item.id !== id);
            if (notesMap[selectedDate].length === 0) delete notesMap[selectedDate];
            saveNotesMap(notesMap);
            renderCalendar();
            renderDailyAgenda();
        }

        function renderDailyAgenda() {
            document.getElementById('selectedDateBadge').textContent = formatDisplayDMY(selectedDate);
            const list = document.getElementById('dailyAgendaList');
            const notesMap = getNotesMap();
            const notes = notesMap[selectedDate] || [];
            const tasksToday = serverTasks.filter(t => t.date === selectedDate);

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
                        <div class="p-2.5 rounded-lg border border-emerald-200 bg-emerald-50/40 text-xs flex items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-1.5 mb-0.5">
                                    <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">Shift ${item.shift}</span>
                                    <span class="font-semibold text-gray-800">${item.tech}</span>
                                </div>
                                <p class="text-gray-600 whitespace-pre-line">${item.note}</p>
                            </div>
                            <button type="button" onclick="deleteScheduleNote(${item.id})" class="text-rose-500 hover:text-rose-700 cursor-pointer shrink-0" title="Hapus">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    `;
                });
            }

            if (!html) {
                html = `<div class="text-center py-6 text-xs text-gray-400">Belum ada jadwal atau note pada ${formatDisplayDMY(selectedDate)}.</div>`;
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

        function showDashboardNotifications() {
            const container = document.getElementById('dashNotifContainer');
            let hasNotif = false;

            const docCount = {{ $dashReminderCount }};
            if (docCount > 0) {
                document.getElementById('dashDocNotif').classList.remove('hidden');
                hasNotif = true;
            }

            const todayKey = '{{ $dashTodayStr }}';
            const notesToday = getNotesMap()[todayKey] || [];
            const tasksToday = serverTasks.filter(t => t.date === todayKey);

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

        renderCalendar();
        renderDailyAgenda();
        showDashboardNotifications();
    </script>

@endsection
