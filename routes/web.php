<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

// Rota para EXIBIR o formulário
Route::get('/post/create', function () {
    return view('posts.create');
})->name('posts.create');

// Rota para SALVAR o formulário (aponta para o novo método store)
Route::post('/post', [BlogController::class, 'store'])->name('posts.store');

// Rota da Página Inicial - Lista os Posts
Route::get('/', function () {
    // 1. Instancia o Controller
    $controller = new BlogController();
    
    // 2. Pega os dados (o JSON que você viu)
    $posts = $controller->getAllPosts();
    
    // 3. Retorna a VIEW 'welcome', injetando os posts dentro dela
    return view('welcome', ['posts' => $posts]);
})->name('home');

// Rota para Ver um Post Específico
Route::get('/post/{id}', function ($id) {
    // Usamos o controller para buscar o post e retornamos a view 'show'
    $controller = new BlogController();
    $post = $controller->getPostByID($id);
    return view('posts.show', ['post' => $post]);
})->name('posts.show');

// Rota para "Dar Like" (Toggle)
Route::post('/post/{id}/like', function ($id) {
    // Simulação: Como não temos sistema de login completo ainda, 
    // vamos fixar o User ID 1 para testar a lógica do PDF.
    $userId = 1; 
    
    $controller = new BlogController();
    $controller->updateLikes($id, $userId);
    
    return back(); // Volta para a página anterior
})->name('posts.like');

// Rota de Teste para criar Usuário e Post (Seed rápido)
Route::get('/setup-test', function () {
    // Cria um usuário se não existir
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'teste@teste.com'],
        [
            'nome' => 'Aluno',
            'sobrenome' => 'Web',
            'senha' => '123456',
            'data_registro' => now()
        ]
    );

    // Cria um post de teste
    \App\Models\Post::create([
        'titulo' => 'Meu Primeiro Post MVC',
        'corpo' => 'Este é um post criado automaticamente para testar o sistema.',
        'user_id' => $user->id,
        'data_criacao' => now()
    ]);

    return "Dados de teste criados! Volte para a <a href='/'>Página Inicial</a>";
});