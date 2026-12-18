@extends('layouts.crud')

@section('title', 'Dashboard')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Dashboard</h5>
        </div>
        <div class="card-body">
            <p class="mb-0">Selamat Datang, <strong>{{ Auth::user()->name }}</strong>! Kamu berhasil login.</p>
        </div>
    </div>
@endsection
