@extends('layouts.app')
@section('title', 'Modifier Ligne de commande — EventPredict')
@section('content')
<div class="card"><h1>Modifier : Ligne de commande</h1><form method="POST" action="{{ route('lignes-commandes.update', $item->id_ligne) }}">@csrf @method("PUT")
@include('lignes_commandes._form')
</form></div>
@endsection
