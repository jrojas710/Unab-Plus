<x-app-layout>
    <x-slot name="header">Editor de Contenido Experto</x-slot>

    <div class="max-w-4xl mx-auto py-10 animate__animated animate__fadeIn">
        
        <!-- ENCABEZADO DE SECCIÓN -->
        <div class="mb-12 text-center">
            <span class="text-[#ff6b00] font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Panel de Docente</span>
            <h1 class="text-5xl font-black text-gray-900 leading-tight">
                Crear nueva <br><span class="text-orange-500">Micro-certificación</span>
            </h1>
            <p class="text-gray-400 mt-4 text-lg font-light">Estructura tu conocimiento y compártelo con la comunidad UNAB.</p>
        </div>

        <!-- TARJETA DEL FORMULARIO (ESTILO OSCURO PREMIUM) -->
        <div class="bg-[#0f1115] rounded-[3.5rem] p-12 shadow-2xl border border-white/5 relative overflow-hidden">
            <!-- Resplandor naranja de fondo -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#ff6b00] rounded-full filter blur-[120px] opacity-10"></div>

            @if ($errors->any())
                <div class="mb-8 p-6 bg-red-500/10 border border-red-500/20 rounded-3xl animate__animated animate__shakeX">
                    <p class="text-red-500 font-bold text-xs uppercase tracking-widest mb-2">Se encontraron errores:</p>
                    <ul class="text-red-400 text-sm italic">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courses.store') }}" method="POST" class="space-y-8 relative z-10">
                @csrf

                <!-- Título del Curso -->
                <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <label class="block text-[10px] font-black text-[#ff6b00] uppercase tracking-[0.2em] mb-3 ml-4 italic">Título de la Certificación</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                        class="w-full bg-white/5 border border-white/10 rounded-[2rem] py-5 px-8 text-white placeholder-white/20 focus:border-[#ff6b00] focus:ring-0 transition-all text-lg font-bold"
                        placeholder="Ej: Master en Arquitectura de Microservicios" required>
                </div>

                <!-- Descripción Larga -->
                <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <label class="block text-[10px] font-black text-[#ff6b00] uppercase tracking-[0.2em] mb-3 ml-4 italic">Descripción Detallada</label>
                    <textarea name="description" rows="5" 
                        class="w-full bg-white/5 border border-white/10 rounded-[2.5rem] py-5 px-8 text-white placeholder-white/20 focus:border-[#ff6b00] focus:ring-0 transition-all italic leading-relaxed"
                        placeholder="Explica de qué trata el curso, a quién va dirigido y qué competencias desarrollará el estudiante..." required>{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Precio -->
                    <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                        <label class="block text-[10px] font-black text-[#ff6b00] uppercase tracking-[0.2em] mb-3 ml-4 italic">Inversión (Créditos UNAB)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-6 flex items-center text-[#ff6b00] font-black">$</span>
                            <input type="number" name="price" value="{{ old('price') }}"
                                class="w-full bg-white/5 border border-white/10 rounded-[2rem] py-5 pl-12 pr-8 text-white focus:border-[#ff6b00] focus:ring-0 transition-all font-black text-xl"
                                placeholder="0" required>
                        </div>
                    </div>

                    <!-- Facultad/Categoría -->
                    <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                        <label class="block text-[10px] font-black text-[#ff6b00] uppercase tracking-[0.2em] mb-3 ml-4 italic">Facultad Académica</label>
                        <select name="category_id" 
                            class="w-full bg-white/5 border border-white/10 rounded-[2rem] py-5 px-8 text-white focus:border-[#ff6b00] focus:ring-0 transition-all font-bold appearance-none cursor-pointer">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" class="bg-[#0f1115] text-white">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Botón de Publicación -->
                <div class="pt-6 animate__animated animate__fadeInUp" style="animation-delay: 0.5s">
                    <button type="submit" 
                        class="w-full bg-[#ff6b00] hover:bg-orange-600 text-white font-black py-6 rounded-[2rem] shadow-2xl shadow-orange-500/20 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center uppercase tracking-widest text-sm">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                        Lanzar Curso al Marketplace
                    </button>
                    <p class="text-center text-white/20 text-[9px] font-bold uppercase tracking-widest mt-6 italic">
                        * Al publicar, el curso estará disponible inmediatamente para toda la comunidad UNAB.
                    </p>
                </div>
            </form>
        </div>

        <!-- Botón Volver -->
        <div class="mt-10 text-center">
            <a href="{{ route('courses.index') }}" class="text-gray-400 hover:text-gray-600 font-bold text-xs uppercase tracking-widest transition-colors">
                ← Cancelar y volver al Marketplace
            </a>
        </div>
    </div>
</x-app-layout>