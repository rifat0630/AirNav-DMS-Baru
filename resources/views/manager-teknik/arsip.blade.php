@extends('layouts.app')

@section('content')
@php
    $today = \Carbon\Carbon::today();
    $parseEndDate = function ($raw) {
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

    // Ambil seluruh dokumen (bukan hanya 15 per halaman) agar angka & daftar selalu konsisten
    $allDocsQuery = \App\Models\Document::with('category')->latest();

    if (request('search')) {
        $search = request('search');
        $allDocsQuery->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('document_number', 'like', "%{$search}%");
        });
    }

    if (request('category_id')) {
        $allDocsQuery->where('category_id', request('category_id'));
    }

    $allDocs = $allDocsQuery->get();

    $activeDocs = collect();
    $reminderDocs = collect();

    foreach ($allDocs as $doc) {
        $exp = $parseEndDate($doc->tanggal_berlaku);
        $catLower = strtolower($doc->category->name ?? '');
        $batas = 30;
        if (str_contains($catLower, 'uji riksa')) $batas = 90;
        elseif (str_contains($catLower, 'lisensi')) $batas = 60;
        elseif (str_contains($catLower, 'isr') || str_contains($catLower, 'kalibrasi')) $batas = 30;

        if ($exp) {
            $sisa = $today->diffInDays($exp, false);
            $doc->_exp_date = $exp;
            $doc->_sisa_hari = $sisa;
            if ($sisa <= $batas) {
                $reminderDocs->push($doc);
            } else {
                $activeDocs->push($doc);
            }
        } else {
            $doc->_exp_date = null;
            $doc->_sisa_hari = null;
            $activeDocs->push($doc);
        }
    }

    $currentTab = request('tab', request('reminder') ? 'reminder' : 'dokumen');
    $listToShow = ($currentTab === 'reminder') ? $reminderDocs : $activeDocs;
@endphp

<div class="p-6 space-y-6">
    {{-- Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Arsip Dokumen Operasional CNS/A &amp; ESS</h1>
            <p class="text-sm text-slate-500 mt-1">
                Manajemen sertifikat, lisensi teknisi, ISR, kalibrasi fasilitas, uji riksa, dan dokumen pendukung LASIMI (Penyimpanan Lokal Server).
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button type="button" onclick="document.getElementById('modalUpload').classList.remove('hidden')"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                + Unggah Dokumen
            </button>
        </div>
    </div>

    {{-- Alert Sukses / Error --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tab Navigasi Terpisah: Dokumen Aktif vs Reminder Kedaluwarsa --}}
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <a href="{{ route('arsip.index', array_merge(request()->except(['tab', 'reminder', 'page']), ['tab' => 'dokumen'])) }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition
           {{ $currentTab === 'dokumen' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>&#128196;</span> Dokumen Aktif
            <span class="px-2 py-0.5 rounded-full text-xs {{ $currentTab === 'dokumen' ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $activeDocs->count() }}
            </span>
        </a>

        <a href="{{ route('arsip.index', array_merge(request()->except(['tab', 'reminder', 'page']), ['tab' => 'reminder'])) }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition
           {{ $currentTab === 'reminder' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-amber-700 border border-amber-200 hover:bg-amber-50' }}">
            <span>&#128276;</span> Reminder Kedaluwarsa
            <span class="px-2 py-0.5 rounded-full text-xs {{ $currentTab === 'reminder' ? 'bg-amber-600 text-white' : 'bg-amber-100 text-amber-800' }}">
                {{ $reminderDocs->count() }}
            </span>
        </a>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
        <form method="GET" action="{{ route('arsip.index') }}" class="flex flex-col md:flex-row gap-3">
            <input type="hidden" name="tab" value="{{ $currentTab }}">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari judul atau nomor dokumen..."
                   class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

            <select name="category_id"
                    class="md:w-64 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                Filter
            </button>
            <a href="{{ route('arsip.index', ['tab' => $currentTab]) }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold text-center transition">
                Reset
            </a>
        </form>
    </div>

    {{-- Tabel Data (Semua data tampil dalam 1 halaman agar konsisten) --}}
    <div class="bg-white rounded-2xl shadow-sm border {{ $currentTab === 'reminder' ? 'border-amber-200' : 'border-slate-200' }} overflow-hidden">
        @if($currentTab === 'reminder')
            <div class="bg-amber-50/70 px-6 py-3 border-b border-amber-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <span class="text-xs font-semibold text-amber-800">
                    Daftar khusus dokumen kedaluwarsa atau mendekati batas masa berlaku (ISR/Kalibrasi H-30, Lisensi H-60, Uji Riksa H-90).
                </span>
                <span class="text-[11px] font-medium text-amber-700">
                    &#128266; Suara notifikasi aktif otomatis
                </span>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5 text-left">Nomor &amp; Judul Dokumen</th>
                        <th class="px-6 py-3.5 text-left">Kategori</th>
                        <th class="px-6 py-3.5 text-left">Masa Berlaku (DD/MM/YYYY)</th>
                        <th class="px-6 py-3.5 text-left">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($listToShow as $doc)
                        @php
                            $catName = $doc->category->name ?? 'Lainnya';
                            $statusLabel = 'Aktif';
                            $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';

                            if ($doc->_sisa_hari !== null) {
                                if ($doc->_sisa_hari < 0) {
                                    $statusLabel = 'Kedaluwarsa (' . abs($doc->_sisa_hari) . ' hr lalu)';
                                    $statusClass = 'bg-red-50 text-red-700 border-red-200';
                                } elseif ($doc->_sisa_hari == 0) {
                                    $statusLabel = 'Berakhir Hari Ini';
                                    $statusClass = 'bg-red-50 text-red-700 border-red-200';
                                } elseif ($currentTab === 'reminder') {
                                    $statusLabel = 'H-' . $doc->_sisa_hari . ' Hari';
                                    $statusClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                }
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $doc->title }}</div>
                                <div class="text-xs text-slate-500">{{ $doc->document_number }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $catName }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $doc->tanggal_berlaku ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('arsip.preview', $doc->id) }}" target="_blank"
                                       class="text-blue-600 hover:text-blue-800 font-semibold text-xs">
                                        Preview
                                    </a>
                                    <a href="{{ route('arsip.preview', ['id' => $doc->id, 'download' => 1]) }}"
                                       class="text-emerald-600 hover:text-emerald-800 font-semibold text-xs">
                                        Download
                                    </a>
                                    <button type="button"
                                            onclick="openEditModal('{{ route('arsip.update', $doc->id) }}', @js($doc->title), @js($doc->document_number), '{{ $doc->category_id }}', @js($doc->tanggal_berlaku))"
                                            class="text-amber-600 hover:text-amber-800 font-semibold text-xs">
                                        Edit
                                    </button>
                                    <form action="{{ route('arsip.destroy', $doc->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                @if($currentTab === 'reminder')
                                    Tidak ada dokumen yang kedaluwarsa atau mendekati masa habis.
                                @else
                                    Tidak ada dokumen aktif.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pop-up Notifikasi Toast untuk Reminder Kedaluwarsa --}}
@if($reminderDocs->count() > 0)
<div id="reminderPopup" class="fixed bottom-5 right-5 z-50 w-80 bg-white border border-amber-300 rounded-2xl shadow-xl p-4 flex items-start gap-3">
    <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 text-lg">
        &#128276;
    </div>
    <div class="flex-1 text-xs">
        <p class="font-bold text-slate-800">Reminder Dokumen Kedaluwarsa!</p>
        <p class="text-slate-600 mt-1">
            Terdapat <span class="font-bold text-red-600">{{ $reminderDocs->count() }} dokumen</span> yang sudah kedaluwarsa atau mendekati masa berlaku.
        </p>
        @if($currentTab !== 'reminder')
            <a href="{{ route('arsip.index', ['tab' => 'reminder']) }}"
               class="inline-block mt-2 text-amber-700 font-semibold hover:underline">
                Lihat Daftar Reminder &rarr;
            </a>
        @endif
    </div>
    <button type="button" onclick="document.getElementById('reminderPopup').remove()"
            class="text-slate-400 hover:text-slate-600 text-lg leading-none font-bold cursor-pointer">
        &times;
    </button>
</div>
@endif

{{-- Modal Unggah Dokumen (Kalender Date Picker) --}}
<div id="modalUpload" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-800">Unggah Dokumen Baru</h2>
            <button type="button" onclick="document.getElementById('modalUpload').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>

        <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data"
              onsubmit="return combineDateRange('upload')" class="space-y-4">
            @csrf
            <input type="hidden" name="tanggal_berlaku" id="upload_tanggal_berlaku">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Dokumen</label>
                <input type="text" name="title" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Dokumen</label>
                <input type="text" name="document_number" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select name="category_id" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Berlaku Mulai (Opsional)</label>
                    <input type="date" id="upload_mulai"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Dengan (Wajib)</label>
                    <input type="date" id="upload_selesai" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">File Dokumen (PDF, DOC, DOCX — Maks 20MB)</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx" required
                       class="w-full text-sm text-slate-600">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalUpload').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                    Simpan ke Server
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Dokumen (Kalender Date Picker) --}}
<div id="modalEdit" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-800">Edit Dokumen &amp; Masa Berlaku</h2>
            <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>

        <form id="formEdit" method="POST" enctype="multipart/form-data"
              onsubmit="return combineDateRange('edit')" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="tanggal_berlaku" id="edit_tanggal_berlaku">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Dokumen</label>
                <input type="text" name="title" id="edit_title" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Dokumen</label>
                <input type="text" name="document_number" id="edit_number" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select name="category_id" id="edit_category" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Berlaku Mulai (Opsional)</label>
                    <input type="date" id="edit_mulai"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Dengan (Wajib)</label>
                    <input type="date" id="edit_selesai" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Ganti File (Opsional — kosongkan jika tidak ganti)</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx"
                       class="w-full text-sm text-slate-600">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toDMY(str) {
        if (!str) return '';
        str = str.trim();
        if (/^\d{2}\/\d{2}\/\d{4}$/.test(str)) return str;
        const m = str.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (m) return `${m[3]}/${m[2]}/${m[1]}`;
        return str;
    }

    function toYMD(str) {
        if (!str) return '';
        str = str.trim();
        if (/^\d{4}-\d{2}-\d{2}$/.test(str)) return str;
        const m = str.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (m) return `${m[3]}-${m[2]}-${m[1]}`;
        return '';
    }

    function combineDateRange(prefix) {
        const mulai = document.getElementById(prefix + '_mulai').value;
        const selesai = document.getElementById(prefix + '_selesai').value;
        const target = document.getElementById(prefix + '_tanggal_berlaku');

        if (!selesai) {
            alert('Tanggal berakhir (Sampai Dengan) wajib dipilih.');
            return false;
        }

        target.value = mulai ? (toDMY(mulai) + ' s.d. ' + toDMY(selesai)) : toDMY(selesai);
        return true;
    }

    function openEditModal(updateUrl, title, number, categoryId, tanggal) {
        document.getElementById('formEdit').action = updateUrl;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_number').value = number;
        document.getElementById('edit_category').value = categoryId;

        const mulaiInput = document.getElementById('edit_mulai');
        const selesaiInput = document.getElementById('edit_selesai');
        mulaiInput.value = '';
        selesaiInput.value = '';

        if (tanggal) {
            const parts = String(tanggal).split(/\s+(?:s\.d\.|s\/d|sampai dengan|sampai)\s+/i);
            if (parts.length >= 2) {
                mulaiInput.value = toYMD(parts[0]);
                selesaiInput.value = toYMD(parts[1]);
            } else {
                selesaiInput.value = toYMD(parts[0]);
            }
        }

        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function playWarningSound() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const playBeep = (freq, start, duration) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.value = freq;
                gain.gain.setValueAtTime(0.25, start);
                gain.gain.exponentialRampToValueAtTime(0.01, start + duration);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(start);
                osc.stop(start + duration);
            };
            const now = ctx.currentTime;
            playBeep(880, now, 0.18);
            playBeep(660, now + 0.22, 0.25);
        } catch (e) {}
    }

    @if($reminderDocs->count() > 0)
        window.addEventListener('DOMContentLoaded', () => {
            playWarningSound();
            const unlock = () => {
                playWarningSound();
                document.removeEventListener('click', unlock);
            };
            document.addEventListener('click', unlock, { once: true });
        });
    @endif
</script>
@endsection
