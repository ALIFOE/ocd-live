@extends('layouts.site')

@section('title', 'Confidentialité')

@section('content')
    @include('partials.page-header', ['title' => 'Données personnelles', 'crumb' => 'Confidentialité'])

    <section class="space">
        <div class="container">
            <div class="ocd-prose">
                <div class="alert alert-warning"><i class="fas fa-gavel me-2"></i>Version provisoire, à valider au regard de la loi togolaise n° 2019-014 et des formalités auprès de l’IPDCP.</div>

                <h2>Responsable du traitement</h2>
                <p>{{ $ocd['operator'] }}, {{ $ocd['contact']['address'] }} — {{ $ocd['contact']['email'] }}.</p>

                <h2>Données collectées</h2>
                <ul>
                    <li>Identité et contact : nom, e-mail, téléphone, pays.</li>
                    <li>Informations du business : nom, activité, adresse, téléphone public, réseaux sociaux, produits présentés.</li>
                    <li>Paiement : montant, moyen, numéro payeur et référence de transaction (aucune donnée de carte n’est stockée par {{ $ocd['brand'] }}).</li>
                    <li>Usage du site : pages vues et clics (appeler, WhatsApp) pour mesurer l’efficacité des lives.</li>
                </ul>

                <h2>Finalités</h2>
                <p>Gérer les réservations et paiements, vous envoyer confirmations et rappels (e-mail, WhatsApp), diffuser votre live avec vos coordonnées commerciales,
                    établir les rapports d’audience et améliorer le service.</p>

                <h2>Durée de conservation</h2>
                <p>Les données de réservation et de facturation sont conservées pendant la durée légale de conservation comptable ; les données d’usage sont agrégées au-delà de 13 mois.</p>

                <h2>Vos droits</h2>
                <p>Vous pouvez demander l’accès, la rectification ou la suppression de vos données à {{ $ocd['contact']['email'] }}.</p>

                <h2>Sécurité</h2>
                <p>HTTPS partout, accès administrateur protégé, sauvegardes chiffrées et liens de suivi personnels non devinables.</p>
            </div>
        </div>
    </section>
@endsection
