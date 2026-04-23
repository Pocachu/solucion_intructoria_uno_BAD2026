<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Autor;

class AutorController extends Controller
{
    public function index() { return Autor::all(); }

    public function store(Request $request) { return Autor::create($request->all()); }

    public function show(string $id) { return Autor::findOrFail($id); }

public function store(Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:255'
    ]);
    return Autor::create($request->all());
}

    public function update(Request $request, string $id)
    {
        $autor = Autor::findOrFail($id);
        $autor->update($request->all());
        return $autor;
    }

    public function destroy(string $id) { return Autor::destroy($id); }
}
