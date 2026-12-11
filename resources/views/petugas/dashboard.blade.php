@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Dashboard Petugas')

@section('content')
<div class="card rounded-3 shadow-sm border-0 p-4">
    <h2 class="h5 fw-bold text-civic mb-2">Selamat Datang, {{ auth()->user()->name }}</h2>
    <p class="text-muted mb-0">Panel Petugas LaporKampus siap digunakan.</p>
</div>
@endsection
