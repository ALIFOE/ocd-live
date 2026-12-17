<?php

/*
|--------------------------------------------------------------------------
| Église Baptiste SHALOM — contenu du site
|--------------------------------------------------------------------------
| Tous les textes présentés sur le site sont centralisés ici.
| Les mentions [À COMPLÉTER] signalent les informations à confirmer par
| l'église (adresse exacte, noms des responsables, liens, etc.).
*/

return [

    // ---------------------------------------------------------------- Identité
    'nom' => 'Église Baptiste SHALOM',
    'nom_court' => 'SHALOM',
    'convention' => 'Convention Baptiste du Togo',
    'association' => 'Association AGAPE',
    'slogan' => 'La paix que Dieu donne',
    'signature' => 'Une maison de paix, une famille en Christ',

    'verset' => [
        'texte' => 'Je vous laisse la paix, je vous donne ma paix ; je ne vous donne pas comme le monde donne.',
        'reference' => 'Jean 14, 27',
    ],

    'presentation' => "L’Église Baptiste SHALOM est une communauté chrétienne évangélique membre de la Convention Baptiste du Togo. "
        ."Sous la couverture de l’Association AGAPE, elle rassemble des hommes, des femmes, des jeunes et des enfants autour de la Parole de Dieu, "
        ."de la prière et du service. Nous croyons que Jésus-Christ sauve, guérit, baptise du Saint-Esprit et revient. "
        ."Notre nom, SHALOM, dit notre conviction : Dieu seul donne la paix véritable, celle qui réconcilie l’homme avec Dieu et les hommes entre eux.",

    // ---------------------------------------------------------------- Pasteur / équipe
    // [À COMPLÉTER] : noms et titres des responsables.
    'pasteur' => [
        'nom' => '[Nom du pasteur]',
        'titre' => 'Pasteur principal',
        'mot' => "Bienvenue à l’Église Baptiste SHALOM. Que vous cherchiez Dieu pour la première fois, "
            ."ou que vous marchiez avec Lui depuis longtemps, vous êtes ici chez vous. "
            ."Venez tel que vous êtes : la Parole de Dieu, la prière et la communion fraternelle vous attendent.",
    ],
    'equipe' => [
        ['nom' => '[Nom]', 'role' => 'Pasteur principal'],
        ['nom' => '[Nom]', 'role' => 'Ancien / responsable du conseil d’église'],
        ['nom' => '[Nom]', 'role' => 'Responsable de la louange'],
        ['nom' => '[Nom]', 'role' => 'Responsable des jeunes'],
        ['nom' => '[Nom]', 'role' => 'Responsable des enfants'],
    ],

    // ---------------------------------------------------------------- Horaires des cultes
    'cultes' => [
        [
            'jour' => 'Dimanche',
            'heure' => '08 h 00 – 10 h 30',
            'titre' => 'Culte de célébration',
            'description' => 'Louange, adoration, prédication de la Parole et Sainte Cène.',
            'icon' => 'fas fa-church',
            'principal' => true,
        ],
        [
            'jour' => 'Dimanche',
            'heure' => '08 h 00 – 09 h 00',
            'titre' => 'École du dimanche',
            'description' => 'Enseignement biblique pour enfants, adolescents et adultes.',
            'icon' => 'fas fa-book-open',
        ],
        [
            'jour' => 'Mercredi',
            'heure' => '18 h 00 – 19 h 30',
            'titre' => 'Étude biblique & prière',
            'description' => 'Étude approfondie d’un livre de la Bible, sujets et intercession.',
            'icon' => 'fas fa-praying-hands',
        ],
        [
            'jour' => 'Vendredi',
            'heure' => '18 h 00 – 20 h 00',
            'titre' => 'Veillée de prière',
            'description' => 'Un temps de prière intense, à l’église ou en ligne, pour les besoins et la nation.',
            'icon' => 'fas fa-fire',
        ],
    ],

    // ---------------------------------------------------------------- Valeurs
    'valeurs' => [
        ['icon' => 'fas fa-cross', 'titre' => 'Christ au centre', 'texte' => 'La croix et la résurrection de Jésus sont le fondement de notre foi et de notre espérance.'],
        ['icon' => 'fas fa-bible', 'titre' => 'La Parole', 'texte' => 'La Bible est la Parole de Dieu, notre règle de foi et de conduite, lue et enseignée avec fidélité.'],
        ['icon' => 'fas fa-praying-hands', 'titre' => 'La prière', 'texte' => 'Nous croyons à la prière persévérante, personnelle et communautaire.'],
        ['icon' => 'fas fa-hands-helping', 'titre' => 'La communauté', 'texte' => 'Une famille fraternelle où chacun est connu, aimé et accompagné dans ses combats.'],
        ['icon' => 'fas fa-hand-holding-heart', 'titre' => 'Le service', 'texte' => 'À l’exemple d’AGAPE, nous servons les plus vulnérables : veuves, orphelins, jeunes.'],
        ['icon' => 'fas fa-globe-africa', 'titre' => 'La mission', 'texte' => 'Aller vers les autres, au Togo et au-delà, pour partager l’Évangile.'],
    ],

    // ---------------------------------------------------------------- Ministères
    // [À COMPLÉTER] : responsables et jours de réunion.
    'ministeres' => [
        ['icon' => 'fas fa-child', 'nom' => 'École du dimanche', 'responsable' => '[Responsable]', 'texte' => 'Curriculum biblique adapté aux enfants de 4 à 14 ans, chants, jeux et mémoires bibliques.'],
        ['icon' => 'fas fa-users', 'nom' => 'Jeunesse SHALOM', 'responsable' => '[Responsable]', 'texte' => 'Rencontres du samedi après-midi : enseignement, sport, projets solidaires et sorties.'],
        ['icon' => 'fas fa-music', 'nom' => 'Louange & adoration', 'responsable' => '[Responsable]', 'texte' => 'Chorale, groupe de louange et équipe technique au service du culte.'],
        ['icon' => 'fas fa-female', 'nom' => 'Femmes AGAPE', 'responsable' => '[Responsable]', 'texte' => 'Sœurs en prière, entraide, visites aux malades et actions caritatives.'],
        ['icon' => 'fas fa-male', 'nom' => 'Hommes — Armée de Jésus', 'responsable' => '[Responsable]', 'texte' => 'Études, prière, mentorat et soutien matériel aux familles.'],
        ['icon' => 'fas fa-hands-helping', 'nom' => 'Diaconie & entraide', 'responsable' => '[Responsable]', 'texte' => 'Visite des malades, aide aux orphelins et veuves, banque de vivres.'],
    ],

    // ---------------------------------------------------------------- Prédications
    // [À COMPLÉTER] : liens YouTube / audio des prédications.
    'predications' => [
        [
            'titre' => 'La paix que le monde ne peut donner',
            'predicateur' => '[Nom du pasteur]',
            'date' => '2026-12-13',
            'serie' => 'SHALOM : la paix de Dieu',
            'resume' => 'Jésus ne promet pas l’absence de tempêtes, mais sa présence dans la tempête. Trois clés pour recevoir une paix qui tient debout.',
            'image' => 'assets/img/podcast/podcast-5-4.jpg',
            'lien' => '#',
            'duree' => '42 min',
        ],
        [
            'titre' => 'Un seul moyen : la grâce',
            'predicateur' => '[Nom du pasteur]',
            'date' => '2026-12-06',
            'serie' => 'Les fondements de la foi',
            'resume' => 'Éphésiens 2, 8-9 : nous sommes sauvés par grâce, au moyen de la foi. Ce que la grâce change dans notre quotidien.',
            'image' => 'assets/img/podcast/podcast-5-2.jpg',
            'lien' => '#',
            'duree' => '38 min',
        ],
        [
            'titre' => 'Une famille qui porte',
            'predicateur' => '[Nom du pasteur]',
            'date' => '2026-11-29',
            'serie' => 'SHALOM : la paix de Dieu',
            'resume' => 'Actes 2, 42-47 : les premiers chrétiens persévéraient dans l’enseignement, la communion, la fraction du pain et la prière.',
            'image' => 'assets/img/podcast/podcast-7-1.jpg',
            'lien' => '#',
            'duree' => '45 min',
        ],
        [
            'titre' => 'Apprendre à prier comme Jésus',
            'predicateur' => '[Nom du pasteur]',
            'date' => '2026-11-22',
            'serie' => 'L’école de la prière',
            'resume' => 'Le Notre Père reste le guide le plus sûr pour une prière vraie, simple et puissante.',
            'image' => 'assets/img/podcast/podcast-6-1.jpg',
            'lien' => '#',
            'duree' => '40 min',
        ],
    ],

    // ---------------------------------------------------------------- Événements
    // [À COMPLÉTER] : dates, lieux et tarifs réels.
    'evenements' => [
        [
            'titre' => 'Veillée de prière : « Réveille-toi, Église »',
            'date' => '2026-12-18',
            'heure' => '21 h 00 – 00 h 00',
            'lieu' => 'Temple de l’Église Baptiste SHALOM, Lomé',
            'resume' => 'Une nuit de prière et de louange pour clôturer l’année : intercession, repentance, actions de grâce.',
            'entree' => 'Entrée libre',
        ],
        [
            'titre' => 'Convention Baptiste du Togo — session annuelle',
            'date' => '2026-12-27',
            'heure' => '09 h 00 – 16 h 00',
            'lieu' => '[Lieu de la convention]',
            'resume' => 'Assemblée des églises baptistes du Togo : rapports, élections, culte d’ouverture et de clôture.',
            'entree' => 'Sur inscription',
        ],
        [
            'titre' => 'Séminaire des couples — « Bâtir une maison de paix »',
            'date' => '2027-01-17',
            'heure' => '09 h 00 – 15 h 00',
            'lieu' => 'Temple de l’Église Baptiste SHALOM, Lomé',
            'resume' => 'Enseignements bibliques sur le mariage et la famille, ateliers pratiques et repas fraternel.',
            'entree' => 'Inscription requise',
        ],
        [
            'titre' => 'Retraite spirituelle des jeunes',
            'date' => '2027-02-13',
            'heure' => '08 h 00 – 18 h 00',
            'lieu' => '[Lieu de la retraite]',
            'resume' => 'Une journée de réveil pour les 15-35 ans : louange, ateliers, témoignages et projets.',
            'entree' => 'Inscription requise',
        ],
    ],

    // ---------------------------------------------------------------- Dons
    // [À COMPLÉTER] : numéros Mobile Money et compte bancaire officiels.
    'dons' => [
        'intro' => "Vos dons financent le culte, la formation des responsables, les enfants et les actions sociales d’AGAPE. "
            ."Chaque geste, petit ou grand, soutient la mission de l’église.",
        'verset' => ['texte' => 'Que chacun donne comme il l’a résolu en son cœur, sans tristesse ni contrainte ; car Dieu aime celui qui donne avec joie.', 'reference' => '2 Corinthiens 9, 7'],
        'moyens' => [
            ['icon' => 'fas fa-mobile-alt', 'nom' => 'T-Money (Togocom)', 'details' => '[Numéro T-Money à compléter]', 'titulaire' => 'Association AGAPE'],
            ['icon' => 'fas fa-mobile-alt', 'nom' => 'Flooz (Moov)', 'details' => '[Numéro Flooz à compléter]', 'titulaire' => 'Association AGAPE'],
            ['icon' => 'fas fa-money-bill-wave', 'nom' => 'Dîme et offrandes', 'details' => 'Remises au temple le dimanche', 'titulaire' => 'Secrétariat de l’église'],
            ['icon' => 'fas fa-university', 'nom' => 'Virement bancaire', 'details' => '[IBAN à compléter]', 'titulaire' => 'Association AGAPE'],
        ],
        'affectations' => [
            'Fonctionnement du culte et du temple',
            'École du dimanche et jeunesse',
            'Actions sociales : orphelins, veuves, malades',
            'Évangélisation et implantation d’églises',
        ],
    ],

    // ---------------------------------------------------------------- FAQ
    'faq' => [
        'cultes' => [
            ['q' => 'Quels sont les horaires des cultes ?', 'a' => 'Le culte principal a lieu le dimanche de 8 h 00 à 10 h 30, précédé de l’école du dimanche. L’étude biblique et la prière se tiennent le mercredi de 18 h 00 à 19 h 30, et la veillée de prière le vendredi de 18 h 00 à 20 h 00.'],
            ['q' => 'Où se trouve l’église ?', 'a' => '[Adresse exacte à compléter], Lomé, Togo. Vous pouvez utiliser la page Contact pour ouvrir le plan d’accès.'],
            ['q' => 'Comment venir la première fois ?', 'a' => 'Venez comme vous êtes, aucune tenue spéciale n’est exigée. Un membre de l’équipe d’accueil vous recevra à l’entrée et vous aidera à vous installer.'],
        ],
        'vie' => [
            ['q' => 'Je suis malade ou dans le besoin : à qui m’adresser ?', 'a' => 'L’équipe de diaconie et les pasteurs sont disponibles après le culte ou par WhatsApp. Nous prions pour les malades et visitons les personnes hospitalisées ou isolées.'],
            ['q' => 'Comment demander le baptême ou rejoindre l’église ?', 'a' => 'Un parcours de préparation au baptême est proposé aux adultes et aux jeunes qui le souhaitent. Parlez-en à un responsable ou écrivez-nous via la page Contact : nous vous mettrons en relation avec le pasteur.'],
            ['q' => 'Proposez-vous des activités pour les enfants ?', 'a' => 'Oui : l’école du dimanche accueille les enfants dès 4 ans pendant le culte, avec des enseignements adaptés à chaque âge.'],
        ],
        'inscriptions' => [
            ['q' => 'Comment m’inscrire à un événement ?', 'a' => 'Choisissez votre participation (sur place ou en ligne), la date, la formule d’inscription et renseignez vos coordonnées sur la page Événements. Votre place est bloquée le temps du paiement.'],
            ['q' => 'Comment régler mon inscription ?', 'a' => 'Par Mobile Money (T-Money ou Flooz) : envoyez le montant au numéro indiqué puis saisissez la référence de la transaction. L’équipe vérifie et confirme votre inscription.'],
            ['q' => 'Et si je ne peux plus participer ?', 'a' => 'Contactez-nous dès que possible par WhatsApp ou par téléphone : selon les cas, l’inscription peut être reportée sur un autre événement ou remboursée.'],
        ],
        'dons' => [
            ['q' => 'Comment faire un don ?', 'a' => 'Par Mobile Money (T-Money ou Flooz), en remettant votre offrande au temple, ou par virement bancaire. Les numéros et coordonnées utiles sont sur la page Dons.'],
            ['q' => 'Mes dons sont-ils défiscalisés ?', 'a' => 'Association AGAPE est une association à but non lucratif. [À préciser par le trésorier : régime fiscal applicable et reçu de don.].'],
        ],
    ],

    // ---------------------------------------------------------------- Contact
    'contact' => [
        'adresse_complete' => '[Adresse exacte à compléter], Lomé, Togo',
        'quartier' => '[Quartier]',
        'telephone' => '+228 00 00 00 00',
        'whatsapp' => '22800000000',
        'email' => 'contact@eglise-shalom.tg',
        'horaires_secretariat' => 'Lundi – vendredi : 9 h – 17 h',
        'priere_whatsapp' => 'Bonjour, je souhaite envoyer une demande de prière.',
        'reseaux' => [
            'facebook' => '#',
            'youtube' => '#',
            'instagram' => '#',
        ],
    ],
];
