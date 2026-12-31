<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - AirNav Indonesia Cabang Banjarmasin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sm:p-8">

        {{-- Header --}}
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-key"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Lupa Password</h1>
                <p class="text-xs text-slate-500">AirNav Indonesia Cabang Banjarmasin</p>
            </div>
        </div>

        <p class="text-sm text-slate-600 mb-5 leading-relaxed">
            Masukkan alamat email akun Anda. Kami akan mengirimkan tautan reset password ke email tersebut.
        </p>

        {{-- Pesan Sukses (jika link terkirim) --}}
        @if (session('status'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-2">
                <i class="fa-solid fa-check-circle text-emerald-600 mt-0.5"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Reset Password --}}
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                    Alamat Email
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="contoh@airnav.id"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                Kirim Tautan Reset Password
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:underline inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Kembali ke Halaman Login</span>
            </a>
        </div>

    </div>

</body>
</html>
