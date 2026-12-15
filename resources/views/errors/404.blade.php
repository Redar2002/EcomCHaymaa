@extends('errors.layout')
@section('code', '404')
@section('title', "Page introuvable")
@section('message', "Oups ! Cette page s'est glissée sous la couette. Elle a peut-être été déplacée ou n'existe plus.")
@section('actions')
    <a href="{{ url('/boutique') }}" class="btn secondary">Voir la boutique</a>
@endsection
