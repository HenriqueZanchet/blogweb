@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <a href="/" class="btn btn-outline-secondary mb-3">&larr; Voltar</a>

        <div class="card shadow">
            <div class="card-body">
                <h1 class="card-title">{{ $post->titulo }}</h1>
                <div class="text-muted mb-4">
                    Publicado por <strong>{{ $post->author->nome }} {{ $post->author->sobrenome }}</strong>
                    em {{ \Carbon\Carbon::parse($post->data_criacao)->format('d/m/Y') }}
                </div>

                <div class="card-text fs-5 mb-5">
                    {{ $post->corpo }}
                </div>

                <hr>

                <div class="d-flex align-items-center justify-content-between">
                    <form action="{{ route('posts.like', $post->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            ❤ Curtir ({{ $post->likes()->count() }})
                        </button>
                    </form>
                    
                    <small class="text-muted">ID do Post: {{ $post->id }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection