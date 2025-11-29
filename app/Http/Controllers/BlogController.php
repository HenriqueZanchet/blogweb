<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class BlogController extends Controller
{
    // --- FUNÇÕES GET (Busca) [cite: 474] ---

    // [cite: 475] getUserByEmail(email)
    public function getUserByEmail($email)
    {
        return User::where('email', $email)->first();
    }

    // [cite: 478] getUserByID(userid)
    public function getUserByID($id)
    {
        return User::find($id);
    }

    // [cite: 480] getAllPosts(limit)
    public function getAllPosts($limit = 10)
    {
        // Retorna posts com dados do autor para exibir na tela depois
        return Post::with('author')->limit($limit)->latest()->get();
    }

    // [cite: 483] getPostByID(postid)
    public function getPostByID($id)
    {
        return Post::with(['author', 'likes'])->find($id);
    }

    // [cite: 486] getAllPostByUser(userid)
    public function getAllPostByUser($userId)
    {
        return Post::where('user_id', $userId)->get();
    }

    // [cite: 489] getPostBySearchContent(string)
    public function getPostBySearchContent($searchString)
    {
        // Busca por similaridade (%) como pedido
        return Post::where('corpo', 'like', "%{$searchString}%")->get();
    }

    // [cite: 494] getPostBySearchTitle(string)
    public function getPostBySearchTitle($searchString)
    {
        return Post::where('titulo', 'like', "%{$searchString}%")->get();
    }

    // [cite: 498] getPostLikedByUser(userid)
    public function getPostLikedByUser($userId)
    {
        $user = User::find($userId);
        return $user ? $user->likedPosts : [];
    }

    // [cite: 500] getPostLikes(postid)
    public function getPostLikes($postId)
    {
        $post = Post::find($postId);
        // Retorna a contagem
        return $post ? $post->likes()->count() : 0;
    }

    // --- FUNÇÕES CREATE/UPDATE/DELETE [cite: 503] ---

    // [cite: 504] createUser
    public function createUser(Request $request)
    {
        // Validação básica
        $data = $request->validate([
            'nome' => 'required',
            'sobrenome' => 'required',
            'email' => 'required|email|unique:users',
            'senha' => 'required|min:6'
        ]);

        // Criação usando Mass Assignment
        return User::create($data);
    }

    // [cite: 506] updateUser
    public function updateUser(Request $request, $id)
    {
        $user = User::find($id);
        if ($user) {
            $user->update($request->all());
            return $user;
        }
        return response()->json(['error' => 'User not found'], 404);
    }

    // [cite: 509] deleteUser
    public function deleteUser($id)
    {
        return User::destroy($id);
    }

    // [cite: 512] createPost
    public function createPost(Request $request)
    {
        // Assume que o usuário está logado ou passado na request
        // Para simplificar e bater com a função do PDF que pede "dados usuario"
        $data = $request->validate([
            'titulo' => 'required',
            'corpo' => 'required',
            'user_id' => 'required|exists:users,id'
        ]);
        
        return Post::create($data);
    }

    // [cite: 515] updatePost
    public function updatePost(Request $request, $id)
    {
        $post = Post::find($id);
        if($post) {
            $post->update($request->all());
            return $post;
        }
        return false;
    }

    // [cite: 518] deletePost
    public function deletePost($id)
    {
        return Post::destroy($id);
    }

    // [cite: 520] updateLikes (Toggle Logic)
    public function updateLikes($postId, $userId)
    {
        $post = Post::find($postId);
        if ($post) {
            // O método toggle faz exatamente o que o PDF pede [cite: 521-522]:
            // Se não houver like, adiciona. Se houver, remove.
            $result = $post->likes()->toggle($userId);
            
            // Retorna true se foi adicionado (attached), false se removido (detached)
            return count($result['attached']) > 0;
        }
        return false;
    }

    public function store(Request $request)
    {
        // 1. Validação (usando a lógica do createPost que o PDF pede)
        $data = $request->validate([
            'titulo' => 'required|max:255',
            'corpo' => 'required',
            'user_id' => 'required|exists:users,id' // Garante que o usuário existe
        ]);

        // 2. Chama a criação do Model
        Post::create([
            'titulo' => $data['titulo'],
            'corpo' => $data['corpo'],
            'user_id' => $data['user_id'],
            'data_criacao' => now()
        ]);

        // 3. Redireciona para a home com sucesso
        return redirect()->route('home');
    }
}