@extends('layout')

@section('title', 'About')
@section('heading', 'About')

@section('content')
<div class="flex flex-col md:flex-row items-center justify-center gap-8">
    <!-- Left: Details -->
    <div class="md:w-1/2 text-left">
        <h2 class="text-2xl font-bold mb-4">Hi, I'm Nald!</h2>
        <p class="text-lg">
            "The expert in anything was once a beginner." – Helen Hayes 
        </p>
    </div>

    <!-- Right: Picture -->
    <div class="md:w-1/2 flex justify-center">
        <img src="{{ asset('images/me.jpg') }}" alt="My Picture" class="w-64 h-64 object-cover rounded-xl shadow-lg">
    </div>
</div>
@endsection
