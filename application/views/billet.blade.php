@extends('templates.app')

@section('content')
@push('css')
<link href="{{ URL_CSS }}billet.css" rel="stylesheet">
@endpush

<div class="containerbillet container">
    <h1 class="titre"> Votre Place </h1>
    <div class="billetetbouton">

        @if($billet)
            <a class="button main-color title-dv" onclick="javascript:window.print()">Imprimer ce billet</a>
        @endif

        <div class="billet">
            <div class="gauche">
                <img src="{{ URL_PUBLIC . $representation['img_url'] }}" alt="">
            </div>
           
            <div class="milieu">
                <img src="{{URL_IMG}}cercleB.svg" alt="" class="cercleB">
                <img src="{{URL_IMG}}cercleR.svg" alt="" class="cercleR">
                <img src="{{URL_IMG}}cercleV.svg" alt="" class="cercleV">
                <table>
                    <tr>
                        <td colspan="2" class="titreprincipal">{{ $representation['titrePrincipal'] }}</td>
                        <td>{{ format_date(($representation['date']), 'Y') }}</td>    
                    </tr> 
                    <tr>
                        <td> 1 Entrée </td>
                        <td colspan="2">{{$email }}</td>
                    </tr>   
                    <tr>
                        <td>{{ format_date(($representation['date']), 'dddd') }}</td>
                        <td>{{ format_date(($representation['date']), 'D') }} {{ format_date($representation['date'], 'MMMM') }}</td>
                        <td>{{ format_date(($representation['date']), 'HH:mm') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="footer"> Paiement sur Place </td>
                    </tr>
                </table>
            </div>

            <div class="droite">
                <div class="haut">
                    <img src="{{URL_LOGO}}logo.svg" alt="">
                </div>
                <div class="bas">
                    @if($billet)
                        <img src="{{ $qrcode }}" alt="http://localhost/sae_theater-sujet/?page=validation&idBillet=17">
                    @else
                        <p>Validez votre billet en réservant ci-dessous !</p>
                    @endif
                </div>
            </div>
        </div>

        @if($billet)
            <a class="button main-color title-dv" href="?action=annulation&idRepresentation={{ $representation['idRepresentation'] }}">
                Annuler la réservation
            </a>
        @else
            <a class="button main-color title-dv" href="?action=reservation&idRepresentation={{ $representation['idRepresentation'] }}">
                Réserver cette place
            </a>
        @endif

    </div>
</div>

@endsection