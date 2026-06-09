<!DOCTYPE html>
<html lang="id" class="h-full bg-[#fafafa] text-zinc-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'RAWRent - Premium Rental' }}</title>
    <!-- Google Fonts: Sora (geometric headings) and Plus Jakarta Sans (premium body text) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Local Compiled CSS/JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f4f4f5;
        }
        ::-webkit-scrollbar-thumb {
            background: #d4d4d8;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1aa;
        }

        /* Ambient Glow Blobs */
        .glow-blob-1 {
            position: fixed;
            top: -10%;
            right: -10%;
            width: 40vw;
            height: 40vw;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.03) 0%, transparent 75%);
            z-index: -1;
            pointer-events: none;
        }

        .glow-blob-2 {
            position: fixed;
            bottom: -10%;
            left: -10%;
            width: 40vw;
            height: 40vw;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.02) 0%, transparent 75%);
            z-index: -1;
            pointer-events: none;
        }

        /* Premium Smooth Cards */
        .premium-card {
            background: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 12px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .premium-card:hover {
            border-color: #a1a1aa;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.04);
        }

        /* Flat Cards (for stable containers like tables, lists, and forms) */
        .flat-card {
            background: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        /* Solid Smooth Inputs */
        .premium-input {
            background-color: #ffffff;
            border: 1px solid #d4d4d8;
            border-radius: 8px;
            color: #09090b;
            transition: all 0.15s ease;
        }

        .premium-input:focus {
            outline: none;
            border-color: #09090b;
            box-shadow: 0 0 0 2px rgba(9, 9, 11, 0.08);
        }

        /* Buttons styling */
        .btn-gradient {
            background: #09090b;
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid #09090b;
            cursor: pointer;
        }

        .btn-gradient:hover {
            background: #27272a;
            border-color: #27272a;
            transform: translateY(-0.5px);
        }

        .btn-outline {
            background-color: #ffffff;
            border: 1px solid #d4d4d8;
            color: #27272a;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
        }

        .btn-outline:hover {
            background-color: #f4f4f5;
            border-color: #a1a1aa;
            color: #09090b;
        }

        /* Pulsing Dot Animations */
        @keyframes pulse-opacity {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(1.15); }
        }
        .pulse-green {
            animation: pulse-opacity 2s infinite ease-in-out;
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.3);
        }
        .pulse-amber {
            animation: pulse-opacity 2s infinite ease-in-out;
            box-shadow: 0 0 8px rgba(245, 158, 11, 0.3);
        }
        .pulse-rose {
            animation: pulse-opacity 2s infinite ease-in-out;
            box-shadow: 0 0 8px rgba(244, 63, 94, 0.3);
        }
    </style>
