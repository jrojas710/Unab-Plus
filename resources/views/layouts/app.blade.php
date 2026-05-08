<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>UNAB Plus | Dashboard</title>

    <!-- Fonts & Animations -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0f1115] text-gray-100 overflow-x-hidden">
    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- SIDEBAR IZQUIERDA (Branding UNAB) -->
        <aside class="w-full md:w-72 bg-[#0f1115] flex flex-col justify-between p-8 border-r border-white/5 relative z-20">
            <div>
                <div class="mb-12 px-2 animate__animated animate__fadeIn">
                    <a href="{{ route('dashboard') }}" class="text-3xl font-black tracking-tighter text-white">
                        <span class="text-[#ff6b00]">U</span>NAB<span class="text-[#ff6b00]">Plus</span>
                    </a>
                </div>

                <nav class="space-y-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-[#ff6b00] text-white shadow-lg shadow-[#ff6b00]/20' : 'text-white/40 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="font-bold text-[10px] uppercase tracking-widest">Inicio</span>
                    </a>

                    <a href="{{ route('courses.index') }}" class="flex items-center px-4 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('courses.index') ? 'bg-[#ff6b00] text-white shadow-lg shadow-[#ff6b00]/20' : 'text-white/40 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="font-bold text-[10px] uppercase tracking-widest">Marketplace</span>
                    </a>

                    <a href="{{ route('courses.my_courses') }}" class="flex items-center px-4 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('courses.my_courses') ? 'bg-[#ff6b00] text-white shadow-lg shadow-[#ff6b00]/20' : 'text-white/40 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <span class="font-bold text-[10px] uppercase tracking-widest">Mis Estudios</span>
                    </a>

                    @if(Auth::user()->role == 'professor')
                        <a href="{{ route('courses.create') }}" class="flex items-center px-4 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('courses.create') ? 'bg-[#ff6b00] text-white shadow-lg shadow-[#ff6b00]/20' : 'text-[#ff6b00] hover:bg-orange-500/10' }}">
                            <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <span class="font-bold text-[10px] uppercase tracking-widest">Publicar Curso</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Footer Sidebar con Wallet -->
            <div class="mt-auto pt-8 border-t border-white/5">
                <div class="bg-white/5 rounded-3xl p-5 mb-6">
                    <p class="text-[10px] font-black text-[#ff6b00] uppercase tracking-widest mb-1">Mi Billetera</p>
                    <p class="text-2xl font-black text-white">${{ number_format(Auth::user()->wallet->balance ?? 0, 0) }}</p>
                </div>
                
                <div class="flex items-center justify-between px-2">
                    <a href="{{ route('profile.edit') }}" class="text-[10px] font-bold text-white/30 hover:text-white uppercase tracking-widest transition-colors">Perfil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-[10px] font-bold text-red-500/50 hover:text-red-500 uppercase tracking-widest transition-colors">Salir</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ÁREA DE CONTENIDO (Fondo blanco redondeado) -->
        <main class="flex-1 bg-[#f8f9fa] md:rounded-l-[4rem] shadow-[-30px_0_60px_rgba(0,0,0,0.4)] overflow-y-auto relative">
            <!-- Top Bar -->
            <!-- Top Bar Corregido -->
<div class="px-12 py-8 flex justify-between items-center sticky top-0 bg-[#f8f9fa]/80 backdrop-blur-xl z-30">
    <h2 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.4em]">{{ $header ?? 'UNAB Plus System' }}</h2>
    
    <div class="flex items-center bg-gray-900 px-5 py-2.5 rounded-2xl shadow-2xl border border-white/5">
        <span class="text-[10px] font-black text-[#ff6b00] uppercase tracking-widest mr-3">{{ Auth::user()->name }}</span>
        <div class="w-8 h-8 bg-[#ff6b00] rounded-xl flex items-center justify-center text-white font-black text-xs shadow-lg shadow-[#ff6b00]/20">
            {{ substr(Auth::user()->name, 0, 1) }}
        </div>
    </div>
</div>

            <div class="px-12 pb-20">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- SISTEMA DE NOTIFICACIONES TOAST -->
    @if(session('success') || session('error'))
    <div id="toast" class="fixed bottom-10 right-10 z-[100] animate__animated animate__backInUp">
        <div class="{{ session('success') ? 'bg-gray-900' : 'bg-red-600' }} text-white px-8 py-5 rounded-[2.5rem] shadow-2xl flex items-center min-w-[320px] border border-white/10">
            <div class="mr-4">
                <div class="w-3 h-3 {{ session('success') ? 'bg-[#ff6b00]' : 'bg-white' }} rounded-full animate-ping"></div>
            </div>
            <div>
                <p class="text-[9px] font-black uppercase tracking-[0.2em] {{ session('success') ? 'text-[#ff6b00]' : 'text-red-200' }}">Aviso del Sistema</p>
                <p class="text-sm font-bold">{{ session('success') ?? session('error') }}</p>
            </div>
            <button onclick="document.getElementById('toast').remove()" class="ml-auto opacity-30 hover:opacity-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const t = document.getElementById('toast');
            if(t) {
                t.classList.remove('animate__backInUp');
                t.classList.add('animate__fadeOutDown');
                setTimeout(() => t.remove(), 1000);
            }
        }, 5000);
    </script>
    @endif
</body>
</html>