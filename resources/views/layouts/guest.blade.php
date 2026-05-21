<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNAB Plus | Acceso</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bg-mesh {
            background-color: #0f1115;
            background-image: 
                radial-gradient(at 0% 0%, rgba(255, 107, 0, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(255, 107, 0, 0.05) 0px, transparent 50%);
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">  
        
        <!-- LADO IZQUIERDO: Branding y Profundidad -->
        <div class="hidden lg:flex flex-col justify-between p-12 bg-mesh relative overflow-hidden">
            <div class="relative z-10">
                <a href="/" class="text-3xl font-black text-white flex items-center tracking-tighter">
                    <span class="bg-[#ff6b00] w-10 h-10 flex items-center justify-center rounded-xl mr-3 shadow-lg shadow-orange-500/20">U</span>
                    UNAB<span class="text-[#ff6b00]">Plus</span>
                </a>
            </div>

            <div class="relative z-10">
                <h2 class="text-6xl font-extrabold text-white leading-tight animate__animated animate__fadeInLeft">
                    El futuro de tu <br> <span class="text-[#ff6b00]">carrera</span> comienza aquí.
                </h2>
                <p class="mt-6 text-gray-400 text-lg max-w-md font-light leading-relaxed">
                    Accede a la red de micro-certificaciones más exclusiva de la universidad UNAB. Aprende de los expertos, de los mejores profesores y potencia tu perfil.
                </p>
            </div>

            <div class="relative z-10 flex items-center text-gray-500 text-sm font-medium">
                <div class="flex -space-x-2 mr-4">
                    <img class="w-8 h-8 rounded-full border-2 border-[#0f1115]" src="https://i.pravatar.cc/100?u=1">
                    <img class="w-8 h-8 rounded-full border-2 border-[#0f1115]" src="https://i.pravatar.cc/100?u=2">
                    <img class="w-8 h-8 rounded-full border-2 border-[#0f1115]" src="https://i.pravatar.cc/100?u=3">
                </div>
                +1,200 estudiantes activos
            </div>
        </div>

        <!-- LADO DERECHO: Formulario centrado -->
        <div class="flex items-center justify-center p-8 bg-white lg:bg-gray-50/30">
            <div class="w-full max-w-md animate__animated animate__fadeIn">
                <!-- Logo para móvil -->
                <div class="lg:hidden mb-10 text-center">
                    <span class="text-3xl font-black text-gray-900">UNAB<span class="text-[#ff6b00]">Plus</span></span>
                </div>
                
                <div class="bg-white lg:p-12 lg:rounded-[3rem] lg:shadow-[0_20px_50px_rgba(0,0,0,0.05)]">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>