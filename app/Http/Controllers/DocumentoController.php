<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentoRequest;
use App\Models\Documento;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    public function index() {
        return response()->json(Documento::with('caso')->paginate(15));
    }

    public function store(DocumentoRequest $req) {
        $file = $req->file('arquivo');
        $ext = $file->getClientOriginalExtension();
        $original = $file->getClientOriginalName();

        $path = $file->storeAs('documents', Str::random(40).'.'.$ext, 'public');

        $doc = Documento::create([
            'caso_id' => $req->caso_id,
            'nome_original' => $original,
            'caminho' => $path,
            'tipo' => $ext
        ]);

        return response()->json($doc->load('caso'), 201);
    }

    public function show(Documento $documento) {
        // retorna metadados + url
        return response()->json([
            'documento' => $documento,
            'url' => asset('storage/'.$documento->caminho)
        ]);
    }

    public function destroy(Documento $documento) {
        // apagar arquivo
        if ($documento->caminho && Storage::disk('public')->exists($documento->caminho)) {
            Storage::disk('public')->delete($documento->caminho);
        }
        $documento->delete();
        return response()->json(null, 204);
    }
}
