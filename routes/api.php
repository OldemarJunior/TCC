<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rotas da API carregadas com prefixo "/api".
|
*/

// Registrar usuário
Route::post('/register', function(Request $request) {
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:6' // Reduzido para 6 para facilitar testes
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password)
    ]);

    $token = $user->createToken('api_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ], 201);
});

// Login usuário
Route::post('/login', function(Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['mensagem' => 'Credenciais inválidas'], 401);
    }

    $token = $user->createToken('api_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ]);
});

Route::post('interface-frotabrasil', function() {
    return view('interface-frotabrasil'); // Crie o arquivo interface-frotabrasil.blade.php em resources/views
});

// Rota protegida (usuário logado)
Route::middleware('auth:sanctum')->get('/user', function(Request $request) {
    return $request->user();
});


Route::get('/trocadeoleo-frotabrasil', function () {
    return response()->json([
        'html' => view('trocadeoleo-frotabrasil')->render()  // Retorna o HTML da view
    ]);
});


 // banco de dados cadastro de veiculos



 