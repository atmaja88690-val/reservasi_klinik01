@extends('layouts.admin')

@section('title', 'Chat Pasien')
@section('subtitle', 'Balas pesan dari pasien')

@section('content')
    <div class="card" style="padding: 0; overflow: hidden;">
        @livewire('chat-panel')
    </div>
@endsection
