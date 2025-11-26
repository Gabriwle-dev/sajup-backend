<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\GrupoRequest;
use App\Models\Grupo;
use App\Models\Usuario;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index() {
        return response()->json(Grupo::with('alunos')->paginate(12));
    }

    public function store(GrupoRequest $req) {
        $grupo = Grupo::create($req->validated());
        return response()->json($grupo, 201);
    }

    public function show(Grupo $grupo) {
        return response()->json($grupo->load('alunos'));
    }

    public function update(GrupoRequest $req, Grupo $grupo) {
        $grupo->update($req->validated());
        return response()->json($grupo);
    }

    public function destroy(Grupo $grupo) {
        $grupo->delete();
        return response()->json(null, 204);
    }

    // adicionar aluno ao grupo
    public function addAluno(Request $req, Grupo $grupo) {
        $req->validate(['aluno_id' => 'required|exists:usuarios,id']);
        $grupo->alunos()->syncWithoutDetaching([$req->aluno_id]);
        return response()->json($grupo->load('alunos'));
    }

    // remover aluno
    public function removeAluno(Request $req, Grupo $grupo) {
        $req->validate(['aluno_id' => 'required|exists:usuarios,id']);
        $grupo->alunos()->detach($req->aluno_id);
        return response()->json($grupo->load('alunos'));
    }
}
