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

<style>
<style>
    /* 1. Generador de Estrellas Masivo */
    #stars-tiny, #stars-small, #stars-medium, #stars-large {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    }

    /* Capa 1: Polvo estelar fijo */
    #stars-tiny {
        width: 1px; height: 1px;
        box-shadow: 10px 10px #fff, 50px 150px #fff, 120px 280px #fff, 200px 400px #fff, 250px 30px #fff, 50px 500px #fff, 180px 600px #fff, 20px 700px #fff, 150px 800px #fff, 240px 100px #fff, 100px 350px rgba(255,107,0,0.3);
        opacity: 0.3;
    }

    /* Capa 2: Estrellas pequeñas con Parallax lento */
    #stars-small {
        width: 1.5px; height: 1.5px;
        box-shadow: 80px 200px #fff, 150px 400px #ff6b00, 220px 600px #fff, 40px 800px #fff, 260px 150px #fff, 120px 700px #fff;
        animation: floatStars 60s linear infinite;
    }

    /* Capa 3: Estrellas medianas titilantes */
    #stars-medium {
        width: 2px; height: 2px;
        box-shadow: 30px 100px #fff, 250px 300px #fff, 100px 550px #ff6b00, 200px 750px #fff;
        animation: twinkleStars 4s ease-in-out infinite;
    }

    /* Capa 4: Estrellas grandes (Puntos de Constelación) */
    #stars-large {
        width: 3px; height: 3px;
        box-shadow: 180px 120px #fff, 60px 450px #ff6b00, 230px 650px #fff;
        filter: blur(1px);
        animation: twinkleStars 6s ease-in-out infinite reverse;
    }

    /* 2. Nebulosas (Gases espaciales) */
    .nebula-orange {
        position: absolute; top: -10%; left: -20%; width: 140%; height: 50%;
        background: radial-gradient(circle, rgba(255,107,0,0.06) 0%, transparent 70%);
        filter: blur(60px);
        animation: pulseNebula 15s ease-in-out infinite;
    }
    .nebula-blue {
        position: absolute; bottom: 0; right: -20%; width: 120%; height: 40%;
        background: radial-gradient(circle, rgba(0,81,255,0.04) 0%, transparent 70%);
        filter: blur(60px);
    }

    /* 3. Animaciones */
    @keyframes floatStars {
        from { transform: translateY(0); }
        to { transform: translateY(-1000px); }
    }

    @keyframes twinkleStars {
        0%, 100% { opacity: 0.2; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    @keyframes pulseNebula {
        0%, 100% { opacity: 0.5; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.1); }
    }

    /* Efecto Glow en el Sidebar */
    .constellation-glow {
        position: absolute; inset: 0;
        background: linear-gradient(to bottom, transparent, rgba(255,107,0,0.02), transparent);
    }

    /* Refinamiento de fuentes y espaciado */
    aside nav a {
        backdrop-filter: blur(10px);
    }
</style>
</style>
<body class="font-sans antialiased bg-[#0f1115] text-gray-100 overflow-x-hidden">
    <div class="min-h-screen flex flex-col md:flex-row">
        
<!-- SIDEBAR CONSTELACIÓN PROFUNDA -->
<aside class="w-full md:w-72 bg-[#030405] flex flex-col justify-between p-8 border-r border-white/5 relative z-20 overflow-hidden">
    
    <!-- UNIVERSO DINÁMICO -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="nebula-orange"></div>
        <div class="nebula-blue"></div>
        
        <!-- Capas de Estrellas (Cientos de puntos de luz) -->
        <div id="stars-tiny"></div>
        <div id="stars-small"></div>
        <div id="stars-medium"></div>
        <div id="stars-large"></div>
        
        <!-- Efecto de Brillo de Constelación -->
        <div class="constellation-glow"></div>
    </div>

    <!-- CONTENIDO SUPERIOR -->
    <div class="relative z-10">
        <div class="mb-12 px-2 animate__animated animate__fadeIn">
            <a href="{{ route('dashboard') }}" class="text-3xl font-black tracking-tighter text-white flex items-center group">
                <div class="relative mr-3 transition-transform duration-500 group-hover:rotate-[360deg]">
                    <span class="bg-[#ff6b00] w-10 h-10 flex items-center justify-center rounded-xl shadow-[0_0_30px_rgba(255,107,0,0.4)]">U</span>
                    <div class="absolute inset-0 bg-[#ff6b00] rounded-xl blur-xl opacity-30"></div>
                </div>
                <span class="group-hover:text-[#ff6b00] transition-colors">UNAB</span><span class="text-[#ff6b00]">Plus</span>
            </a>
        </div>

        <nav class="space-y-4">
            @php
                $links = [
                    ['route' => 'dashboard', 'label' => 'Inicio', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'courses.index', 'label' => 'Marketplace', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['route' => 'courses.my_courses', 'label' => 'Mis Estudios', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13']
                ];
            @endphp

            @foreach($links as $link)
            <a href="{{ route($link['route']) }}" 
               class="group flex items-center px-5 py-4 rounded-[1.8rem] transition-all duration-500 relative overflow-hidden {{ request()->routeIs($link['route']) ? 'bg-white/10 backdrop-blur-2xl border border-white/20 shadow-[0_0_40px_rgba(0,0,0,0.5)]' : 'text-white/40 hover:text-white hover:bg-white/5' }}">
                
                @if(request()->routeIs($link['route']))
                    <div class="absolute inset-0 bg-gradient-to-r from-[#ff6b00]/30 to-transparent"></div>
                @endif

                <svg class="w-5 h-5 mr-4 relative z-10 transition-all group-hover:scale-125 {{ request()->routeIs($link['route']) ? 'text-[#ff6b00] drop-shadow-[0_0_8px_#ff6b00]' : 'opacity-30' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"></path>
                </svg>
                <span class="font-bold text-[10px] uppercase tracking-[0.3em] relative z-10">{{ $link['label'] }}</span>
            </a>
            @endforeach

            @if(Auth::user()->role == 'professor' || Auth::user()->role == 'admin')
    <a href="{{ route('courses.create') }}" 
       class="group flex items-center px-5 py-4 rounded-[1.8rem] transition-all duration-500 relative overflow-hidden {{ request()->routeIs('courses.create') ? 'bg-white/10 backdrop-blur-2xl border border-[#ff6b00]/40 shadow-[0_0_30px_rgba(255,107,0,0.2)]' : 'text-white/40 hover:text-white hover:bg-white/5 border border-transparent' }}">
        
        <!-- Efecto de Luz de Fondo (Solo si está activo) -->
        @if(request()->routeIs('courses.create'))
            <div class="absolute inset-0 bg-gradient-to-r from-[#ff6b00]/20 to-transparent"></div>
            <div class="absolute left-0 top-1/4 bottom-1/4 w-1 bg-[#ff6b00] rounded-full shadow-[0_0_15px_#ff6b00]"></div>
        @endif

        <!-- Icono con Brillo Naranja -->
        <div class="relative mr-4 z-10">
            <svg class="w-5 h-5 transition-all duration-500 group-hover:scale-125 {{ request()->routeIs('courses.create') ? 'text-[#ff6b00] drop-shadow-[0_0_8px_#ff6b00]' : 'text-[#ff6b00]/50 group-hover:text-[#ff6b00]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
            </svg>
        </div>

        <!-- Texto Principal -->
        <span class="font-bold text-[9px] uppercase tracking-[0.3em] relative z-10 transition-colors group-hover:text-white">
            Publicar Curso
        </span>
        
        <!-- Badge PRO Desplazado a la derecha -->
        <div class="ml-auto relative z-10">
            <span class="text-[7px] font-black bg-[#ff6b00] text-white px-2 py-0.5 rounded-lg shadow-[0_0_10px_rgba(255,107,0,0.5)] uppercase tracking-tighter">
                PRO
            </span>
        </div>

        <!-- Partículas de brillo internas (Solo visibles al pasar el mouse) -->
        <div class="absolute top-0 right-0 w-12 h-12 bg-[#ff6b00]/10 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </a>
@endif
        </nav>
    </div>

    <!-- WALLET CARD (Nave Espacial) -->
    <div class="relative z-10 mt-auto pt-8">
        <div class="bg-gradient-to-br from-white/[0.07] to-transparent backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-7 shadow-2xl group hover:border-[#ff6b00]/30 transition-all duration-700">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[9px] font-black text-gray-500 uppercase tracking-[0.4em]">Créditos Activos</p>
                <div class="w-2 h-2 bg-[#ff6b00] rounded-full animate-ping"></div>
            </div>
            <p class="text-3xl font-black text-white tracking-tighter">
                <span class="text-[#ff6b00] mr-1">$</span>{{ number_format(Auth::user()->wallet->balance ?? 0, 0) }}
            </p>
        </div>
        
        <div class="flex items-center justify-between mt-8 px-4">
            <a href="{{ route('profile.edit') }}" class="text-[9px] font-black text-white/20 hover:text-[#ff6b00] transition-colors uppercase tracking-[0.3em]">Ajustes</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-[9px] font-black text-red-500/40 hover:text-red-500 transition-colors uppercase tracking-[0.3em]">Salir</button>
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