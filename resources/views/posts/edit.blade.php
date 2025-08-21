@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editar Post</h1>
    <form method="POST" action="{{ route('posts.update', $post->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card p-3">
            <label for="title">Titulo</label>
            <input class="form-control" type="text" name="title" value="{{ $post->title }}">
            <label for="description">Descrição</label>
            <textarea class="form-control" name="description" cols="30" rows="10">{{ $post->description }}</textarea>
            <label for="image">Imagem</label>
            <input class="form-control" type="file" name="image">
            @if($post->image)
                <img src="{{ asset('images/'.$post->image) }}" alt="" style="max-width: 150px; margin-top:10px;">
            @endif
        </div>
        <button class="btn btn-secondary m-3">Salvar</button>
    </form>
</div>
@endsection