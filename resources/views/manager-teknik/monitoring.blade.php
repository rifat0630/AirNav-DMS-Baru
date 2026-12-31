@extends('layouts.app')

@section('title', 'Monitoring Inventaris & Fasilitas')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Monitoring Inventaris & Fasilitas</h1>
                    <p class="text-xs sm:text-sm text-slate-500">Sistem pemantauan inventarisasi barang telekomunikasi barang dan penunjang</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-100">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <button type="button" onclick="openModalTambah()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Catat Inventaris</span>
            </button>
        </div>
    </div>

    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-check-circle text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 cursor-pointer">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-exclamation-circle text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 cursor-pointer">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <div class="font-semibold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Terjadi kesalahan input:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Normal (Beroperasi)</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalNormal ?? 0 }}</p>
            </div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-wrench"></i>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Dalam Proses Perbaikan</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalProses ?? 0 }}</p>
            </div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Perlu Perbaikan / Rusak</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalRusak ?? 0 }}</p>
            </div>
        </div>
    </div>

    {{-- FILTER & PENCARIAN --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="{{ route('monitoring.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama peralatan, lokasi shelter, atau detail kerusakan..."
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>
            <div class="w-full sm:w-52">
                <select name="kondisi"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200 cursor-pointer">
                    <option value="">Semua Kondisi</option>
                    <option value="Normal" {{ request('kondisi') === 'Normal' ? 'selected' : '' }}>Normal (Beroperasi)</option>
                    <option value="Perlu Perbaikan" {{ request('kondisi') === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Rusak Berat" {{ request('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 cursor-pointer">
                <i class="fa-solid fa-search"></i>
                <span>Filter</span>
            </button>
        </form>
    </div>

    {{-- TABEL INVENTARIS --}}
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No</th>
                        <th class="px-4 py-3 font-semibold">Foto</th>
                        <th class="px-4 py-3 font-semibold">Peralatan & S/N</th>
                        <th class="px-4 py-3 font-semibold">Lokasi</th>
                        <th class="px-4 py-3 font-semibold">Stok</th>
                        <th class="px-4 py-3 font-semibold">Kondisi</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Masuk</th>
                        <th class="px-4 py-3 font-semibold">Riwayat Kerusakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($inventories as $inv)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500">
                                {{ method_exists($inventories, 'firstItem') ? $inventories->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td class="px-4 py-3">
                                @if(!empty($inv->foto))
                                    <a href="{{ asset('storage/' . $inv->foto) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $inv->foto) }}" alt="Foto"
                                            class="w-12 h-12 rounded-lg object-cover border border-slate-200">
                                    </a>
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $inv->nama_barang ?? $inv->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    S/N: <span class="font-mono">{{ $inv->serial_number ?: '-' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $inv->lokasi ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-semibold">{{ $inv->jumlah ?? $inv->stock ?? 0 }}</span>
                                <span class="text-slate-500">{{ $inv->satuan ?? $inv->unit ?? '' }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if(($inv->kondisi ?? '') === 'Normal')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        <i class="fa-solid fa-check-circle"></i> Normal
                                    </span>
                                @elseif(($inv->kondisi ?? '') === 'Perlu Perbaikan')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        <i class="fa-solid fa-wrench"></i> Perlu Perbaikan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">
                                        <i class="fa-solid fa-exclamation-triangle"></i> {{ $inv->kondisi ?? 'Rusak Berat' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                {{ $inv->tanggal_masuk ? \Carbon\Carbon::parse($inv->tanggal_masuk)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if(($inv->kondisi ?? '') === 'Normal')
                                    <span class="text-slate-400">-</span>
                                @else
                                    <div class="space-y-0.5 text-slate-700">
                                        <div><span class="font-semibold text-rose-600">Rusak:</span> {{ $inv->tanggal_rusak ? \Carbon\Carbon::parse($inv->tanggal_rusak)->format('d/m/Y') : '-' }}</div>
                                        <div><span class="font-semibold text-amber-600">Diperbaiki:</span> {{ $inv->tanggal_diperbaiki ? \Carbon\Carbon::parse($inv->tanggal_diperbaiki)->format('d/m/Y') : '-' }}</div>
                                        <div><span class="font-semibold text-emerald-600">Selesai:</span> {{ $inv->tanggal_selesai_diperbaiki ? \Carbon\Carbon::parse($inv->tanggal_selesai_diperbaiki)->format('d/m/Y') : '-' }}</div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">
                                <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300"></i>
                                <p>Belum ada data inventaris yang tercatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($inventories, 'links'))
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $inventories->links() }}
            </div>
        @endif
    </div>
</div>

{{-- MODAL CATAT INVENTARIS / PERALATAN --}}
<div id="modalTambahInventaris" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden my-8">

        {{-- Header Modal --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-boxes-stacked text-emerald-600 text-lg"></i>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Catat Inventaris / Peralatan</h2>
            </div>
            <button type="button" onclick="closeModalTambah()" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
        </div>

        {{-- Form --}}
        <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4 max-h-[80vh] overflow-y-auto">
            @csrf

            {{-- Nama Peralatan / Modul --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Nama Peralatan / Modul <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_barang" required value="{{ old('nama_barang') }}"
                    placeholder="Contoh: Tang Crimping / VHF Receiver"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            {{-- Serial Number --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Serial Number (S/N)
                </label>
                <input type="text" name="serial_number" value="{{ old('serial_number') }}"
                    placeholder="Contoh: SN-VHF-2026-001"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            {{-- Lokasi Fasilitas / Shelter --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Lokasi Fasilitas / Shelter <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="lokasi" required value="{{ old('lokasi') }}"
                    placeholder="Contoh: Tower / Shelter GP RWY 10"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            {{-- Jumlah Stok & Pilihan Satuan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Jumlah Stok <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="jumlah" required min="0" value="{{ old('jumlah', 1) }}"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Pilihan Satuan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="satuan" required value="{{ old('satuan') }}"
                        placeholder="meter / cm / pcs..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                </div>
            </div>

            {{-- Tanggal Masuk Inventaris --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Tanggal Masuk Inventaris <span class="text-rose-500">*</span>
                </label>
                <input type="date" name="tanggal_masuk" required value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            {{-- Kondisi Barang --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Kondisi Barang <span class="text-rose-500">*</span>
                </label>
                <select name="kondisi" id="inputKondisiBarang" required onchange="toggleBagianRusak()"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200 cursor-pointer">
                    <option value="Normal" {{ old('kondisi') === 'Normal' ? 'selected' : '' }}>Normal (Beroperasi)</option>
                    <option value="Perlu Perbaikan" {{ old('kondisi') === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Rusak Berat" {{ old('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>

            {{-- BAGIAN KONDISIONAL: Muncul hanya jika kondisi bukan Normal --}}
            <div id="sectionDetailRusak" class="hidden space-y-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-xs font-bold text-amber-800 uppercase tracking-wide flex items-center gap-1.5">
                    <i class="fa-solid fa-tools"></i> Detail Kerusakan & Tanggal Perbaikan
                </p>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Detail Kerusakan</label>
                    <textarea name="detail_kerusakan" id="inputDetailKerusakan" rows="2"
                        placeholder="Jelaskan kendala atau kerusakan barang..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">{{ old('detail_kerusakan') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Rusak</label>
                    <input type="date" name="tanggal_rusak" id="inputTanggalRusak" value="{{ old('tanggal_rusak') }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Diperbaiki</label>
                        <input type="date" name="tanggal_diperbaiki" id="inputTanggalDiperbaiki" value="{{ old('tanggal_diperbaiki') }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Selesai Diperbaiki</label>
                        <input type="date" name="tanggal_selesai_diperbaiki" id="inputTanggalSelesaiDiperbaiki" value="{{ old('tanggal_selesai_diperbaiki') }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    </div>
                </div>
            </div>

            {{-- Unggah Foto Fisik Barang --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Unggah Foto Fisik Barang
                </label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
            </div>

            {{-- Footer Tombol --}}
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModalTambah()"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm cursor-pointer">
                    Simpan Inventaris
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalTambah() {
        document.getElementById('modalTambahInventaris').classList.remove('hidden');
        toggleBagianRusak();
    }

    function closeModalTambah() {
        document.getElementById('modalTambahInventaris').classList.add('hidden');
    }

    function toggleBagianRusak() {
        const kondisi = document.getElementById('inputKondisiBarang').value;
        const section = document.getElementById('sectionDetailRusak');
        const fields = [
            document.getElementById('inputDetailKerusakan'),
            document.getElementById('inputTanggalRusak'),
            document.getElementById('inputTanggalDiperbaiki'),
            document.getElementById('inputTanggalSelesaiDiperbaiki'),
        ];

        if (kondisi === 'Normal') {
            section.classList.add('hidden');
            fields.forEach(el => { if (el) el.value = ''; });
        } else {
            section.classList.remove('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', toggleBagianRusak);
</script>

@endsection
