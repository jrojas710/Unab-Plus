<x-app-layout>
    <div class="py-12 bg-white">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold mb-6 text-[#ff6b00]">Publicar nuevo Curso Experto</h1>
            <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-bold">Título del Curso</label>
                    <input type="text" name="title" class="w-full border-gray-300 rounded-lg" required>
                </div>
                <div>
                    <label class="block font-bold">Descripción</label>
                    <textarea name="description" class="w-full border-gray-300 rounded-lg"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Precio (Créditos)</label>
                        <input type="number" name="price" class="w-full border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block font-bold">Facultad/Categoría</label>
                        <select name="category_id" class="w-full border-gray-300 rounded-lg">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
<button type="submit" 
   class="w-full bg-[#ff6b00] text-white font-bold py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-lg">
    Publicar en UNAB Plus
</button>
            </form>
        </div>
    </div>
</x-app-layout>