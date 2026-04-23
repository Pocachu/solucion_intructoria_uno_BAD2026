<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    //
	protected $fillable = ['titulo', 'categoria_id'];
	public function categoria() { return $this->belongsTo(Categoria::class); }
	public function autores() { return $this->belongsToMany(Autor::class, 'libro_autor'); }
}
