@extends('templates.app')
@section('content')
<link href="{{ URL_CSS }}home.css" rel="stylesheet">

  <div class="conteneur">

    <div class="titre">
      <div class="titre-barre"></div>
      <h1> Mes réservations</h1>
    </div>
    @foreach($billets as $idRep => $billet)
    <div class="ligne">
      <div class="meta">
        <div class="delai">Dans {{ time_to($billet['date']) }} </div>
      </div>
      <div class="carte-date">
        <div class="Date">
        <div class="mois">{{ format_date($billet['date'], 'MMMM') }}</div>
        <div class="jour">{{ format_date($billet['date'], 'D') }}</div>
        <div class="annee">{{ format_date($billet['date'], 'Y') }}</div>
        </div>

        <div class="heure">{{ format_date($billet['date'], 'HH:mm') }}</div>
      </div>
      <div class="carte-spectacle">
        <img src="{{ URL_PUBLIC . $billet['img_url'] }}" class="vignette">
        <div class="nom-spectacle">{{ $billet['titrePrincipal'] }}</div>
      </div>
    </div>

    @endforeach
  </div>
@endsection('content')

