@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('posts.create') }}" class="btn btn-success">+ Nova Postagem</a>
        </div>
        <h1 class="mb-4">Últimas Postagens</h1>
        
        @if($posts->isEmpty())
            <div class="alert alert-warning">
                Nenhum post encontrado. 
                <a href="/setup-test">Clique aqui para gerar dados de teste</a>.
            </div>
        @else
            @foreach($posts as $post)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title h4">{{ $post->titulo }}</h2>
                        <h6 class="card-subtitle mb-2 text-muted">
                            Por: {{ $post->author->nome }} em {{ \Carbon\Carbon::parse($post->data_criacao)->format('d/m/Y') }}
                        </h6>
                        <p class="card-text">{{ Str::limit($post->corpo, 100) }}</p>
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm">Ler mais</a>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection