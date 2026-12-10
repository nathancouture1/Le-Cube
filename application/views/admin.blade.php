@extends('templates.app')
@section('content')
<link href="{{ URL_CSS }}admin.css" rel="stylesheet">

  <div class="conteneur">

    <div class="titre">
      <div class="titre-barre"></div>
      <h1>Prochaines représentations</h1>
    </div>
     @foreach($representations as $representation)
     <div class="ligne">
      <div class="meta">
        <div class="delai">Dans {{ time_to($representation['date'])}}</div>
        <div class="statistiques">{{ $representation['entrées'] }} entrées<br> {{ $representation['reservations']}} réservation(s)</div>
      </div>
      <div class="carte-date">
        <div class="Date">
        <div class="mois">{{ format_date(($representation['date']), 'MMMM') }}</div>
        <div class="jour">{{ format_date(($representation['date']), 'D') }}</div>
        <div class="annee">{{ format_date(($representation['date']), 'Y') }}</div>          
        </div>
        <div class="heure">{{ format_date(($representation['date']), 'HH:mm') }}</div>
      </div>
      <div class="carte-spectacle">
        <img src="{{ URL_PUBLIC . $representation['img_url'] }}" class="vignette">
        <div class="nom-spectacle">{{ $representation['titrePrincipal'] }}</div>
      </div>
    </div>
    @endforeach
  </div>
@endsection