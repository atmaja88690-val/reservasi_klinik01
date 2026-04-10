@extends('layouts.admin')

@section('title', 'Manajemen Dokter')
@section('subtitle', 'Kelola data dokter dan jadwal slot')

@section('content')
    <div class="card">
        @livewire('doctor-manager')
    </div>
@endsection
