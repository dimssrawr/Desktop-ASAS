@extends('layouts.app', ['title' => 'Daftar Akun - RAWRent'])

@section('content')
<div class="flex flex-col justify-center py-6 sm:px-6 lg:px-8 font-sans">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-zinc-900 tracking-tight font-display">
            Buat Akun Baru
        </h2>
        <p class="mt-2 text-center text-sm text-zinc-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-brand-primary hover:text-brand-secondary transition-all">
                silakan masuk di sini
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="premium-card py-8 px-6 sm:px-10 shadow-xl bg-white border border-zinc-200">
            <form class="space-y-6" action="{{ route('register') }}" method="POST">
                @csrf
                
                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">
                        Nama Lengkap
                    </label>
                    <div class="relative rounded-2xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                            <i class="fa-solid fa-user-tag text-sm"></i>
                        </div>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                            class="premium-input block w-full pl-11 pr-4 py-3 text-sm placeholder-zinc-400"
                            placeholder="Nama Lengkap Anda">
                    </div>
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">
                        Alamat Email
                    </label>
                    <div class="relative rounded-2xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}"
                            class="premium-input block w-full pl-11 pr-4 py-3 text-sm placeholder-zinc-400"
                            placeholder="nama@email.com">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative rounded-2xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input id="password" name="password" type="password" required
                            class="premium-input block w-full pl-11 pr-4 py-3 text-sm placeholder-zinc-400"
                            placeholder="Minimal 8 karakter">
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative rounded-2xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="premium-input block w-full pl-11 pr-4 py-3 text-sm placeholder-zinc-400"
                            placeholder="Ulangi kata sandi">
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                        class="btn-gradient w-full py-3.5 px-4 text-xs font-bold uppercase tracking-wider flex justify-center items-center gap-2 shadow-md">
                        <i class="fa-solid fa-user-plus text-xs"></i> Buat Akun & Mulai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
