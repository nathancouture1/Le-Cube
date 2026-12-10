<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Cube</title>

    <link href="{{URL_CSS}}normalize.css" rel="stylesheet">
    <link href="{{URL_CSS}}style.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rouge+Script&display=swap" rel="stylesheet">

    @stack('css')

    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>


  <header>
  <div class="container menu">
    <a class="logo" href="{{BASE_URL}}">
      <img src="{{URL_LOGO}}logo.svg" alt="">
    </a>
    <nav>
        <a href="" class="menu-item">L'agenda</a>
        <a href="{!! url_page('programmation') !!}" class="menu-item">La programmation</a>

        @if (isset($_SESSION['admin']) && estAdmin())
        <a href="{!!url_page('admin')!!}" class="button color"> Administration </a>
        @elseif (estConnecte())
        <a href="{!!url_page('home')!!}" class="button color"> Mes Réservations </a>
        @endif


        @if(estConnecte())
          <a class="button color" href="{!! url_action('deconnexion') !!}">
            <i class='bx bx-user-x'></i> Se déconnecter
          </a>
        @else
            <a class="button color" href="{!! url_page('connexion') !!}">
              <i class='bx bx-user'></i> Se connecter
            </a>
        @endif
    </nav>
  </div>
  </header>

  <section class="content">
    @yield('content')
  </section>

  @isset($_SESSION['info'])
      <label id="info">{{$_SESSION['info']}}<input type="checkbox"></label>@php unset($_SESSION['info']); @endphp
  @endisset

  <footer>
     &copy; Copyright 2024-2026, S. Tabary &amp V. Dubois, MMI Création
  </footer>

</body>
</html>
