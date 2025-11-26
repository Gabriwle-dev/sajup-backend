<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UsuarioRequest;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    public function index() {
        return response()->json(Usuario::paginate(12));
    }

    public function store(UsuarioRequest $req) {
        $data = $req->validated();
        if (isset($data['senha'])) { /* mutator setSenhaAttribute cuidará da hash */ }
        $user = Usuario::create($data);
        return response()->json($user, 201);
    }

    public function show(Usuario $usuario) {
        return response()->json($usuario);
    }

    public function update(UsuarioRequest $req, Usuario $usuario) {
        $data = $req->validated();
        if (empty($data['senha'])) unset($data['senha']);
        $usuario->update($data);
        return response()->json($usuario);
    }

    public function destroy(Usuario $usuario) {
        $usuario->delete();
        return response()->json(null, 204);
    }

    // login via Sanctum (email + senha) -> create token
    public function login(Request $req) {
        $req->validate(['email'=>'required|email','senha'=>'required']);
        $user = Usuario::where('email', $req->email)->first();

        if (! $user || ! \Hash::check($req->senha, $user->senha)) {
            throw ValidationException::withMessages(['email' => ['Credenciais inválidas.']]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $req) {
        $req->user()->currentAccessToken()->delete();
        return response()->json(null, 204);
    }
}
