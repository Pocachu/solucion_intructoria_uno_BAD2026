<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index() { return Categoria::all(); }

    public function store(Request $request) { return Categoria::create($request->all()); }

    public function show(string $id) { return Categoria::findOrFail($id); }

	public function store(Request $request) {
    		$request->validate([
        	'nombre' => 'required|string|max:255|unique:categorias,nombre'
    		]);
	    	return Categoria::create($request->all());
	}

    public function update(Request $request, string $id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());
        return $categoria;
    }

    public function destroy(string $id) { return Categoria::destroy($id); }
}
