@extends('layouts.base')

@section('main')
    @if (session('success'))
        <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
    @endif
    <livewire:admin-filtration />
@endsection
