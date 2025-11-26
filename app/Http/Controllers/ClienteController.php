<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index() {
        return response()->json(Cliente::paginate(15));
    }

    public function store(ClienteRequest $req) {
        $cliente = Cliente::create($req->validated());
        return response()->json($cliente, 201);
    }

    public function show(Cliente $cliente) {
        return response()->json($cliente);
    }

    public function update(ClienteRequest $req, Cliente $cliente) {
        $cliente->update($req->validated());
        return response()->json($cliente);
    }

    public function destroy(Cliente $cliente) {
        $cliente->delete();
        return response()->json(null, 204);
    }
}
