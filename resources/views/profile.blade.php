@extends('layouts.app')

@section('title', 'Profil')

@section('content')

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            Profil Siswa
        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $nama }}</h5>
            <p class="card-text mb-1">{{ $jurusan }}</p>
            <p class="card-text mb-1">{{ $role }}</p>
        </div>
    </div>
</div>

@endsection
