@extends('layouts.site')

@section('title', 'Conditions générales')

@section('content')
    @include('partials.page-header', ['title' => 'Conditions générales', 'crumb' => 'CGU'])

    <section class="space">
        <div class="container">
            <div class="ocd-prose">
                <div class="alert alert-warning"><i class="fas fa-gavel me-2"></i>Version provisoire à faire valider par un juriste avant le lancement.</div>

                <h2>1. Objet</h2>
                <p>{{ $ocd['brand'] }}, service de {{ $ocd['operator'] }}, permet à des commerçants (« vendeurs ») de réserver un créneau de diffusion en direct
                    d’une durée de 1 h 30, au studio de Lomé (présentiel) ou à distance, sur les comptes {{ $ocd['channel'] }}.</p>

                <h2>2. Réservation et paiement</h2>
                <ul>
                    <li>Le créneau choisi est bloqué {{ $ocd['hold_minutes'] }} minutes pendant le paiement ; passé ce délai il est libéré.</li>
                    <li>Le paiement s’effectue par Mobile Money (T-Money, Flooz) ou par tout moyen proposé sur le site. Une réservation n’est payée qu’après vérification par l’équipe ou confirmation de l’opérateur ; une capture d’écran ne vaut pas preuve de paiement.</li>
                    <li>Les séances d’un pack sont créditées sur l’espace du vendeur et utilisables jusqu’à leur date d’expiration.</li>
                </ul>

                <h2>3. Validation éditoriale et produits interdits</h2>
                <p>Chaque réservation est validée par l’équipe avant le direct. Sont notamment refusés : produits illicites, contrefaits, dangereux,
                    médicaments, armes, contenus trompeurs ou contraires aux règles des plateformes de diffusion. En cas de refus, la séance est recréditée.</p>

                <h2>4. Annulation et report</h2>
                <ul>
                    <li>Avant paiement, le vendeur peut libérer son créneau à tout moment.</li>
                    <li>Après paiement, toute demande d’annulation ou de report se fait auprès de l’équipe ; la règle applicable (report, crédit ou remboursement) est fixée par {{ $ocd['operator'] }}.</li>
                    <li>En cas d’impossibilité technique imputable au studio, la séance est reportée ou recréditée.</li>
                </ul>

                <h2>5. Déroulement du live</h2>
                <p>La régie dirige le direct et peut l’interrompre en cas de contenu inadéquat. Pour un live à distance, le vendeur s’engage à réaliser le test de connexion ;
                    en cas de coupure, la régie peut basculer sur l’animatrice ou une vidéo de secours.</p>

                <h2>6. Droit à l’image</h2>
                <p>En réservant, le vendeur autorise l’enregistrement et la diffusion de son image et de sa voix pendant le live, ainsi que la réutilisation des replays et extraits
                    pour la promotion de son activité et du service.</p>

                <h2>7. Responsabilité</h2>
                <p>Le vendeur est seul responsable des produits présentés, de leurs prix, de leur conformité et des ventes conclues avec les spectateurs.</p>
            </div>
        </div>
    </section>
@endsection
