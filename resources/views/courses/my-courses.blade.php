<x-app-layout>
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold mb-6">Mis Cursos <span class="text-[#ff6b00]">UNAB</span></h1>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($enrollments as $enrollment)
                    <div class="border p-4 rounded-lg shadow">
                        <h2 class="text-xl font-bold">{{ $enrollment->course->title }}</h2>
                        <div class="w-full bg-gray-200 rounded-full h-2.5 my-4">
                            <div class="bg-[#ff6b00] h-2.5 rounded-full" style="width: {{ $enrollment->progress }}%"></div>
                        </div>
                        <a href="{{ route('courses.show', $enrollment->course->id) }}" class="text-[#ff6b00] font-bold">Continuar aprendiendo →</a>
                    </div>
                @empty
                    <p>Aún no te has inscrito en ningún curso. ¡Ve al <a href="{{ route('courses.index') }}" class="text-[#ff6b00] underline">Marketplace</a>!</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>