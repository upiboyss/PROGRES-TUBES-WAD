@extends('layouts.app')

@section('title', 'Edit Instruktur')
@section('heading', 'Edit Instruktur')
@section('narrow', true)

@section('content')
    <form method="post" action="{{ route('instruktur.update', $instruktur) }}">
        @csrf
        @method('PUT')
        @include('instruktur._form')
        <button class="btn" type="submit">Perbarui</button>
        <a class="btn btn-batal" href="{{ route('instruktur.index') }}">Batal</a>
    </form>
@endsection
