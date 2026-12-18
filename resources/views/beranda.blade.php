@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="p-4 bg-light rounded">
        <h1>Halo, {{ $nama }}!</h1>
        <p>Fase 1 berhasil jalan. Alur Route -> Controller -> View aman.</p>
    </div>
@endsection
