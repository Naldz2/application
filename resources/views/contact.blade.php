@extends('layout')

@section('title', 'Contact')
@section('heading', 'Contact')

@section('content')
<div class="flex flex-col md:flex-row items-center justify-center gap-8">
    <!-- Left: Contact Details -->
    <div class="md:w-1/2 text-left">
        <h2 class="text-2xl font-bold mb-4">My Contact Info</h2>
        <p class="text-lg mb-2">Email: ronandalis@my.cspc.edu.ph</p>
        <p class="text-lg mb-2">Phone: +639669809970</p>
        <p class="text-lg mb-2">Address: San Isidro Bula Camarines Sur</p>
    </div>

    <!-- Right: Picture -->
    <div class="md:w-1/2 flex justify-center">
        <img src="{{ asset('images/contact.gif') }}" alt="Contact Picture" class="w-64 h-64 object-cover rounded-xl shadow-lg">
    </div>
</div>
@endsection
