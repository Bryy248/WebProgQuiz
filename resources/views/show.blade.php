@extends('layout.master')
@section('title', $article->article_title)
@section('konten')
    <h1>{{$article->article_title}}</h1>
    <div class="p-2">
        <div class="row g-0">
            <img src="{{asset('img/Materials/Img1.jpg')}}" alt="Gambar">
        </div>
        <p class="mb-3 mt-3">
            {{ \Carbon\Carbon::parse($article->created_at)->translatedFormat('d F Y') }} | by: {{ $article->writer_name }}
        </p>
        <p>
            {{$article->materials}}
        </p>
    </div>
@endsection