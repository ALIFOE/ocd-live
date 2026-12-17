@extends('layouts.site')

@section('title', 'Confidentialité')
@section('description', 'Politique de confidentialité du site de l’Église Baptiste SHALOM — Association AGAPE : données collectées, finalités et vos droits.')

@section('content')
    @include('partials.page-header', ['title' => 'Données personnelles', 'crumb' => 'Confidentialité'])

    <section class="space">
        <div class="container">
            <div class="ocd-prose">
                <div class="alert alert-warning"><i class="fas fa-gavel me-2"></i>Version provisoire, à valider au regard de la loi togolaise n° 2019-014 et des formalités auprès de l’IPDCP.</div>

                <h2>Responsable du traitement</h2>
                <p>{{ $eglise['association'] }} — {{ $eglise['nom'] }}, {{ $eglise['contact']['adresse_complete'] }} — {{ $eglise['contact']['email'] }}.</p>

                <h2>Données collectées</h2>
                <ul>
                    <li>Formulaire de contact : nom, téléphone / WhatsApp, e-mail, sujet et message.</li>
                    <li>Inscriptions aux événements : nom, coordonnées, pays, église locale ou groupe, ministère, précisions utiles et formule choisie.</li>
                    <li>Dons : montant, moyen, numéro payeur et référence de transaction (aucune donnée de carte n’est stockée par l’église).</li>
                    <li>Usage du site : pages vues et clics (appeler, WhatsApp) de façon agrégée.</li>
                </ul>

                <h2>Finalités</h2>
                <p>Gérer les inscriptions et paiements, répondre aux messages et demandes de prière, assurer le suivi des dons,
                    communiquer sur la vie de l’église et améliorer le site.</p>

                <h2>Durée de conservation</h2>
                <p>Les données d’inscription et de don sont conservées pendant la durée nécessaire au suivi et aux obligations légales ;
                    les données d’usage sont agrégées au-delà de 13 mois.</p>

                <h2>Vos droits</h2>
                <p>Vous pouvez demander l’accès, la rectification ou la suppression de vos données en écrivant à {{ $eglise['contact']['email'] }}.</p>

                <h2>Sécurité</h2>
                <p>HTTPS partout, accès administrateur protégé, sauvegardes régulières et liens de suivi personnels non devinables.</p>
            </div>
        </div>
    </section>
@endsection
