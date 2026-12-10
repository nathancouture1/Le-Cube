@extends('templates.app')
@section('content')
<link href="{{ URL_CSS }}validation.css" rel="stylesheet">

  <div class="conteneur">

    <div class="titre">
      <div class="titre-barre"></div>
      <h1>Validation du billet</h1>
    </div>

    @if($billet)
      <div class="ligne">
        <div class="meta">
          <div class="delai">Dans {{ time_to($billet['date']) }}</div>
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

      @if($billet['validation'])
        <p>Réservation le {{ format_date($billet['creation'], 'D MMMM Y') }} par {{ $billet['email'] }}, validée le {{ format_date($billet['validation'], 'D MMMM Y') }}</p>
      @else
        <p>Réservation le {{ format_date($billet['creation'], 'D MMMM Y') }} par {{ $billet['email'] }}</p>
        <div class="bouton">
          <a href="?action=validation&idBillet={{ $billet['id'] }}"><input type="submit" value="Valider l'entrée"></a>
        </div>
      @endif

    @else
      <p>Ce billet n'existe pas ou a été annulé.</p>
    @endif

  </div>

@endsection
