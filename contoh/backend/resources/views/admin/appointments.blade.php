@extends('layouts.admin')

@section('title', 'Manajemen Appointment')
@section('subtitle', 'Kelola semua appointment pasien')

@section('content')
    <div class="card">
        @livewire('appointment-list')
    </div>
@endsection
