<x-app-layout>
    <x-slot name="header">Configuración de Perfil</x-slot>

    <div class="max-w-5xl mx-auto space-y-10 animate__animated animate__fadeIn">
        
        <!-- ENCABEZADO -->
        <div class="mb-10">
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter">Mi <span class="text-[#ff6b00]">Cuenta</span></h1>
            <p class="text-gray-400 mt-2 font-light">Gestiona tu información personal y seguridad de acceso.</p>
        </div>

        <!-- SECCIÓN: INFORMACIÓN DE PERFIL -->
        <div class="p-10 bg-white rounded-[3rem] border border-gray-100 shadow-sm transition-all hover:shadow-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- SECCIÓN: CAMBIAR CONTRASEÑA -->
        <div class="p-10 bg-white rounded-[3rem] border border-gray-100 shadow-sm transition-all hover:shadow-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- SECCIÓN: ELIMINAR CUENTA -->
        <div class="p-10 bg-red-50 rounded-[3rem] border border-red-100 shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

        <!-- PANEL DE DESARROLLADOR (RECUPERADO DE LA ANTERIOR) -->
        <div class="p-10 bg-[#0f1115] rounded-[3.5rem] shadow-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#ff6b00] rounded-full filter blur-[120px] opacity-10"></div>
            
            <div class="relative z-10">
                <h3 class="text-lg font-bold text-[#ff6b00] mb-4 uppercase tracking-[0.2em]">Herramientas de Demostración</h3>
                <div class="flex flex-wrap gap-4">
                    <!-- Botón Recarga -->
                    <form action="{{ route('wallet.recharge') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-white/10 hover:bg-[#ff6b00] text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all">
                            + Recargar $50.000
                        </button>
                    </form>

                    <!-- Botón Cambiar Rol -->
                    <form action="{{ route('profile.toggle_role') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-white/10 hover:bg-blue-600 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all">
                            Modo: {{ Auth::user()->role == 'professor' ? 'Estudiante' : 'Profesor' }}
                        </button>
                    </form>
                </div>
                <p class="text-[10px] text-white/20 mt-6 italic">* Estas opciones son exclusivas para la revisión del docente.</p>
            </div>
        </div>
    </div>
</x-app-layout>