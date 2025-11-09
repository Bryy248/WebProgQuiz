@extends('layout.master')
@section('title', $articles->first()->categories->category_name)
@section('konten')
<div class="row bg-secondary m-3">
        <h1>{{ $articles->first()->categories->category_name}}</h1>
        @foreach ($articles as $index=>$a)
            <div class="col-3">
                <div class="card" style="width: 18rem;">
                    {{-- <img src="{{ asset('img/Materials/Img1.jpg') }}" alt="Gambar" class="card-img-top"> --}}
                    <img src="{{ asset($a->images) }}" alt="Gambar" class="card-img-top">
                </div>
            </div>
            <div class="col-9 position-relative p-3 pb-5">
                <h5>{{ $a->article_title }}</h5>
                <p class="text-muted mb-1" style="font-size: 14px;">
                    {{ \Carbon\Carbon::parse($a->created_at)->translatedFormat('d F Y') }} | by: {{ $a->writer_name }}
                </p>
                <p class="mb-3">
                    {{ \Illuminate\Support\Str::words(strip_tags($a->materials), 15, '...') }}
                </p>
                <div class="position-absolute bottom-0 end-0 m-3">
                    <a href="{{ route('show', $id=$a->id) }}" 
                    class="btn btn-dark rounded-pill px-4">
                    Read more...
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection