<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CasoRequest;
use App\Models\Caso;
use Illuminate\Http\Request;

class CasoController extends Controller
{
    public function index(Request $request) {
        // filtros simples
        $query = Caso::with(['cliente','aluno','advogado'])->orderBy('created_at','desc');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('cliente_id')) $query->where('cliente_id', $request->cliente_id);

        return response()->json($query->paginate(12));
    }

    public function store(CasoRequest $req) {
        $caso = Caso::create($req->validated());
        return response()->json($caso->load(['cliente','aluno','advogado']), 201);
    }

    public function show(Caso $caso) {
        return response()->json($caso->load(['cliente','aluno','advogado','documentos']));
    }

    public function update(CasoRequest $req, Caso $caso) {
        $caso->update($req->validated());
        return response()->json($caso->fresh());
    }

    public function destroy(Caso $caso) {
        $caso->delete();
        return response()->json(null, 204);
    }
}
