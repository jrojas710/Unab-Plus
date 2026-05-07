<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // 1. Limpiar tablas para evitar duplicados
    \App\Models\Category::query()->delete();
    \App\Models\User::where('email', '!=', 'tu-email@ejemplo.com')->delete();

    // 2. Facultades UNAB
    $faculties = [
        'Ingeniería y Tecnologías' => ['Desarrollo Web', 'IA con Python', 'Ciberseguridad', 'Bases de Datos SQL', 'AWS Cloud'],
        'Ciencias de la Salud' => ['Anatomía Humana', 'Primeros Auxilios Avanzados', 'Gestión Hospitalaria', 'Nutrición Clínica'],
        'Artes y Humanidades' => ['Diseño Gráfico Pro', 'Fotografía Digital', 'Historia del Arte', 'Producción Musical'],
        'Administración y Negocios' => ['Finanzas Personales', 'Marketing Digital', 'Excel para Negocios', 'Liderazgo de Equipos'],
        'Ciencias Jurídicas' => ['Derecho Civil', 'Propiedad Intelectual', 'Derecho Laboral']
    ];

    // 3. Crear Profesor Principal
    $profe = \App\Models\User::create([
        'name' => 'Dr. Fabian Suarez',
        'email' => 'fsuarez@unab.edu.co',
        'password' => bcrypt('password'),
        'role' => 'professor',
        'type' => 'active'
    ]);
    \App\Models\Wallet::create(['user_id' => $profe->id, 'balance' => 0]);

    // 4. Generar 30 Cursos
    foreach ($faculties as $facultyName => $topics) {
        $cat = \App\Models\Category::create(['name' => $facultyName]);
        
        foreach ($topics as $topic) {
            $price = rand(50, 250) * 1000; // Precios entre 50k y 250k
            
            $curso = \App\Models\Course::create([
                'title' => $topic . " Certificado",
                'description' => "Este curso integral de $topic ofrece una visión profunda y práctica, diseñada por expertos de la UNAB para el mercado laboral actual. Incluye material descargable, mentoría y certificación oficial.",
                'price' => $price,
                'professor_id' => $profe->id,
                'category_id' => $cat->id,
                'image' => 'https://picsum.photos/seed/' . rand(1, 1000) . '/600/400' // Imagen real aleatoria
            ]);

            // 5. Agregar 4 Lecciones a CADA curso (Contenido Wow)
            $lecciones = ['Introducción y Fundamentos', 'Metodología Aplicada', 'Casos de Estudio Reales', 'Evaluación Final y Certificación'];
            foreach ($lecciones as $index => $lTitle) {
                \App\Models\Lesson::create([
                    'title' => $lTitle,
                    'content' => 'En este módulo exploraremos los conceptos avanzados de ' . $topic . '. Es vital seguir la guía PDF adjunta.',
                    'type' => ($index == 3) ? 'quiz' : 'video',
                    'course_id' => $curso->id,
                    'is_preview' => ($index == 0) // Solo la primera es gratis
                ]);
            }
        }
    }
    }   
}