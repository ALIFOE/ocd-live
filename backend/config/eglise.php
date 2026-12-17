<?php

/*
|--------------------------------------------------------------------------
| Église Baptiste SHALOM — contenu du site
|--------------------------------------------------------------------------
| Tous les textes présentés sur le site sont centralisés ici.
| Les mentions [À COMPLÉTER] signalent les informations à confirmer par
| l'église (adresse exacte, noms des responsables, liens, etc.).
| Les actualités (nouvelles) sont gérées dans l'administration → Actualités.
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

    // ---------------------------------------------------------------- Accueil (diaporama)
    'hero' => [
        [
            'eyebrow' => 'Église Baptiste SHALOM · Lomé, Togo',
            'titre' => 'Une maison de paix, une famille en Christ',
            'texte' => 'Convention Baptiste du Togo · Association AGAPE. Venez tels que vous êtes : la Parole de Dieu, la prière et la communion fraternelle vous attendent.',
            'image' => 'assets/img/hero/hero-3-1.jpg',
            'boutons' => [
                ['libelle' => 'Découvrir notre église', 'icone' => 'fas fa-church', 'lien' => 'concept', 'style' => 'style2'],
                ['libelle' => 'Horaires des cultes', 'icone' => 'fas fa-calendar-alt', 'lien' => '#horaires', 'style' => 'style4'],
            ],
        ],
        [
            'eyebrow' => 'Agenda & inscriptions',
            'titre' => 'Vivez bientôt un rendez-vous avec Dieu',
            'texte' => 'Veillées, séminaires, retraites et convention : réservez votre place en ligne, sur place ou en participation à distance.',
            'image' => 'assets/img/hero/hero-2-1.jpg',
            'boutons' => [
                ['libelle' => 'Voir les événements', 'icone' => 'fas fa-calendar-check', 'lien' => 'pricing', 'style' => 'style2'],
                ['libelle' => 'S’inscrire', 'icone' => 'fas fa-ticket-alt', 'lien' => 'booking.wizard', 'style' => 'style4'],
            ],
        ],
        [
            'eyebrow' => 'Ensemble au service de Dieu',
            'titre' => 'Chacun a sa place, chacun a un service',
            'texte' => 'Ministères, groupes de maison, formations et actions sociales : il y a une place pour vous dans la famille SHALOM.',
            'image' => 'assets/img/hero/hero-4-1.jpg',
            'boutons' => [
                ['libelle' => 'Nos ministères', 'icone' => 'fas fa-users', 'lien' => 'ministeres', 'style' => 'style2'],
                ['libelle' => 'Nous rejoindre', 'icone' => 'fas fa-hands-helping', 'lien' => 'servir', 'style' => 'style4'],
            ],
        ],
    ],

    // Barre d'information (facultative) — remplacée automatiquement par la
    // dernière actualité marquée « À la une » si elle existe.
    'annonce' => [
        'actif' => false,
        'titre' => 'Annonce importante',
        'texte' => '[Texte de l’annonce à compléter]',
        'lien' => '#',
        'libelle_lien' => 'En savoir plus',
    ],

    // ---------------------------------------------------------------- Qui sommes-nous ?
    'vision' => "Être une église vivante et missionnaire, où chaque membre grandit dans la connaissance de Christ, "
        ."est affermi dans la foi et devient, dans son quartier et son métier, un porteur de la paix de Dieu.",

    'mission' => [
        'texte' => "Nous existons pour adorer Dieu, former des disciples de Jésus-Christ et servir notre prochain, "
            ."en Togo et au-delà, dans la puissance du Saint-Esprit.",
        'axes' => [
            ['icon' => 'fas fa-church', 'titre' => 'Adorer', 'texte' => 'Des cultes centrés sur Christ, la Parole et la Sainte Cène.'],
            ['icon' => 'fas fa-user-graduate', 'titre' => 'Former', 'texte' => 'École du dimanche, groupes de maison, formations et préparation au baptême.'],
            ['icon' => 'fas fa-hand-holding-heart', 'titre' => 'Servir', 'texte' => 'Diaconie, entraide, visites aux malades et actions sociales d’AGAPE.'],
            ['icon' => 'fas fa-globe-africa', 'titre' => 'Évangéliser', 'texte' => 'Témoigner de Jésus dans les quartiers et soutenir l’implantation d’églises.'],
        ],
    ],

    'histoire' => [
        "Née du désir de quelques familles de vivre ensemble la foi baptiste à Lomé, l’Église Baptiste SHALOM a grandi "
            ."autour de la prédication de la Parole, de la prière et de l’entraide fraternelle.",
        "Aujourd’hui sous la couverture de l’Association AGAPE et en communion avec la Convention Baptiste du Togo, "
            ."elle rassemble plusieurs générations et développe ses ministères : enfants, jeunesse, femmes, hommes, louange et diaconie.",
        "[À COMPLÉTER] : année de fondation, fondateurs, étapes marquantes et implantations d’églises ou de groupes.",
    ],

    'affiliations' => [
        ['nom' => 'Convention Baptiste du Togo', 'role' => 'Union d’églises', 'texte' => 'Notre église est membre de la Convention Baptiste du Togo et participe à ses sessions annuelles.'],
        ['nom' => 'Association AGAPE', 'role' => 'Couverture et action sociale', 'texte' => 'Sous la couverture d’AGAPE, nous menons des actions d’entraide envers les veuves, orphelins et personnes vulnérables.'],
        ['nom' => 'Confession de foi baptiste', 'role' => 'Doctrine', 'texte' => 'Nous reconnaissons la Bible comme Parole de Dieu et Jésus-Christ comme seul Seigneur et Sauveur.'],
    ],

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
    // Chaque ministère a sa page : /ministeres/{slug}
    // [À COMPLÉTER] : responsables et jours de réunion.
    'ministeres' => [
        [
            'slug' => 'ecole-du-dimanche',
            'icon' => 'fas fa-child',
            'nom' => 'École du dimanche',
            'public' => 'Enfants · 4 à 14 ans',
            'responsable' => '[Responsable]',
            'rencontres' => 'Dimanche · 08 h 00 – 09 h 00',
            'texte' => 'Curriculum biblique adapté aux enfants de 4 à 14 ans, chants, jeux et mémoires bibliques.',
            'description' => "L’école du dimanche accompagne les enfants dans la découverte de la Parole de Dieu avec des méthodes adaptées à chaque âge : "
                ."récits bibliques, chants, activités manuelles et mémorisation de versets. Les moniteurs formés encadrent les groupes par tranche d’âge "
                ."pendant que les parents participent au culte.",
            'verset' => ['texte' => 'Laissez venir à moi les petits enfants, et ne les en empêchez pas ; car le royaume de Dieu est pour ceux qui leur ressemblent.', 'reference' => 'Marc 10, 14'],
        ],
        [
            'slug' => 'jeunesse-shalom',
            'icon' => 'fas fa-users',
            'nom' => 'Jeunesse SHALOM',
            'public' => 'Adolescents & jeunes · 15 à 35 ans',
            'responsable' => '[Responsable]',
            'rencontres' => 'Samedi après-midi (horaire à confirmer)',
            'texte' => 'Rencontres du samedi après-midi : enseignement, sport, projets solidaires et sorties.',
            'description' => "La Jeunesse SHALOM rassemble les adolescents et jeunes adultes autour d’un enseignement biblique concret, "
                ."de temps de louange et d’activités fraternelles : sorties, tournois sportifs, projets solidaires et retraites spirituelles. "
                ."Un lieu pour grandir dans la foi, trouver des amis fidèles et découvrir ses dons au service de Dieu.",
            'verset' => ['texte' => 'Que personne ne méprise ta jeunesse ; mais sois un modèle pour les fidèles, en parole, en conduite, en charité, en foi, en pureté.', 'reference' => '1 Timothée 4, 12'],
        ],
        [
            'slug' => 'louange-adoration',
            'icon' => 'fas fa-music',
            'nom' => 'Louange & adoration',
            'public' => 'Chorale, groupe de louange, équipe technique',
            'responsable' => '[Responsable]',
            'rencontres' => 'Répétitions hebdomadaires (horaire à confirmer)',
            'texte' => 'Chorale, groupe de louange et équipe technique au service du culte.',
            'description' => "La chorale et le groupe de louange conduisent l’assemblée dans l’adoration par le chant, la musique et la technique (son, projection). "
                ."Les répétitions préparent le répertoire du culte et des veillées. Si vous chantez ou jouez d’un instrument, votre don est bienvenu.",
            'verset' => ['texte' => 'Chantez à l’Éternel un cantique nouveau ! Que sa louange retentisse dans l’assemblée des fidèles.', 'reference' => 'Psaume 149, 1'],
        ],
        [
            'slug' => 'femmes-agape',
            'icon' => 'fas fa-female',
            'nom' => 'Femmes AGAPE',
            'public' => 'Femmes',
            'responsable' => '[Responsable]',
            'rencontres' => 'Rencontres mensuelles et temps de prière (à confirmer)',
            'texte' => 'Sœurs en prière, entraide, visites aux malades et actions caritatives.',
            'description' => "Femmes AGAPE rassemble les sœurs de l’église pour la prière, l’étude de la Parole et l’entraide. "
                ."Elles visitent les malades, soutiennent les mamans et les veuves et organisent des actions caritatives en lien avec l’Association AGAPE.",
            'verset' => ['texte' => 'Que la femme vertueuse soit comme une couronne pour son mari.', 'reference' => 'Proverbes 12, 4'],
        ],
        [
            'slug' => 'hommes-armee-de-jesus',
            'icon' => 'fas fa-male',
            'nom' => 'Hommes — Armée de Jésus',
            'public' => 'Hommes',
            'responsable' => '[Responsable]',
            'rencontres' => 'Rencontres mensuelles et étude biblique (à confirmer)',
            'texte' => 'Études, prière, mentorat et soutien matériel aux familles.',
            'description' => "Les Hommes — Armée de Jésus encouragent les hommes à assumer leur rôle spirituel dans la famille, l’église et la société : "
                ."étude de la Parole, prière, mentorat et entraide concrète envers les familles dans le besoin.",
            'verset' => ['texte' => 'Songez à ce qui est vrai, honorable, juste, pur, aimable, à tout ce qui mérite louange.', 'reference' => 'Philippiens 4, 8'],
        ],
        [
            'slug' => 'diaconie-entraide',
            'icon' => 'fas fa-hands-helping',
            'nom' => 'Diaconie & entraide',
            'public' => 'Toute l’assemblée — service',
            'responsable' => '[Responsable]',
            'rencontres' => 'Visites et actions selon les besoins',
            'texte' => 'Visite des malades, aide aux orphelins et veuves, banque de vivres.',
            'description' => "L’équipe de diaconie organise l’accueil, les visites aux malades et aux personnes isolées, l’aide aux veuves et orphelins, "
                ."ainsi que la collecte et la distribution des vivres avec l’Association AGAPE. Chaque membre peut y participer selon ses disponibilités.",
            'verset' => ['texte' => 'Que toute votre action se fasse avec amour.', 'reference' => '1 Corinthiens 16, 14'],
        ],
        [
            'slug' => 'accueil-nouveaux-arrivants',
            'icon' => 'fas fa-handshake',
            'nom' => 'Accueil & nouveaux arrivants',
            'public' => 'Visiteurs & nouveaux membres',
            'responsable' => '[Responsable]',
            'rencontres' => 'Chaque dimanche avant et après le culte',
            'texte' => 'Nous accueillons chaque visiteur et accompagnons les nouveaux dans leurs premiers pas à SHALOM.',
            'description' => "L’équipe d’accueil reçoit les visiteurs et les nouveaux arrivants, les oriente dans le temple et répond à leurs questions. "
                ."Un parrain ou une marraine de l’église est proposé à chaque nouveau pour faciliter son intégration : visite, prière et découverte de la vie d’église.",
            'verset' => ['texte' => 'Soyez heureux de recevoir les uns les autres, comme Christ vous a reçus.', 'reference' => 'Romains 15, 7'],
        ],
        [
            'slug' => 'ecoute-priere-soins-pastoraux',
            'icon' => 'fas fa-praying-hands',
            'nom' => 'Écoute, prière & soins pastoraux',
            'public' => 'Tous',
            'responsable' => 'Équipe pastorale',
            'rencontres' => 'Sur rendez-vous · après le culte · WhatsApp',
            'texte' => 'Entretiens pastoraux, intercession et accompagnement dans les épreuves.',
            'description' => "L’équipe pastorale consacre du temps à l’écoute, à la prière pour les malades et à l’accompagnement spirituel : "
                ."visites à domicile ou à l’hôpital, entretiens confidentiels, préparation au mariage et au baptême. "
                ."Vous pouvez demander un rendez-vous ou transmettre une demande de prière à tout moment.",
            'verset' => ['texte' => 'Confessez donc vos fautes les uns aux autres, et priez les uns pour les autres, afin que vous soyez guéris.', 'reference' => 'Jacques 5, 16'],
        ],
    ],

    // ---------------------------------------------------------------- Groupes de maison & cellules
    // (Équivalent des « familles d'impact » : petits groupes de proximité)
    'groupes' => [
        'intro' => "Les groupes de maison, ou cellules de prière, permettent de vivre la communion fraternelle au plus près des quartiers. "
            ."Chaque groupe se retrouve chaque semaine pour partager un repas ou un goûter, prier, étudier la Parole et s’encourager mutuellement.",
        'vision' => "« Ils persévéraient dans l’enseignement des apôtres, dans la communion fraternelle, dans la fraction du pain et dans les prières. »",
        'vision_ref' => 'Actes 2, 42',
        'formules' => [
            ['icon' => 'fas fa-home', 'nom' => 'Groupes de maison', 'texte' => 'Une soirée par semaine chez un membre : prière, étude biblique, partage et intercession.', 'public' => 'Tous les membres et amis'],
            ['icon' => 'fas fa-users', 'nom' => 'Cellules de quartier', 'texte' => 'Des groupes de proximité par quartier pour être proches des réalités de chacun.', 'public' => 'Par quartier'],
            ['icon' => 'fas fa-fire', 'nom' => 'Cellules jeunes', 'texte' => 'Un groupe specifically pensé pour les adolescents et les jeunes adultes.', 'public' => '15 à 35 ans'],
            ['icon' => 'fas fa-praying-hands', 'nom' => 'Cellules en ligne', 'texte' => 'Pour les membres de la diaspora ou empêchés : partage et prière par visioconférence.', 'public' => 'Diaspora & mobilité'],
        ],
        'fonctionnement' => [
            'Accueil et moment fraternel',
            'Louange et chant de deux ou trois cantiques',
            'Étude de la Parole du jour et partage',
            'Sujets de prière et intercession les uns pour les autres',
            'Annonces de l’église et prière finale',
        ],
        'rejoindre' => [
            ['titre' => '1. Parlez-en', 'texte' => 'Exprimez votre souhait de rejoindre un groupe au responsable des groupes ou après le culte.'],
            ['titre' => '2. Trouvez votre groupe', 'texte' => 'Nous vous orientons vers le groupe le plus proche de votre domicile ou de votre quartier.'],
            ['titre' => '3. Participez', 'texte' => 'Venez à la prochaine rencontre, accompagné si vous le souhaitez d’un membre de votre famille.'],
        ],
        'coordinateur' => '[Coordinateur des groupes de maison]',
    ],

    // ---------------------------------------------------------------- Formations
    'formations' => [
        'intro' => "Notre désir : vous accompagner dans votre parcours pour faire de vous de véritables disciples de Christ, "
            ."enracinés dans la Parole et équipés pour servir.",
        'parcours' => [
            ['icon' => 'fas fa-seedling', 'nom' => 'Parcours des fondements', 'public' => 'Nouveaux convertis', 'duree' => '8 séances', 'texte' => 'Les bases de la vie chrétienne : salut, repentance, foi, baptême, prière, la Parole et le Saint-Esprit.'],
            ['icon' => 'fas fa-book-open', 'nom' => 'École biblique', 'public' => 'Tous les membres', 'duree' => 'Cours hebdomadaires', 'texte' => 'Étude livre par livre et thématique de la Bible, pour approfondir la connaissance des Écritures.'],
            ['icon' => 'fas fa-water', 'nom' => 'Préparation au baptême', 'public' => 'Candidats au baptême', 'duree' => '4 à 6 rencontres', 'texte' => 'Entretiens et enseignement sur la signification du baptême par immersion et l’engagement dans l’église.'],
            ['icon' => 'fas fa-user-tie', 'nom' => 'Formation des responsables', 'public' => 'Serviteurs & responsables', 'duree' => 'Sessions trimestrielles', 'texte' => 'Équipement des moniteurs, animateurs de groupes, responsables de ministères et futurs responsables d’églises.'],
            ['icon' => 'fas fa-praying-hands', 'nom' => 'École de la prière', 'public' => 'Tous', 'duree' => 'Cycle de 6 semaines', 'texte' => 'Apprendre à prier selon la Parole : intercession, jeûne, combat spirituel et vie de prière personnelle.'],
            ['icon' => 'fas fa-music', 'nom' => 'École de louange', 'public' => 'Choristes & musiciens', 'duree' => 'Selon la session', 'texte' => 'Technique vocale, doctrine biblique de la louange et service pratique au sein de la chorale.'],
        ],
        'informations' => [
            'Les formations se tiennent au temple, aux horaires annoncés en début de session.',
            'Elles sont ouvertes à tous les membres et aux visiteurs qui souhaitent s’affermir.',
            'Une participation libre aux frais de documents peut être demandée.',
            '[À COMPLÉTER] : calendrier des prochaines sessions et responsable des formations.',
        ],
    ],

    // ---------------------------------------------------------------- Nos églises & adresses
    // [À COMPLÉTER] : adresses exactes, villes et responsables des autres implantations.
    'nos_eglises' => [
        'intro' => "L’Église Baptiste SHALOM est une famille, plusieurs adresses : le temple central de Lomé, les groupes de maison "
            ."et les œuvres que l’Association AGAPE soutient dans la Convention Baptiste du Togo.",
        'liste' => [
            [
                'principal' => true,
                'type' => 'Temple central',
                'nom' => 'Église Baptiste SHALOM — Temple central',
                'ville' => 'Lomé',
                'quartier' => '[Quartier à compléter]',
                'adresse' => '[Adresse exacte à compléter], Lomé, Togo',
                'cultes' => 'Dimanche 8 h 00 – 10 h 30 · Mercredi 18 h 00 – 19 h 30 · Vendredi 18 h 00 – 20 h 00',
                'responsable' => '[Nom du pasteur] · Pasteur principal',
                'telephone' => '+228 00 00 00 00',
                'whatsapp' => '22800000000',
            ],
            [
                'principal' => false,
                'type' => 'Groupes de maison',
                'nom' => 'Groupes de maison SHALOM',
                'ville' => 'Lomé & environs',
                'quartier' => 'Plusieurs quartiers',
                'adresse' => 'Réunions chez les membres — adresse communiquée à l’inscription',
                'cultes' => 'Une réunion hebdomadaire par groupe (jour à confirmer)',
                'responsable' => '[Coordinateur des groupes de maison]',
                'telephone' => '+228 00 00 00 00',
                'whatsapp' => '22800000000',
            ],
            [
                'principal' => false,
                'type' => 'Œuvre soutenue',
                'nom' => '[Nouvelle implantation ou église partenaire]',
                'ville' => '[Ville]',
                'quartier' => '[Quartier]',
                'adresse' => '[Adresse à compléter]',
                'cultes' => '[Horaires des cultes à compléter]',
                'responsable' => '[Nom du responsable]',
                'telephone' => '[Téléphone à compléter]',
                'whatsapp' => '',
            ],
        ],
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

    // ---------------------------------------------------------------- Espace médias
    'medias' => [
        'intro' => "Retrouvez les messages, les directs et les contenus de l’Église Baptiste SHALOM sur nos plateformes.",
        'direct' => [
            'actif' => false,
            'titre' => 'Culte en direct',
            'horaire' => 'Dimanche · 08 h 00 – 10 h 30',
            'url' => '#',
            'texte' => 'Suivez le culte de célébration en direct sur notre chaîne YouTube et participez à distance.',
        ],
        'plateformes' => [
            ['icon' => 'fab fa-youtube', 'nom' => 'YouTube', 'texte' => 'Prédications, directs du culte et témoignages.', 'url' => '#', 'libelle' => 'Chaîne YouTube'],
            ['icon' => 'fab fa-facebook-f', 'nom' => 'Facebook', 'texte' => 'Annonces, méditations quotidiennes et vie de l’église.', 'url' => '#', 'libelle' => 'Page Facebook'],
            ['icon' => 'fas fa-microphone-alt', 'nom' => 'Prédications', 'texte' => 'Toutes les prédications récentes, avec résumé et référence biblique.', 'url' => 'sermons', 'libelle' => 'Écouter les prédications'],
            ['icon' => 'fas fa-calendar-alt', 'nom' => 'Agenda', 'texte' => 'Veillées, séminaires et retraites à venir, avec inscription en ligne.', 'url' => 'pricing', 'libelle' => 'Voir l’agenda'],
        ],
    ],

    // ---------------------------------------------------------------- Témoignages
    // [À COMPLÉTER] : témoignages réels, avec l'accord des personnes citées.
    'temoignages' => [
        'intro' => "Découvrez les histoires de ceux et celles qui ont expérimenté la bonté et la fidélité de Dieu dans leur vie.",
        'liste' => [
            [
                'titre' => 'La paix malgré la tempête',
                'nom' => '[Prénom N.]',
                'role' => 'Membre de l’église',
                'categorie' => 'Foi',
                'texte' => "Je traversais une période difficile dans ma famille. En découvrant l’Église Baptiste SHALOM, j’ai trouvé une communauté qui prie, qui écoute et qui m’a accompagné. Aujourd’hui, je sais que la paix ne dépend pas des circonstances mais de Jésus.",
                'image' => 'assets/img/testimonial/testi-1-1.jpg',
            ],
            [
                'titre' => 'Une guérison et une nouvelle espérance',
                'nom' => '[Prénom N.]',
                'role' => 'Membre de l’église',
                'categorie' => 'Guérison',
                'texte' => "L’équipe pastorale est venue prier pour moi pendant ma maladie. Semaine après semaine, j’ai reçu des visites et des encouragements. Dieu a agi et je rends grâce pour sa fidélité et pour l’amour de mes frères et sœurs.",
                'image' => 'assets/img/testimonial/testi-1-1.jpg',
            ],
            [
                'titre' => 'La jeunesse retrouvée',
                'nom' => '[Prénom N.]',
                'role' => 'Jeunesse SHALOM',
                'categorie' => 'Jeunesse',
                'texte' => "Les rencontres de la jeunesse m’ont aidé à trouver un cadre sain, de vrais amis et un but pour ma vie. J’ai découvert que je pouvais mettre mes talents au service de Dieu et des autres.",
                'image' => 'assets/img/testimonial/testi-1-1.jpg',
            ],
        ],
    ],

    // ---------------------------------------------------------------- Servir
    'servir' => [
        'intro' => "Dieu a donné à chacun des dons pour le bien de tous. À SHALOM, il y a une place pour votre temps, votre talent et votre cœur, "
            ."que ce soit dans l’ombre ou sous les projecteurs.",
        'besoins' => [
            ['icon' => 'fas fa-handshake', 'nom' => 'Accueil', 'texte' => 'Accueillir les visiteurs et les orienter avant et après le culte.'],
            ['icon' => 'fas fa-music', 'nom' => 'Louange & musique', 'texte' => 'Choristes, musiciens, régie son et projection.'],
            ['icon' => 'fas fa-child', 'nom' => 'École du dimanche', 'texte' => 'Moniteurs pour encadrer et enseigner les enfants.'],
            ['icon' => 'fas fa-users', 'nom' => 'Jeunesse', 'texte' => 'Animateurs, encadrants et soutien logistique des rencontres de jeunes.'],
            ['icon' => 'fas fa-hands-helping', 'nom' => 'Diaconie & cuisine', 'texte' => 'Visites aux malades, préparation des repas fraternels, entraide.'],
            ['icon' => 'fas fa-video', 'nom' => 'Média & communication', 'texte' => 'Photo, vidéo, réseaux sociaux et mise en ligne des prédications.'],
            ['icon' => 'fas fa-praying-hands', 'nom' => 'Intercession', 'texte' => 'Rejoindre l’équipe de prière et porter les sujets de l’église.'],
            ['icon' => 'fas fa-tools', 'nom' => 'Logistique & technique', 'texte' => 'Entretien du temple, sonorisation, transport et logistique des événements.'],
        ],
        'etapes' => [
            ['titre' => '1. Prière', 'texte' => 'Demandez à Dieu de vous montrer le service pour lequel il vous a équipé.'],
            ['titre' => '2. Rencontre', 'texte' => 'Parlez-en à un responsable ou remplissez le formulaire ci-dessous : nous vous rappelons.'],
            ['titre' => '3. Formation', 'texte' => 'Vous êtes accompagné et formé dans votre ministère par le responsable concerné.'],
            ['titre' => '4. Engagement', 'texte' => 'Vous rejoignez l’équipe et servez avec joie, dans un esprit de collaboration.'],
        ],
    ],

    // ---------------------------------------------------------------- Cellule de signalement des abus (C.S.A.)
    // [À COMPLÉTER] : liens de contact officiels de la cellule.
    'signalement' => [
        'intro' => "L’Église Baptiste SHALOM place la protection de chaque personne au cœur de sa mission. "
            ."La Cellule de Signalement des Abus (C.S.A.) écoute, avec discrétion et sans jugement, toute personne victime ou témoin d’abus commis au sein ou au nom de l’église.",
        'categories' => [
            ['icon' => 'fas fa-user-shield', 'nom' => 'Abus physiques', 'texte' => 'Violences corporelles, maltraitance et sévices infligés à des adultes ou à des enfants.'],
            ['icon' => 'fas fa-heart-broken', 'nom' => 'Abus émotionnels', 'texte' => 'Humiliations répétées, menaces, manipulation affective et emprise.'],
            ['icon' => 'fas fa-brain', 'nom' => 'Abus psychologiques', 'texte' => 'Chantage spirituel, intimidation, isolement et pression psychologique.'],
            ['icon' => 'fas fa-gavel', 'nom' => 'Abus de pouvoir', 'texte' => 'Abus d’autorité liés à la fonction pastorale, à la chefferie ou à une position de responsabilité.'],
            ['icon' => 'fas fa-money-bill-wave', 'nom' => 'Abus financiers', 'texte' => 'Détournement, extorsion, pressions pour des dons ou abus de confiance matériels.'],
            ['icon' => 'fas fa-ban', 'nom' => 'Discrimination', 'texte' => 'Traitement injuste fondé sur le sexe, l’origine, l’ethnie, le handicap ou la condition sociale.'],
        ],
        'principes' => [
            ['icon' => 'fas fa-lock', 'nom' => 'Confidentialité', 'texte' => 'Les informations recueillies ne sont partagées qu’avec les membres de la cellule strictement concernés, dans le respect de la loi.'],
            ['icon' => 'fas fa-ear-listen', 'nom' => 'Écoute', 'texte' => 'Toute personne est écoutée avec respect et discrétion, sans jugement ni pression.'],
            ['icon' => 'fas fa-user-shield', 'nom' => 'Protection des données', 'texte' => 'Les données personnelles des personnes signalantes sont protégées contre tout accès non autorisé.'],
            ['icon' => 'fas fa-scale-balanced', 'nom' => 'Impartialité', 'texte' => 'Les faits sont examinés objectivement, dans le respect du droit et de la discipline de l’église.'],
        ],
        'processus' => [
            ['titre' => '1. Réceptionner', 'texte' => 'Le signalement est reçu par la cellule, par le canal confidentiel indiqué ci-dessous.'],
            ['titre' => '2. Écouter & vérifier', 'texte' => 'La personne est écoutée et les faits sont examinés avec prudence et objectivité.'],
            ['titre' => '3. Protéger', 'texte' => 'Des mesures immédiates de protection et d’accompagnement sont proposées à la victime.'],
            ['titre' => '4. Traiter', 'texte' => 'La cellule propose des mesures disciplinaires et, si les faits le justifient, saisit les autorités compétentes.'],
        ],
        'role' => [
            'Recevoir les signalements avec confidentialité',
            'Accompagner les victimes et les personnes concernées',
            'Examiner les faits et proposer les mesures appropriées',
            'Veiller à l’application du règlement intérieur et des lois en vigueur',
        ],
        'contact_email' => '[adresse confidentielle de la C.S.A. à compléter]',
        'contact_whatsapp' => '22800000000',
        'contact_note' => "En cas de danger immédiat, contactez d’abord les services d’urgence compétents. "
            ."La C.S.A. de l’Église Baptiste SHALOM traite chaque signalement avec la plus grande discrétion.",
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
            ['q' => 'Comment rejoindre un groupe de maison ?', 'a' => 'Les groupes de maison se réunissent chaque semaine dans plusieurs quartiers. Parlez-en à l’équipe d’accueil ou écrivez-nous : nous vous orienterons vers le groupe le plus proche de chez vous.'],
            ['q' => 'Suis-je obligé de m’inscrire pour participer à un événement ?', 'a' => 'Certains événements sont à entrée libre, d’autres demandent une inscription (sur place ou en ligne) pour mieux vous accueillir. Le détail figure dans l’agenda de la page Événements.'],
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
