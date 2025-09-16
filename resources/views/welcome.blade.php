@extends('layout')

@section('title', 'Welcome')
@section('heading', 'Welcome to My Laravel Web!')

@section('content')
    <div class="flex flex-col items-center justify-center">
        <img src="{{ asset('images/welcome.gif') }}" alt="Welcome GIF" class="w-64 h-64 object-contain rounded-xl shadow-lg">
    </div>
@endsection
