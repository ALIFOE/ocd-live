@extends('layouts.site')

@section('title', 'Conditions générales')
@section('description', 'Conditions générales d’utilisation du site de l’Église Baptiste SHALOM — Association AGAPE.')

@section('content')
    @include('partials.page-header', ['title' => 'Conditions générales', 'crumb' => 'CGU'])

    <section class="space">
        <div class="container">
            <div class="ocd-prose">
                <div class="alert alert-warning"><i class="fas fa-gavel me-2"></i>Version provisoire à faire valider par le conseil de l’église avant la mise en ligne.</div>

                <h2>1. Objet</h2>
                <p>Le présent site présente {{ $eglise['nom'] }}, communauté membre de la {{ $eglise['convention'] }} et portée par l’{{ $eglise['association'] }} :
                    horaires des cultes, prédications, agenda, demandes de contact ou de prière, dons et inscriptions à des événements.</p>

                <h2>2. Inscription aux événements et paiement</h2>
                <ul>
                    <li>Certains événements (séminaires, retraites, convention) sont accessibles sur inscription, sur place ou en ligne selon la formule choisie.</li>
                    <li>La place choisie est bloquée {{ $ocd['hold_minutes'] }} minutes pendant le paiement ; passé ce délai elle est libérée.</li>
                    <li>Le paiement s’effectue par Mobile Money (T-Money, Flooz) ou par tout moyen indiqué sur la page Événements. Une inscription n’est confirmée qu’après vérification par l’équipe.</li>
                    <li>En cas d’empêchement, contactez l’équipe : selon les cas, l’inscription peut être reportée sur un autre événement ou remboursée.</li>
                </ul>

                <h2>3. Dons</h2>
                <p>Les dons sont volontaires et réalisés au profit de l’{{ $eglise['association'] }} pour les besoins de l’église et ses actions sociales.
                    Les informations relatives aux moyens de don sont données sur la page Dons ; un reçu peut être demandé au secrétariat.</p>

                <h2>4. Contenus et droit à l’image</h2>
                <p>Les textes, photos, logos, vidéos et prédications publiés sur ce site sont la propriété de l’église ou de leurs auteurs.
                    Toute reproduction à des fins commerciales est interdite sans autorisation. Les cultes et événements peuvent être filmés ou photographiés
                    pour les besoins de la communication de l’église ; signalez-vous à l’équipe d’accueil si vous ne souhaitez pas apparaître.</p>

                <h2>5. Responsabilité</h2>
                <p>L’église s’efforce de tenir les horaires, dates et informations à jour, sans pouvoir garantir l’absence d’erreurs ou d’interruptions du site.
                    Les liens vers des sites externes (YouTube, réseaux sociaux) ne sauraient engager sa responsabilité.</p>

                <h2>6. Droit applicable</h2>
                <p>Les présentes conditions sont soumises au droit togolais. Tout différend sera, en premier lieu, recherché par la concertation avec l’équipe de l’église.</p>
            </div>
        </div>
    </section>
@endsection
