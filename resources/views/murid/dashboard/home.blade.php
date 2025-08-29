@extends('layouts.app-dashboard-layout')

@section('title', 'Dashboard murid')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen flex items-center justify-center">
    <h1 class="text-4xl font-bold text-gray-800">Selamat Datang, {{ auth()->user()->name }}</h1>
</div>
@endsection
