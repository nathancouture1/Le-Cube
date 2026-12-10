@extends('templates.app')
@section('content')
 <link href="{{URL_CSS}}connexion.css" rel="stylesheet">

<body>
    <div class="connexion container">
        <div class="titre-wrapper">
            <div class="rectangle-rose"></div>
            <h1>Connectez-vous</h1>
        </div>
        <form class="login" action="{!! url_action('connexion') !!}" method="POST">
            <div class="Email"> 
                <p>Email :</p>
                <input type="text" name="email" placeholder="">
            </div>
            <div class= "MDP">
                <p>Mot de passe :</p>
                <input type="password" name="mdp" placeholder="">
            </div>
            <div class="bouton" >
                <input type="submit" value="Créer un compte/Me connecter"></div>
        </form>
    </div>
</body>
@endsection('content')