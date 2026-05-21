<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Wallet;
use App\Models\Post;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Desactivamos revisiones de llaves foráneas para limpiar todo sin errores
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        Lesson::truncate();
        Enrollment::query()->delete();
        Review::query()->delete();
        Transaction::query()->delete();
        Course::query()->delete();
        Category::query()->delete();
        Wallet::query()->delete();
        Post::query()->delete();
        
        // Borramos todos los usuarios menos el tuyo (opcional, cámbialo por tu correo real)
        User::where('email', '!=', 'juan@unab.edu.co')->delete(); 

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // --- 1. CREAR BLOGS (Para llenar el Dashboard) ---
        $blogs = [
            'Cómo mejorar tu lógica de programación',
            'Tendencias de IA en la UNAB 2024',
            'Guía para tu primer empleo como desarrollador',
            'Beneficios de las micro-certificaciones',
            'Arquitectura de Software: Por dónde empezar',
            'El impacto del Cloud Computing en Santander',
            'Soft Skills para ingenieros modernos',
            'Metodologías Ágiles en proyectos universitarios'
        ];

        foreach ($blogs as $title) {
            Post::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => 'Descubre los mejores consejos para potenciar tu carrera profesional con este artículo exclusivo...',
                'content' => 'Este es el contenido completo del artículo. Aquí se detalla toda la información relevante para la comunidad académica de la UNAB.',
                'image' => 'https://picsum.photos/seed/' . rand(1, 100) . '/800/600'
            ]);
        }

        // --- 2. FACULTADES Y CURSOS ---
        $faculties = [
            'Ingeniería y Tecnologías' => ['Desarrollo Web', 'IA con Python', 'Ciberseguridad', 'Bases de Datos SQL', 'AWS Cloud', 'Mobile Flutter'],
            'Ciencias de la Salud' => ['Anatomía Humana', 'Primeros Auxilios', 'Gestión Hospitalaria', 'Nutrición Clínica', 'Psicología Cognitiva'],
            'Artes y Humanidades' => ['Diseño Gráfico Pro', 'Fotografía Digital', 'Historia del Arte', 'Producción Musical', 'Edición de Video'],
            'Administración y Negocios' => ['Finanzas Personales', 'Marketing Digital', 'Excel para Negocios', 'Liderazgo de Equipos', 'E-commerce'],
            'Ciencias Jurídicas' => ['Derecho Civil', 'Propiedad Intelectual', 'Derecho Laboral', 'Criminología', 'Derecho Digital']
        ];

        // --- 3. CREAR PROFESOR PRINCIPAL ---
        $profe = User::create([
            'name' => 'Dr. Fabian Suarez',
            'email' => 'fsuarez@unab.edu.co',
            'password' => bcrypt('password'),
            'role' => 'professor',
            'type' => 'active'
        ]);
        Wallet::create(['user_id' => $profe->id, 'balance' => 0]);

        // --- 4. GENERAR LOS 30 CURSOS ---
        foreach ($faculties as $facultyName => $topics) {
            $cat = Category::create(['name' => $facultyName]);
            
            foreach ($topics as $topic) {
                $price = rand(80, 300) * 1000;
                
                $curso = Course::create([
                    'title' => $topic . " Certificado",
                    'description' => "Domina $topic con este curso experto. Aprende desde las bases hasta niveles avanzados con la metodología de excelencia UNAB Plus.",
                    'price' => $price,
                    'professor_id' => $profe->id,
                    'category_id' => $cat->id,
                    'image' => 'https://picsum.photos/seed/' . rand(1, 1000) . '/600/400'
                ]);

                // 4 lecciones por curso
                $lecciones = ['Introducción y Fundamentos', 'Metodología UNAB', 'Casos de Éxito', 'Evaluación Final'];
                foreach ($lecciones as $index => $lTitle) {
                    Lesson::create([
                        'title' => $lTitle,
                        'content' => 'Contenido de la lección sobre ' . $topic,
                        'type' => ($index == 3) ? 'quiz' : 'video',
                        'course_id' => $curso->id,
                        'is_preview' => ($index == 0)
                    ]);
                }
            }
        }
    }
}