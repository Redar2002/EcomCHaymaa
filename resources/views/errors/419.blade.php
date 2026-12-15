@extends('errors.layout')
@section('code', '419')
@section('title', "Session expirée")
@section('message', "Votre session a expiré par mesure de sécurité. Rechargez la page et réessayez.")
@section('actions')
    <a href="{{ url()->previous() }}" class="btn secondary">Revenir en arrière</a>
@endsection
