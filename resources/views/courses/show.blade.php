<x-app-layout>
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @php
                $isInscribed = \App\Models\Enrollment::where('user_id', Auth::id())
                    ->where('course_id', $course->id)
                    ->exists();
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Columna Izquierda -->
                <div class="md:col-span-2">

                    <!-- Título -->
                    <h1 class="text-4xl font-black text-gray-900 mb-4">
                        {{ $course->title }}
                    </h1>

                    <!-- Video -->
                    <div class="aspect-video bg-black rounded-3xl overflow-hidden shadow-xl mb-8">
                        <iframe
                            class="w-full h-full"
                            src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                            frameborder="0"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <!-- Card principal -->
                    <div class="bg-white border border-gray-100 rounded-3xl p-8 shadow-sm">

                        <!-- Etiquetas -->
                        <div class="flex flex-wrap items-center gap-3 mb-6">

                            <span class="bg-orange-100 text-[#ff6b00] px-4 py-1 rounded-full text-sm font-bold">
                                {{ $course->category->name ?? 'General' }}
                            </span>

                            <span class="bg-gray-100 text-gray-600 px-4 py-1 rounded-full text-sm font-semibold">
                                Profesor: {{ $course->professor->name ?? 'Profesor UNAB' }}
                            </span>

                        </div>

                        <!-- Descripción -->
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">
                            Descripción del curso
                        </h3>

                        <p class="text-gray-700 leading-relaxed">
                            {{ $course->description }}
                        </p>

                        <!-- Temario -->
                        <div class="mt-10">

                            <h3 class="text-2xl font-bold mb-6 flex items-center">

                                <span class="bg-orange-100 text-[#ff6b00] p-2 rounded-lg mr-3">
                                    <svg class="w-6 h-6"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                </span>

                                Contenido del Curso (Temario)

                            </h3>

                            <div class="space-y-3">

                                @foreach($course->lessons as $lesson)

                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-sm transition">

                                        <div class="flex items-center">

                                            <span class="text-gray-400 mr-4 font-mono">
                                                {{ $loop->iteration }}.
                                            </span>

                                            <span class="font-medium text-gray-700">
                                                {{ $lesson->title }}
                                            </span>

                                        </div>

                                        @if($lesson->is_preview)

                                            <span class="text-[10px] bg-green-100 text-green-700 px-2 py-1 rounded-full font-bold uppercase">
                                                Gratis
                                            </span>

                                        @else

                                            <svg class="w-4 h-4 text-gray-300"
                                                 fill="currentColor"
                                                 viewBox="0 0 20 20">
                                                <path
                                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z">
                                                </path>
                                            </svg>

                                        @endif

                                    </div>

                                @endforeach

                            </div>

                        </div>

                        <!-- Contenido desbloqueado -->
                        @if($isInscribed)

                            <div id="contenido" class="mt-12">

                                <h3 class="text-2xl font-bold mb-6 text-gray-900">
                                    Tus Lecciones Disponibles
                                </h3>

                                <div class="space-y-4">

                                    @foreach($course->lessons as $lesson)

                                        <div class="border border-gray-100 rounded-2xl p-5 hover:shadow-md transition bg-white">

                                            <h4 class="font-bold text-lg text-gray-800 mb-1">
                                                ▶ {{ $lesson->title }}
                                            </h4>

                                            <p class="text-gray-600 text-sm">
                                                Lección desbloqueada para estudiantes inscritos.
                                            </p>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                            <!-- Formulario de Reseña -->
                            <div class="mt-12 p-8 bg-gray-50 rounded-3xl border border-gray-100">

                                <h3 class="text-2xl font-bold mb-4 text-gray-900">
                                    Calificar este curso
                                </h3>

                                <form action="{{ route('courses.review', $course->id) }}" method="POST">
                                    @csrf

                                    <div class="mb-4">

                                        <label class="block font-bold mb-2 text-gray-700">
                                            Puntuación (1-5)
                                        </label>

                                        <select
                                            name="rating"
                                            class="w-full rounded-xl border-gray-300 focus:border-[#ff6b00] focus:ring-[#ff6b00]">

                                            <option value="5">5 - Excelente</option>
                                            <option value="4">4 - Muy bueno</option>
                                            <option value="3">3 - Regular</option>
                                            <option value="2">2 - Malo</option>
                                            <option value="1">1 - Pésimo</option>

                                        </select>

                                    </div>

                                    <div class="mb-6">

                                        <label class="block font-bold mb-2 text-gray-700">
                                            Tu comentario
                                        </label>

                                        <textarea
                                            name="comment"
                                            rows="4"
                                            placeholder="Cuéntanos tu experiencia..."
                                            class="w-full rounded-xl border-gray-300 focus:border-[#ff6b00] focus:ring-[#ff6b00]"></textarea>

                                    </div>

                                    <button
                                        type="submit"
                                        class="bg-[#ff6b00] text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-600 transition">

                                        Enviar Reseña

                                    </button>

                                </form>

                            </div>

                        @endif

                        <!-- Sección de Reseñas -->
                        <div class="mt-16 border-t pt-10">

                            <h3 class="text-2xl font-bold mb-8 text-gray-800">
                                Opiniones de la Comunidad
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                @forelse($course->reviews as $review)

                                    <div class="animate__animated animate__fadeInLeft bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">

                                        <div class="flex items-center mb-4">

                                            <!-- Avatar inicial -->
                                            <div class="w-10 h-10 bg-orange-100 text-[#ff6b00] rounded-full flex items-center justify-center font-bold mr-3">
                                                {{ substr($review->user->name, 0, 1) }}
                                            </div>

                                            <div>

                                                <h4 class="font-bold text-gray-900">
                                                    {{ $review->user->name }}
                                                </h4>

                                                <div class="flex text-orange-400 text-xs">

                                                    @for($i = 0; $i < $review->rating; $i++)
                                                        ★
                                                    @endfor

                                                </div>

                                            </div>

                                        </div>

                                        <p class="text-gray-600 italic">
                                            "{{ $review->comment }}"
                                        </p>

                                        <p class="text-[10px] text-gray-400 mt-4 uppercase font-bold">
                                            {{ $review->created_at->diffForHumans() }}
                                        </p>

                                    </div>

                                @empty

                                    <p class="text-gray-500 italic">
                                        Este curso aún no tiene reseñas. ¡Sé el primero en calificarlo!
                                    </p>

                                @endforelse

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Columna Derecha -->
                <div class="border p-8 rounded-3xl shadow-2xl h-fit bg-white sticky top-10">

                    <p class="text-gray-500 font-bold uppercase text-xs mb-1">
                        Precio Público
                    </p>

                    <div class="text-2xl text-gray-400 line-through mb-2">
                        ${{ number_format($course->price, 0) }}
                    </div>

                    @php
                        $calc = new \App\Services\PurchaseService(
                            $course->price,
                            Auth::user()->type
                        );

                        $precioFinal = $calc->getFinalPrice();
                        $ahorro = $course->price - $precioFinal;
                    @endphp

                    <p class="text-[#ff6b00] font-bold uppercase text-xs mb-1">
                        Tu Precio (Socio UNAB)
                    </p>

                    <div class="text-5xl font-black mb-6 text-gray-900">
                        ${{ number_format($precioFinal, 0) }}
                    </div>

                    @if($ahorro > 0)

                        <div class="bg-orange-50 text-orange-700 p-4 rounded-2xl text-sm mb-6 border border-orange-100">
                            🎉 ¡Ahorras
                            <strong>${{ number_format($ahorro, 0) }}</strong>
                            por ser
                            <strong>{{ ucfirst(Auth::user()->type) }}</strong>!
                        </div>

                    @endif

                    <!-- Beneficios -->
                    <div class="space-y-3 mb-8">

                        <div class="flex items-center gap-3 text-sm text-gray-700">
                            <span>✅</span>
                            <span>Acceso ilimitado al contenido</span>
                        </div>

                        <div class="flex items-center gap-3 text-sm text-gray-700">
                            <span>🎓</span>
                            <span>Certificado de finalización</span>
                        </div>

                        <div class="flex items-center gap-3 text-sm text-gray-700">
                            <span>📱</span>
                            <span>Acceso desde cualquier dispositivo</span>
                        </div>

                    </div>

                    <!-- Estado -->
                    @if($isInscribed)

                        <div class="w-full bg-green-100 text-green-700 font-bold py-4 rounded-2xl text-center border border-green-200">
                            ✅ Ya eres parte de este curso
                        </div>

                        <a href="#contenido"
                           class="block text-center mt-4 text-[#ff6b00] font-bold hover:underline">
                            Ver mis lecciones
                        </a>

                    @else

                        <!-- Compra -->
                        <form action="{{ route('courses.purchase', $course->id) }}" method="POST">
                            @csrf

<button type="submit" 
   class="w-full bg-[#ff6b00] text-white font-black py-4 rounded-2xl transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-orange-300 transform">
    Inscribirme con Saldo UNAB
</button>

                        </form>

                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>