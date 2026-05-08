<x-app-layout>
    <x-slot name="header">Visualización de Curso</x-slot>

    <div class="py-12 bg-[#fcfcfc]">
        <div class="max-w-7xl mx-auto px-6">

            @php
                $isInscribed = \App\Models\Enrollment::where('user_id', Auth::id())
                    ->where('course_id', $course->id)
                    ->exists();
                
                // Lógica de Precios (OOP)
                $calc = new \App\Services\PurchaseService($course->price, Auth::user()->type);
                $precioFinal = $calc->getFinalPrice();
                $ahorro = $course->price - $precioFinal;
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

                <!-- COLUMNA IZQUIERDA (CONTENIDO) -->
                <div class="lg:col-span-2 space-y-10">

                    <!-- 1. Cabecera del Curso -->
                    <div class="animate__animated animate__fadeIn">
                        <nav class="flex mb-4 text-[10px] font-black uppercase tracking-widest text-gray-400">
                            <a href="{{ route('courses.index') }}" class="hover:text-[#ff6b00]">Marketplace</a>
                            <span class="mx-2">/</span>
                            <span class="text-[#ff6b00]">{{ $course->category->name ?? 'General' }}</span>
                        </nav>
                        <h1 class="text-5xl font-black text-gray-900 leading-tight mb-6">
                            {{ $course->title }}
                        </h1>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center bg-white px-4 py-2 rounded-2xl shadow-sm border border-gray-100">
                                <div class="w-6 h-6 bg-orange-500 rounded-lg mr-3 flex items-center justify-center text-white text-[10px] font-bold">
                                    {{ substr($course->professor->name ?? 'P', 0, 1) }}
                                </div>
                                <span class="text-sm font-bold text-gray-700">Prof. {{ $course->professor->name ?? 'Experto UNAB' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Video Player Estilo Cinema -->
                    <div class="animate__animated animate__zoomIn bg-gray-900 rounded-[3rem] overflow-hidden shadow-2xl border-[12px] border-white relative">
                        <div class="aspect-video">
                            <iframe class="w-full h-full" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allowfullscreen></iframe>
                        </div>
                        @if(!$isInscribed)
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center text-white p-10 text-center">
                                <div>
                                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    <h4 class="text-2xl font-black mb-2">Contenido Protegido</h4>
                                    <p class="text-sm text-gray-300">Inscríbete para desbloquear todas las lecciones y recursos.</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- 3. Card de Información General -->
                    <div class="bg-white border border-gray-50 rounded-[3rem] p-10 shadow-sm animate__animated animate__fadeInUp">
                        <h3 class="text-2xl font-black mb-6 text-gray-900 flex items-center">
                            <span class="w-2 h-8 bg-[#ff6b00] rounded-full mr-4"></span>
                            Descripción del Curso
                        </h3>
                        <p class="text-gray-800 leading-relaxed text-lg font-medium italic">
                            "{{ $course->description }}"
                        </p>

                        <!-- 4. Temario / Currículo -->
                        <div class="mt-16">
                            <h3 class="text-2xl font-black mb-8 text-gray-900">Estructura de la Certificación</h3>
                            <div class="space-y-4">
                                @foreach($course->lessons as $lesson)
                                    <div class="flex items-center justify-between p-6 bg-gray-50 rounded-3xl border border-transparent hover:border-orange-200 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                                        <div class="flex items-center">
                                            <span class="text-gray-300 mr-6 font-black text-2xl italic group-hover:text-[#ff6b00]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div>
                                                <h4 class="font-bold text-gray-800 text-lg">{{ $lesson->title }}</h4>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $lesson->type }}</p>
                                            </div>
                                        </div>
                                        @if($lesson->is_preview)
                                            <span class="bg-green-100 text-green-700 px-4 py-1.5 rounded-full text-[10px] font-black uppercase">Gratis</span>
                                        @else
                                            <svg class="w-5 h-5 text-gray-200 group-hover:text-[#ff6b00]" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"></path></svg>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 5. Área de Estudiantes (Contenido Desbloqueado) -->
                        @if($isInscribed)
                            <div id="contenido" class="mt-20 pt-10 border-t border-gray-100 animate__animated animate__fadeIn">
                                <h3 class="text-3xl font-black mb-8 text-gray-900">Recursos Exclusivos</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($course->lessons as $lesson)
                                        <div class="p-6 bg-[#0f1115] rounded-[2rem] shadow-xl border border-white/5 group hover:border-[#ff6b00] transition-all">
                                            <div class="text-[#ff6b00] mb-3">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                            <h4 class="font-bold text-white mb-2">{{ $lesson->title }}</h4>
                                            <button class="text-[10px] font-black uppercase text-[#ff6b00] tracking-widest">Abrir Recurso →</button>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Formulario de Reseña Mejorado -->
                                <div class="mt-16 p-10 bg-orange-50 rounded-[3rem] border border-orange-100">
                                    <h3 class="text-2xl font-black mb-2 text-gray-900">¿Qué te pareció el curso?</h3>
                                    <p class="text-orange-700 text-sm mb-8 font-medium">Tu opinión ayuda a mejorar la comunidad experta UNAB.</p>
                                    
                                    @if ($errors->any())
                                        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-2xl text-xs font-bold">
                                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                        </div>
                                    @endif

                                    <form action="{{ route('courses.review', $course->id) }}" method="POST" class="space-y-6">
                                        @csrf
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-[10px] font-black text-orange-800 uppercase tracking-widest mb-2 ml-2">Puntuación</label>
                                                <select name="rating" class="w-full rounded-2xl border-none bg-white py-4 px-6 font-bold text-gray-900 focus:ring-2 focus:ring-[#ff6b00]">
                                                    <option value="5">5 - Excelente</option>
                                                    <option value="4">4 - Muy bueno</option>
                                                    <option value="3">3 - Regular</option>
                                                    <option value="2">2 - Malo</option>
                                                    <option value="1">1 - Pésimo</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-orange-800 uppercase tracking-widest mb-2 ml-2">Comentario detallado</label>
                                            <textarea name="comment" rows="4" class="w-full rounded-[2rem] border-none bg-white py-4 px-6 text-gray-900 placeholder-orange-200 focus:ring-2 focus:ring-[#ff6b00]" placeholder="Cuéntanos tu experiencia..."></textarea>
                                        </div>
                                        <button type="submit" class="bg-gray-900 text-white px-10 py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-[#ff6b00] transition-all transform hover:-translate-y-1 shadow-xl">
                                            Enviar Calificación
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        <!-- 6. Galería de Reseñas -->
                        <div class="mt-20 border-t border-gray-50 pt-16">
                            <h3 class="text-3xl font-black mb-10 text-gray-900">Opiniones de la <span class="text-[#ff6b00]">Comunidad</span></h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @forelse($course->reviews as $review)
                                    <div class="animate__animated animate__fadeInUp bg-gray-50 p-8 rounded-[2.5rem] border border-gray-100">
                                        <div class="flex items-center mb-6">
                                            <div class="w-12 h-12 bg-white text-[#ff6b00] rounded-2xl flex items-center justify-center font-black shadow-sm mr-4 border border-gray-100">
                                                {{ substr($review->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h4 class="font-black text-gray-900 text-sm uppercase">{{ $review->user->name }}</h4>
                                                <div class="flex text-[#ff6b00] mt-1 italic text-xs">★★★★★</div>
                                            </div>
                                        </div>
                                        <p class="text-gray-700 font-medium leading-relaxed italic">"{{ $review->comment }}"</p>
                                        <p class="text-[9px] text-gray-400 mt-6 uppercase font-black tracking-widest">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                @empty
                                    <div class="col-span-full py-16 text-center bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-100">
                                        <p class="text-gray-400 font-bold italic">Aún no hay reseñas. ¡Sé el primero!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA DERECHA (SIDEBAR DE COMPRA) -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6 animate__animated animate__fadeInRight">
                        
                        <!-- Card de Precio -->
                        <div class="bg-white p-10 rounded-[3.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.1)] border border-gray-50 text-center">
                            <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-2">Precio Regular</p>
                            <p class="text-2xl text-gray-300 line-through font-bold mb-4">${{ number_format($course->price, 0) }}</p>
                            
                            <p class="text-[11px] font-black text-[#ff6b00] uppercase tracking-widest mb-2">Tu Inversión (Socio UNAB)</p>
                            <div class="text-6xl font-black text-gray-900 tracking-tighter mb-8">
                                <span class="text-2xl font-black text-[#ff6b00]">$</span>{{ number_format($precioFinal, 0) }}
                            </div>

                            @if($ahorro > 0)
                                <div class="bg-orange-50 text-orange-700 p-4 rounded-2xl text-xs font-black uppercase mb-8 border border-orange-100">
                                    🎁 Ahorras ${{ number_format($ahorro, 0) }} por ser {{ ucfirst(Auth::user()->type) }}
                                </div>
                            @endif

                            @if($isInscribed)
                                <div class="w-full bg-green-50 text-green-700 font-black py-5 rounded-3xl text-center border border-green-100 text-[10px] uppercase tracking-widest mb-4">
                                    ✅ Inscripción Confirmada
                                </div>
                                <a href="#contenido" class="block text-[#ff6b00] font-black text-xs uppercase tracking-widest hover:underline">Ir a mis lecciones ↓</a>
                            @else
                                <form action="{{ route('courses.purchase', $course->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-[#ff6b00] text-white font-black py-5 rounded-3xl transition-all duration-300 hover:scale-105 hover:bg-orange-600 shadow-2xl shadow-orange-200 uppercase text-xs tracking-widest">
                                        Inscribirme ahora
                                    </button>
                                </form>
                            @endif

                            <!-- Beneficios en Sidebar -->
                            <div class="mt-10 pt-10 border-t border-gray-50 space-y-5">
                                <div class="flex items-center text-left">
                                    <div class="w-8 h-8 rounded-full bg-green-50 flex items-center justify-center text-green-600 mr-4">✓</div>
                                    <span class="text-xs font-bold text-gray-500">Acceso de por vida</span>
                                </div>
                                <div class="flex items-center text-left">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 mr-4">🎓</div>
                                    <span class="text-xs font-bold text-gray-500">Certificado Oficial UNAB</span>
                                </div>
                                <div class="flex items-center text-left">
                                    <div class="w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 mr-4">📱</div>
                                    <span class="text-xs font-bold text-gray-500">Multidispositivo</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card de Ayuda -->
                        <div class="bg-gray-900 p-8 rounded-[3rem] shadow-xl">
                            <h4 class="text-white font-bold mb-2">¿Necesitas ayuda?</h4>
                            <p class="text-white/40 text-[10px] font-bold uppercase tracking-widest mb-4">Soporte Académico</p>
                            <button class="w-full py-3 bg-white/5 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-white/10 transition-all">Contactar Soporte</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>