@extends('layout.master')
@section('title', 'About Us')
@section('konten')
    <div class="bg-secondary text-center p-3">
        <h1>About EduFun</h1>
        <p>{{$about->about_us}}</p>
    </div>
@endsection