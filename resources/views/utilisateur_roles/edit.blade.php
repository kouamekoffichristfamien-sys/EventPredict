@extends('layouts.app')
@section('title', 'Modifier Attribution de rôle — EventPredict')
@section('content')
<div class="card"><h1>Modifier : Attribution de rôle</h1><form method="POST" action="{{ route('utilisateur-roles.update', $item->id_utilisateur) }}">@csrf @method("PUT")
@include('utilisateur_roles._form')
</form></div>
@endsection
