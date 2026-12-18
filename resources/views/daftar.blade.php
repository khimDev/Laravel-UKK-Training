@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')

    <div class="card shadow-sm">
        <div class="card-header">
            Daftar Siswa
        </div>
        <ul class="list-group list-group-flush">
            @foreach ($siswa as $s)
                <li class="list-group-item">{{ $s }}</li>
            @endforeach
        </ul>
    </div>

@endsection
