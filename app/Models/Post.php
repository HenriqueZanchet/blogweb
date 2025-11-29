<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    // Baseado nos campos do PDF [cite: 414-418]
    protected $fillable = [
        'titulo',
        'corpo',
        'data_criacao',
        'user_id'
    ];

    // Relacionamento inverso: Post pertence a um Autor (User)
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relacionamento N:N -> Post recebe likes de muitos usuários
    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes', 'post_id', 'user_id');
    }
}