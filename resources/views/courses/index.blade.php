<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-black text-gray-900 mb-3">
                    Marketplace <span class="text-[#ff6b00]">UNAB Plus</span>
                </h1>

                <p class="text-gray-500 text-lg">
                    Explora cursos exclusivos creados por docentes y expertos.
                </p>
            </div>

            <!-- Categorías -->
            <div class="mb-10 flex flex-wrap gap-3">
                <a href="{{ route('courses.index') }}"
                   class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-full text-sm font-semibold hover:bg-gray-300 transition">
                    Todos
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('courses.index', ['category' => $cat->id]) }}"
                       class="px-5 py-2.5 bg-orange-100 text-[#ff6b00] rounded-full text-sm font-semibold hover:bg-[#ff6b00] hover:text-white transition-all duration-300">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <!-- Cursos -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($courses as $course)

                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">

                        <!-- Imagen -->
                        <div class="relative overflow-hidden">
                            <img
                                src="{{ $course->image ?? 'https://via.placeholder.com/600x400' }}"
                                class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">

                            <!-- Categoría -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-[#ff6b00] shadow-sm">
                                    {{ $course->category->name ?? 'General' }}
                                </span>
                            </div>
                        </div>

                        <!-- Contenido -->
                        <div class="p-6">

                            <h3 class="text-xl font-bold text-gray-900 mb-2 leading-tight h-14 overflow-hidden">
                                {{ $course->title }}
                            </h3>

                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 italic">
                                Por: {{ $course->professor->name ?? 'Profesor UNAB' }}
                            </p>

                            <p class="text-gray-600 text-sm mb-5 line-clamp-3">
                                {{ Str::limit($course->description, 100) }}
                            </p>

                            <!-- Footer -->
                            <div class="flex items-center justify-between border-t pt-4">

                                <div>
                                    <p class="text-xs text-gray-400 uppercase font-bold">
                                        Inversión
                                    </p>

                                    <p class="text-2xl font-black text-[#ff6b00]">
                                        ${{ number_format($course->price, 0) }}
                                    </p>
                                </div>

                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="bg-[#ff6b00] text-white px-6 py-2 rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-200">
                                    Ver Curso
                                </a>

                            </div>
                        </div>
                    </div>

                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>