@extends('layout.master')
@section('title', 'Writer')
@section('konten')
    <div class="bg-secondary">
        <h1 class="mb-3">Our Writers: </h1>
        <div class="d-flex justify-content-center align-items-center gap-4 mt-5">
            @foreach ($writers as $index=>$w)
                <div class="text-center">
                    <a href="{{ route('show.writers', $w->id) }}" class="text-decoration-none text-dark">
                    <img src="{{ asset('img/Profile/Profile1.webp') }}" alt="Profile" 
                        class="rounded-circle border border-3 border-primary" 
                        width="150" height="150">
                    <h4 class="mt-3">{{ $w->writer_name }}</h4>
                    <p class="text-muted">{{ $w->job_position }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

@endsection