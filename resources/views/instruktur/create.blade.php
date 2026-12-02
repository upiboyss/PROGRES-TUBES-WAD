@extends('layouts.app')

@section('title', 'Tambah Instruktur')
@section('heading', 'Tambah Instruktur')
@section('narrow', true)

@section('content')
    <form method="post" action="{{ route('instruktur.store') }}">
        @csrf
        @include('instruktur._form')
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-batal" href="{{ route('instruktur.index') }}">Batal</a>
    </form>
@endsection
