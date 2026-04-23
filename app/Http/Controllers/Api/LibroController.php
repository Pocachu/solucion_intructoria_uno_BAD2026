<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Libro; // <--- ¡Esta línea es la más importante!

class LibroController extends Controller
{
    // Listar todos los libros
    public function index()
    {
        return Libro::all();
    }

    // Guardar un nuevo libro
    public function store(Request $request)
    {
        // Puedes agregar validaciones aquí si lo deseas
        return Libro::create($request->all());
    }

    // Mostrar un libro específico
    public function show(string $id)
    {
        return Libro::findOrFail($id);
    }

    // Actualizar un libro
    public function update(Request $request, string $id)
    {
        $libro = Libro::findOrFail($id);
        $libro->update($request->all());
        return $libro;
    }

public function store(Request $request) {
    $request->validate([
        'titulo' => 'required|string|max:255',
        'categoria_id' => 'required|exists:categorias,id' // Verifica que la categoría exista
    ]);
    return Libro::create($request->all());
}

    // Eliminar un libro
    public function destroy(string $id)
    {
        return Libro::destroy($id);
    }
}
