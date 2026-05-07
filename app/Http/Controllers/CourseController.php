<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller {

public function storeReview(Request $request, $id) {
    // Validación de Formulario (Requisito)
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|min:10',
    ]);

    \App\Models\Review::create([
        'user_id' => auth()->id(),
        'course_id' => $id,
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return back()->with('success', '¡Gracias por tu calificación!');
}

public function toggleRole() {
    $user = \App\Models\User::find(auth()->id());
    $user->role = ($user->role == 'professor') ? 'student' : 'professor';
    $user->save();
    
    return back()->with('success', 'Rol actualizado a: ' . strtoupper($user->role));
}

public function recharge() {
    $user = Auth::user();
    if (!$user->wallet) {
        \App\Models\Wallet::create(['user_id' => $user->id, 'balance' => 0]);
        $user->refresh();
    }
    
    $user->wallet->balance += 50000;
    $user->wallet->save();

    return back()->with('success', '¡Recarga exitosa! Se han sumado $50.000 a tu Saldo UNAB.');
}

    public function create() {
        $categories = \App\Models\Category::all();
        return view('courses.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required'
        ]);

    Course::create([
        'title' => $request->title,
        'description' => $request->description,
        'price' => $request->price,
        'category_id' => $request->category_id,
        'professor_id' => Auth::id(), // El usuario logueado es el profesor
    ]);

    return redirect()->route('courses.index')->with('success', 'Curso creado con éxito');
}
    
    public function myCourses() {
    $user = Auth::user();
    // Obtenemos los cursos en los que el usuario está inscrito
    $enrollments = Enrollment::where('user_id', $user->id)->with('course')->get();
    return view('courses.my-courses', compact('enrollments'));
    }

    public function index(Request $request) {
        $categories = \App\Models\Category::all();
        $query = Course::query();

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $courses = $query->with('professor')->get();
        return view('courses.index', compact('courses', 'categories'));
    }

    public function show($id) {
        $course = Course::with('lessons')->findOrFail($id);
        return view('courses.show', compact('course'));
    }

    public function purchase(Request $request, $id) {
    $course = \App\Models\Course::findOrFail($id);
    $user = Auth::user();
    
    // ASEGURAR QUE EL USUARIO TENGA BILLETERA (Si es null, la creamos)
    if (!$user->wallet) {
        \App\Models\Wallet::create(['user_id' => $user->id, 'balance' => 0]);
        $user->load('wallet'); // Recargar la relación
    }

    // Usamos nuestra clase OOP de Servicio para calcular el precio final con descuento
    $purchaseProcessor = new \App\Services\PurchaseService($course->price, $user->type);
    $totalToPay = $purchaseProcessor->getFinalPrice();

    // Validar si tiene saldo suficiente
    if ($user->wallet->balance < $totalToPay) {
        return back()->with('error', 'Saldo UNAB insuficiente. Necesitas $' . number_format($totalToPay) . ' créditos.');
    }

    // USAR EL WALLET MANAGER (OOP Requerimiento)
    try {
        $walletManager = new \App\Classes\WalletManager($user->wallet->balance);
        $walletManager->setAmountToChange(-$totalToPay); 
        
        // Actualizar base de datos
        $user->wallet->balance = $walletManager->getNewBalance();
        $user->wallet->save();

        // Registrar inscripción
        \App\Models\Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'progress' => 0
        ]);

        // Registrar transacción
        \App\Models\Transaction::create([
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
}