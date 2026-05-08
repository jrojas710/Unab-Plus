<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\Review;
use App\Models\Wallet;
use App\Models\User;
use App\Services\PurchaseService;
use App\Classes\WalletManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // Listado de cursos (Marketplace) con filtros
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

    // Detalle del curso y lecciones (Autocontenido)
    public function show($id)
    {
        $course = Course::with(['lessons', 'reviews.user', 'professor'])->findOrFail($id);
        return view('courses.show', compact('course'));
    }

    // Proceso de compra con Lógica OOP y Saldo Virtual
    public function purchase(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $user = Auth::user();

        // Asegurar que el usuario tenga billetera
        if (!$user->wallet) {
            Wallet::create(['user_id' => $user->id, 'balance' => 0]);
            $user->load('wallet');
        }

        // REQUERIMIENTO OOP: Uso de Servicio para calcular precio con descuento por rol
        $purchaseProcessor = new PurchaseService($course->price, $user->type);
        $totalToPay = $purchaseProcessor->getFinalPrice();

        // Validar saldo
        if ($user->wallet->balance < $totalToPay) {
            return back()->with('error', 'Saldo insuficiente. Necesitas $' . number_format($totalToPay) . ' créditos.');
        }

        // REQUERIMIENTO OOP: Uso de WalletManager con atributos privados y métodos de cálculo
        try {
            $walletManager = new WalletManager($user->wallet->balance);
            $walletManager->setAmountToChange(-$totalToPay);
            
            $user->wallet->balance = $walletManager->getNewBalance();
            $user->wallet->save();

            // Persistencia: Inscripción
            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'progress' => 0
            ]);

            // Persistencia: Auditoría de Transacción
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

    // Cursos inscritos por el estudiante
    public function myCourses()
    {
        $user = Auth::user();
        $enrollments = Enrollment::where('user_id', $user->id)->with('course')->get();
        return view('courses.my-courses', compact('enrollments'));
    }

    // Vista de creación de curso (Rol Profesor)
    public function create()
    {
        $categories = Category::all();
        return view('courses.create', compact('categories'));
    }

    // Guardar nuevo curso (Validación de Formularios)
    public function store(Request $request) {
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

    // ESTO dispara el mensaje flotante que pusimos en app.blade.php
    return redirect()->route('courses.index')->with('success', '¡Excelente! Tu curso ha sido publicado exitosamente.');
}

    // Simulación de Recarga de Saldo (Demo)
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

    // Simulación de cambio de rol (Demo)
    public function toggleRole()
    {
        $user = User::find(Auth::id());
        $user->role = ($user->role == 'professor') ? 'student' : 'professor';
        $user->save();
        
        return back()->with('success', 'Rol actualizado a: ' . strtoupper($user->role));
    }

    // Guardar Reseña (Validación)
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