</head>
<body class="flex flex-col min-h-screen font-sans antialiased text-zinc-850 bg-[#fafafa]">

    <!-- Backlight effects -->
    <div class="glow-blob-1"></div>
    <div class="glow-blob-2"></div>

    <!-- Header Navigation -->
    <header class="sticky top-0 z-40 w-full bg-white/80 backdrop-blur-xl border-b border-brand-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                        <div class="bg-gradient-to-tr from-brand-primary to-brand-secondary p-2.5 rounded-2xl text-white shadow-xl transition-all group-hover:scale-105 group-hover:shadow-brand-primary/25 duration-200">
                            <i class="fa-solid fa-cube text-base"></i>
                        </div>
                        <span class="font-display font-black text-lg tracking-tight text-zinc-900">
                            RAW<span class="text-brand-primary">Rent</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex space-x-1.5 font-display">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all {{ request()->routeIs('admin.products.*') ? 'bg-brand-primary/10 text-brand-primary border border-brand-primary/20' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' }}">
                                <i class="fa-solid fa-boxes-stacked mr-1.5"></i> Kelola Produk
                            </a>
                            <a href="{{ route('admin.rentals.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all {{ request()->routeIs('admin.rentals.*') ? 'bg-brand-primary/10 text-brand-primary border border-brand-primary/20' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' }}">
                                <i class="fa-solid fa-circle-check mr-1.5"></i> Persetujuan Sewa
                            </a>
                            <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all {{ request()->routeIs('admin.reports.*') ? 'bg-brand-primary/10 text-brand-primary border border-brand-primary/20' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' }}">
                                <i class="fa-solid fa-chart-line mr-1.5"></i> Laporan
                            </a>
                        @else
                            <a href="{{ route('buyer.catalog') }}" class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all {{ request()->routeIs('buyer.catalog') ? 'bg-brand-primary/10 text-brand-primary border border-brand-primary/20' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' }}">
                                <i class="fa-solid fa-store mr-1.5"></i> Katalog Game
                            </a>
                            <a href="{{ route('buyer.rentals.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all {{ request()->routeIs('buyer.rentals.*') ? 'bg-brand-primary/10 text-brand-primary border border-brand-primary/20' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' }}">
                                <i class="fa-solid fa-receipt mr-1.5"></i> Sewa Saya
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Auth & Profile Dropdown -->
                <div class="flex items-center gap-4">
                    @auth
                        @if(auth()->user()->isPembeli())
                            <a href="{{ route('buyer.cart.index') }}" class="relative p-2.5 text-zinc-500 hover:text-zinc-900 rounded-xl hover:bg-zinc-100 transition-all">
                                <i class="fa-solid fa-shopping-bag text-base"></i>
                                @php
                                    $cartCount = \App\Models\Cart::where('user_id', auth()->id())
                                        ->first()?->items()->sum('qty') ?? 0;
                                @endphp
                                @if($cartCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 flex h-4.5 w-4.5 items-center justify-center bg-brand-primary text-[9px] font-extrabold text-white rounded-full ring-2 ring-white">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        <div class="flex items-center gap-3 border-l border-brand-border pl-4">
                            <div class="text-right hidden sm:block">
                                <p class="text-xs font-bold text-zinc-800 leading-3">{{ auth()->user()->name }}</p>
                                <span class="text-[9px] font-black text-brand-secondary uppercase tracking-widest leading-none">
                                    {{ auth()->user()->role }}
                                </span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-2.5 text-rose-500 hover:text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all" title="Keluar">
                                    <i class="fa-solid fa-power-off text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2 font-display text-xs">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-zinc-500 hover:text-zinc-900 transition-all uppercase tracking-wider">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary hover:opacity-95 text-white rounded-xl transition-all uppercase tracking-wider font-semibold shadow-md shadow-brand-primary/10">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <div class="md:hidden bg-white border-b border-brand-border flex justify-around py-2.5 text-[9px] font-bold uppercase tracking-wider font-display">
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('admin.products.*') ? 'text-brand-primary' : 'text-zinc-400' }}">
                    <i class="fa-solid fa-box text-sm mb-0.5"></i>
                    <span>PRODUK</span>
                </a>
                <a href="{{ route('admin.rentals.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('admin.rentals.*') ? 'text-brand-primary' : 'text-zinc-400' }}">
                    <i class="fa-solid fa-clipboard-check text-sm mb-0.5"></i>
                    <span>SEWA</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('admin.reports.*') ? 'text-brand-primary' : 'text-zinc-400' }}">
                    <i class="fa-solid fa-chart-line text-sm mb-0.5"></i>
                    <span>LAPORAN</span>
                </a>
            @else
                <a href="{{ route('buyer.catalog') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('buyer.catalog') ? 'text-brand-primary' : 'text-zinc-400' }}">
                    <i class="fa-solid fa-store text-sm mb-0.5"></i>
                    <span>KATALOG</span>
                </a>
                <a href="{{ route('buyer.rentals.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('buyer.rentals.*') ? 'text-brand-primary' : 'text-zinc-400' }}">
                    <i class="fa-solid fa-file-invoice text-sm mb-0.5"></i>
                    <span>SEWA SAYA</span>
                </a>
                <a href="{{ route('buyer.cart.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('buyer.cart.index') ? 'text-brand-primary' : 'text-zinc-400' }}">
                    <i class="fa-solid fa-shopping-bag text-sm mb-0.5"></i>
                    <span>BAG</span>
                </a>
            @endif
        @endauth
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 relative">
        
        <!-- Alerts & Flash Messages -->
        <div class="max-w-4xl mx-auto mb-6">
            @if(session('success'))
                <div class="flex items-center p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl shadow-lg" role="alert">
                    <i class="fa-solid fa-circle-check text-base mr-3"></i>
                    <div class="text-xs font-bold uppercase tracking-wider">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl shadow-lg" role="alert">
                    <i class="fa-solid fa-triangle-exclamation text-base mr-3"></i>
                    <div class="text-xs font-bold uppercase tracking-wider">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl shadow-lg" role="alert">
                    <div class="flex items-center mb-2 font-bold uppercase tracking-wider text-xs">
                        <i class="fa-solid fa-circle-exclamation text-base mr-3"></i>
                        <span>Mohon perbaiki kesalahan input berikut:</span>
                    </div>
                    <ul class="list-disc list-inside text-[11px] space-y-1 pl-4 font-semibold uppercase tracking-wider">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-brand-border bg-white py-6 text-center text-xs text-zinc-500 font-medium">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; {{ date('Y') }} RAWRent - Premium App & Game Rentals. Powered by Sora.</p>
        </div>
    </footer>

</body>
</html>
