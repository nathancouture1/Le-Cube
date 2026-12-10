@extends('templates.app')

@section('content')
<link href="{{ URL_CSS }}programmation.css" rel="stylesheet">

<div class="programmation container">
    <h1 class="titre"> Prochains spectacles </h1>
     @php
        $spectacles = listeSpectacles();
    @endphp

    @foreach($spectacles as $spectacle)
        <div class="carte">
            <div class="gauche">
                <div id="{{ $spectacle['id'] }}">
                    <img src="{{ URL_PUBLIC . $spectacle['img_url'] }}" alt="">
                </div>
                <h1>{{ $spectacle['titrePrincipal'] }}</h1>
            </div>

            <div class="milieu">
                <h2>{{ $spectacle['titreSecondaire'] }}</h2>
                <p>{{ $spectacle['description'] }}</p>
                <p class="duree">Durée : {{ format_duration($spectacle['duree']) }}</p>
            </div>

            <div class="droite">
                <h1>Réserver</h1>
                @foreach($spectacle['dates'] as $date)
                    <div class="infos {{ array_key_exists($date['idRepresentation'], $billets) ? 'reserved' : '' }}">
                        <a href="index.php?page=billet&idRepresentation={{ $date['idRepresentation'] }}">
                        <div class="autresinfos">
                            <p>{{ format_date($date['date'], 'MMMM') }}</p>
                            <h2>{{ format_date($date['date'], 'D') }}</h2>
                            <p>{{ format_date($date['date'], 'Y') }}</p>
                        </div>

                        <div class="heure">
                            <p>{{ format_date($date['date'], 'HH:mm') }}</p>
                        </div>
                        </a>
                    </div>

                @endforeach
            </div>
            
        </div>
    @endforeach

</div>
@endsection