@extends('templates.app')
@section('content')
  <section class="container hero">
    <div class="hero-txt">
      <h2><strong>Saison Culturelle</strong> 2025-2026</h2>
      <p>Plus qu’un théâtre, le Cube est un centre culturel qui présente des spectacles vivants variés et ouverts
        à tous les publics. Nous nous impliquons sur l’ensemble du territoire pour démocratiser l’accès à la culture
        et au théâtre, en mettant en avant les relations humaines face au numérique.
      </p>
      <a class="button main-color title-db" href="{!!url_page('programmation')!!}#{{$spectacle['id']}}">Découvrir la programmation <i class='bx bx-right-arrow-alt'></i></a>
    </div>
  </section>

  <section class="container prochainement">
    <h1 class="title title-gr">Prochainement</h1>
    <div class="prochainement_wrapper">
    @foreach($spectacles as $spectacle)
    <div class="prochainementcontenu">
          
          <div class='imghover'>
            <a href="{!!url_page('programmation')!!}#{{$spectacle['id']}}">
              <h3>COPRODUCTION</h3>
             <img src="{{URL_PUBLIC . $spectacle['img_url']}}" alt="{{$spectacle['titrePrincipal']}}">
            </a>
             <div class="infos">
                <div class="autresinfos">
                  <p>{{ format_date(($spectacle['date']), 'MMMM')}}</p>
                  <h2>{{ format_date(($spectacle['date']), 'D')}}</h2>
                  <p>{{ format_date(($spectacle['date']), 'Y' )}}</p>
                </div>
                <div class="heure">
                  <p>{{ format_date(($spectacle['date']), 'HH:mm') }}</p>
                </div>               
                
             </div>
          </div>
        
         <h2>{{ $spectacle['titrePrincipal'] }}</h2>
    </div>
    @endforeach

    

    </div>
    <a class="button main-color title-dv" href="#">Consulter l'agenda</a>
  </section>

  <section class="container apropos">
    <h1 class="title title-gv">Comment venir</h1>
    <div class="apropos_wrapper">
    <div class="apropos_map">
        <img src="{{URL_IMG}}map.png" alt="">
    </div>
    <div class="apropos_contact">
      <h3>Théâtre Le Cube</h3>
      <span>28 place Faidherbe,</span>
        <span>62300 Lens</span>
          <span>Tél: 03 21 47 89 52</span>
            <a class="button main-color title-dr" href="cube_theatre@gmail.com">Nous contacter <i class='bx bx-envelope' ></i></a>
    </div>
    <div class="apropos_logo">
      <img src="{{URL_LOGO}}logo.svg" alt="">
    </div>
    </div>
  </section>
@endsection('content')