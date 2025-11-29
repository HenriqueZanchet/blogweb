<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Campos permitidos para preenchimento em massa (Mass Assignment)
    // Baseado nos campos do PDF [cite: 399-406]
    protected $fillable = [
        'nome',
        'sobrenome',
        'email',
        'senha', // Lembre-se: no Laravel padrão é 'password', mas vamos usar 'senha' conforme seu diagrama
        'biografia',
        'avatar_url',
        'data_registro',
    ];

    // Ocultar a senha nas respostas JSON para segurança
    protected $hidden = [
        'senha',
        'remember_token',
    ];

    // Relacionamento 1:N -> Um usuário tem muitos posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Relacionamento N:N -> Usuário curte muitos posts (Tabela likes)
    public function likedPosts()
    {
        return $this->belongsToMany(Post::class, 'likes', 'user_id', 'post_id');
    }
    
    // Mutator para garantir que a senha seja sempre criptografada ao salvar
    public function setSenhaAttribute($value)
    {
        $this->attributes['senha'] = bcrypt($value);
    }
    
    // Laravel usa 'password' para autenticação, vamos dizer a ele para usar 'senha'
    public function getAuthPassword()
    {
        return $this->senha;
    }
}