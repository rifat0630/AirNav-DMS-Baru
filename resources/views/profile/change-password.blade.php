@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
<div class="max-w-xl mx-auto py-6 px-4">

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        {{-- Header --}}
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-lock"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Ganti Password</h1>
                <p class="text-xs text-slate-500">Perbarui kata sandi akun Anda secara berkala untuk keamanan</p>
            </div>
        </div>

        {{-- Alert Sukses --}}
        @if(session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 cursor-pointer">&times;</button>
            </div>
        @endif

        {{-- Alert Error --}}
        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.change.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                    Password Lama <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="current_password" id="current_password" required
                    placeholder="Masukkan password saat ini"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                    Password Baru <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password" id="password" required
                    placeholder="Minimal 8 karakter"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                    Konfirmasi Password Baru <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    placeholder="Ketik ulang password baru"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="pt-3 flex items-center justify-end gap-2">
                <a href="{{ route('dashboard') }}"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm cursor-pointer">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
