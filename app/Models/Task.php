<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';

    protected $fillable = [
        'titulo',
        'descripcion',
        'completed',
        'user_id',
    ];

        protected function casts(): array
    {
        return [
            'titulo' => 'string',
            'descripcion' => 'string',
            'completed' => 'boolean',
        ];
    }

    /* Relacion entre tareas y usuarios */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
