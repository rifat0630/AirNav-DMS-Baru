@extends('layouts.app')

@section('title', 'Profil & Pengaturan Akun')

@section('content')
<div class="p-6 max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-user-gear text-blue-600"></i> Profil & Pengaturan Akun
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Ubah nama, perbarui alamat Gmail/email terdaftar, atau ganti password akun Anda.
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
            {{ str_replace('_', ' ', $user->role ?? 'teknisi') }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Form Ubah Nama & Email -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-regular fa-id-card text-blue-600"></i> Informasi Akun
            </h2>

            @if(session('success_profile'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3.5 py-2.5 rounded-xl text-xs font-medium">
                    {{ session('success_profile') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Alamat Email (Gmail)</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Email ini digunakan untuk login dan menerima tautan reset jika lupa password.</p>
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-sm transition cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <!-- Form Ganti Password -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-key text-amber-500"></i> Ganti Password
            </h2>

            @if(session('success_password'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3.5 py-2.5 rounded-xl text-xs font-medium">
                    {{ session('success_password') }}
                </div>
            @endif

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Password Lama</label>
                    <input type="password" name="current_password" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('current_password') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('password') <p class="text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required minlength="8"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl shadow-sm transition cursor-pointer">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
