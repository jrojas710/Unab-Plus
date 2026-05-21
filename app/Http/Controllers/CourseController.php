<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\Review;
use App\Models\Wallet;
use App\Models\User;
use App\Models\Post; // Importante para la sección de Blogs
use App\Services\PurchaseService;
use App\Classes\WalletManager;
use App\Classes\CertificateGenerator; // Clase OOP para certificados
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseController extends Controller {

    public function dashboard()
    {
        $user = Auth::user();
        // 1. Cargamos los cursos del usuario
        $enrollments = Enrollment::where('user_id', $user->id)->with('course')->get();
        
        // 2. Cargamos los blogs (ESTO ES LO QUE FALTABA)
        $posts = Post::latest()->take(6)->get(); 
        
        // 3. Enviamos AMBAS variables a la vista
        return view('dashboard', compact('enrollments', 'posts'));
    }

    /**
     * Marketplace de cursos con filtros por categoría.
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Course::query();

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $courses = $query->with('professor', 'category')->get();
        return view('courses.index', compact('courses', 'categories'));
    }

    /**
     * Detalle del curso, lecciones y reseñas.
     */
    public function show($id)
    {
        $course = Course::with(['lessons', 'reviews.user', 'professor'])->findOrFail($id);
        return view('courses.show', compact('course'));
    }

    /**
     * Proceso de compra utilizando lógica OOP y Wallet.
     */
    public function purchase(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $user = Auth::user();

        if (!$user->wallet) {
            Wallet::create(['user_id' => $user->id, 'balance' => 0]);
            $user->load('wallet');
        }

        // REQUERIMIENTO OOP: Cálculo de precio con descuentos institucionales
        $purchaseProcessor = new PurchaseService($course->price, $user->type);
        $totalToPay = $purchaseProcessor->getFinalPrice();

        if ($user->wallet->balance < $totalToPay) {
            return back()->with('error', 'Saldo insuficiente. Necesitas $' . number_format($totalToPay) . ' créditos.');
        }

        // REQUERIMIENTO OOP: Gestión de Wallet con atributos privados
        try {
            $walletManager = new WalletManager($user->wallet->balance);
            $walletManager->setAmountToChange(-$totalToPay);
            
            $user->wallet->balance = $walletManager->getNewBalance();
            $user->wallet->save();

            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'progress' => 0
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'amount' => $totalToPay,
                'type' => 'purchase',
                'description' => 'Compra curso: ' . $course->title
            ]);

            return redirect()->route('courses.my_courses')->with('success', '¡Inscripción exitosa! Disfruta tu curso.');
            
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Listado de cursos comprados por el estudiante.
     */
    public function myCourses()
    {
        $user = Auth::user();
        $enrollments = Enrollment::where('user_id', $user->id)->with('course')->get();
        return view('courses.my-courses', compact('enrollments'));
    }

    /**
     * Lógica de progreso: Marca una lección como completada.
     */
    public function completeLesson(Request $request, $courseId)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
                                ->where('course_id', $courseId)
                                ->firstOrFail();

        // Incremento de progreso basado en el número de lecciones
        $course = Course::with('lessons')->find($courseId);
        $step = 100 / max($course->lessons->count(), 1);
        
        $enrollment->progress = min($enrollment->progress + $step, 100);
        $enrollment->save();

        return back()->with('success', '¡Lección completada! Tu progreso ha aumentado.');
    }

    /**
     * Generación de certificado digital usando clase OOP.
     */
    public function viewCertificate($courseId)
    {
        $course = Course::findOrFail($courseId);
        $enrollment = Enrollment::where('user_id', Auth::id())
                                ->where('course_id', $courseId)
                                ->first();

        if (!$enrollment || $enrollment->progress < 100) {
            return back()->with('error', 'Debes completar el 100% del curso para obtener el certificado.');
        }

        // REQUERIMIENTO OOP: Uso de clase con getters/setters y atributos privados
        $certificate = new CertificateGenerator(Auth::user()->name, $course->title);

        return view('courses.certificate', compact('certificate'));
    }

    /**
     * Formulario para que el profesor cree un curso.
     */
    public function create()
    {
        $categories = Category::all();
        return view('courses.create', compact('categories'));
    }

    /**
     * Guarda el curso creado (Validado).
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|min:20'
        ]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'professor_id' => Auth::id(),
            'image' => 'https://picsum.photos/seed/' . rand(1, 1000) . '/600/400'
        ]);

        return redirect()->route('courses.index')->with('success', '¡Excelente! Tu curso ha sido publicado exitosamente.');
    }

    /**
     * Función Demo: Recarga de saldo rápida.
     */
    public function recharge()
    {
        $user = Auth::user();
        if (!$user->wallet) {
            Wallet::create(['user_id' => $user->id, 'balance' => 0]);
            $user->refresh();
        }
        
        $user->wallet->balance += 50000;
        $user->wallet->save();

        return back()->with('success', '¡Recarga exitosa! Se han sumado $50.000 a tu Saldo UNAB.');
    }

    /**
     * Función Demo: Alternar entre rol Profesor/Estudiante.
     */
    public function toggleRole()
{
    $user = User::find(Auth::id());
    // Aseguramos que el rol sea 'professor' o 'student' en minúsculas
    $user->role = ($user->role == 'professor') ? 'student' : 'professor';
    $user->save();
    
    return back()->with('success', 'Modo ' . strtoupper($user->role) . ' activado.');
}

    /**
     * Guarda la reseña del curso (Validado).
     */
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'course_id' => $id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', '¡Gracias por calificar este curso!');
    }
}