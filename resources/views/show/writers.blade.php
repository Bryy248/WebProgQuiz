@extends('layout.master')
@section('title', $writer->writer_name)
@section('konten')
    <div class="row bg-secondary d-flex align-items-center">
        <div class="col-2">
            <img src="{{ asset('img/Profile/Profile1.webp') }}" alt="Profile" 
                                    class="rounded-circle border border-3 border-primary" 
                                    width="150" height="150">
        </div>
        <div class="col-6">
            <h1>{{ $writer->writer_name }}</h1>
            <h3>{{ $writer->job_position}}</h3>
        </div>
    </div>
    <div class="row bg-secondary m-3">
        @foreach ($writer->articles as $a)
            <div class="col-3">
                <div class="card" style="width: 18rem;">
                    <img src="{{ asset($a->images) }}" alt="Gambar" class="card-img-top">
                </div>
            </div>
            <div class="col-9 position-relative p-3 pb-5">
                <h5>{{ $a->article_title }}</h5>
                <p class="text-muted mb-1" style="font-size: 14px;">
                    {{ \Carbon\Carbon::parse($a->created_at)->translatedFormat('d F Y') }} | by: {{ $writer->writer_name }}
                </p>
                <p class="mb-3">
                    {{ \Illuminate\Support\Str::words(strip_tags($a->materials), 15, '...') }}
                </p>
                <div class="position-absolute bottom-0 end-0 m-3">
                    <a href="{{ route('show', $a->id) }}" class="btn btn-dark rounded-pill px-4">
                        Read more...
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
