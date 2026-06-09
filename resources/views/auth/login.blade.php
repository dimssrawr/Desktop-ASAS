@extends('layouts.app', ['title' => 'Masuk - RAWRent'])

@section('content')
<div class="flex flex-col justify-center py-6 sm:px-6 lg:px-8 font-sans">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-zinc-900 tracking-tight font-display">
            Masuk ke RAWRent
        </h2>
        <p class="mt-2 text-center text-sm text-zinc-500">
            Atau
            <a href="{{ route('register') }}" class="font-semibold text-brand-primary hover:text-brand-secondary transition-all">
                buat akun baru secara gratis
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="premium-card py-8 px-6 sm:px-10 shadow-xl bg-white border border-zinc-200">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">
                        Alamat Email
                    </label>
                    <div class="relative rounded-2xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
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
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="premium-input block w-full pl-11 pr-4 py-3 text-sm placeholder-zinc-400"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Remember Check -->
                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-zinc-500">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 bg-white border-zinc-350 text-brand-primary focus:ring-0 rounded">
                        <label for="remember" class="ml-2 block text-zinc-500">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                        class="btn-gradient w-full py-3.5 px-4 text-xs font-bold uppercase tracking-wider flex justify-center items-center gap-2 shadow-md">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i> Masuk Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-zinc-200 pt-6">
                <div class="text-[10px] text-zinc-400 text-center tracking-wider uppercase font-semibold">
                    <p class="mb-3 text-zinc-500 font-bold">// Akun Uji Coba QA</p>
                    <div class="grid grid-cols-2 gap-2 text-[10px] font-sans font-medium lowercase">
                        <div class="bg-zinc-50 p-2.5 border border-zinc-200 rounded-xl">
                            <p class="font-extrabold text-brand-primary uppercase text-[9px]">// admin</p>
                            <p class="text-zinc-600 mt-1">admin@rentgame.com</p>
                            <p class="text-zinc-400">admin123</p>
                        </div>
                        <div class="bg-zinc-50 p-2.5 border border-zinc-200 rounded-xl">
                            <p class="font-extrabold text-brand-secondary uppercase text-[9px]">// user</p>
                            <p class="text-zinc-600 mt-1">pembeli@rentgame.com</p>
                            <p class="text-zinc-400">pembeli123</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
