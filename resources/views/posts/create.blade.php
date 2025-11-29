@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h2 class="mb-4">Criar Nova Publicação</h2>

        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf <div class="mb-3">
                        <label for="titulo" class="form-label">Título da Postagem</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required placeholder="Ex: Aprendendo MVC com Laravel">
                    </div>

                    <div class="mb-3">
                        <label for="corpo" class="form-label">Conteúdo</label>
                        <textarea class="form-control" id="corpo" name="corpo" rows="5" required placeholder="Escreva aqui seu texto..."></textarea>
                    </div>

                    <input type="hidden" name="user_id" value="1">

                    <button type="submit" class="btn btn-success">Salvar Publicação</button>
                    <a href="/" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection