<?php

namespace App\Support;

/** Questions fréquentes (site + future application). */
final class Faq
{
    /** @return list<array{group: string, q: string, a: string}> */
    public static function all(): array
    {
        $brand = config('ocdlive.brand');
        $channel = config('ocdlive.channel');
        $hold = config('ocdlive.hold_minutes');

        return [
            ['group' => 'concept', 'q' => "Qu’est-ce que {$brand} ?",
                'a' => "Une chaîne de télé-achat africaine à la demande. Vous réservez un créneau d’1 h 30 dans notre studio équipé à Lomé (ou à distance) et vous présentez vos produits en direct sur le compte {$channel}. Pendant tout le live, votre produit, votre prix, votre numéro et votre adresse sont affichés à l’écran : c’est le marketing avant la vente."],
            ['group' => 'concept', 'q' => 'Quelle différence entre présentiel et à distance ?',
                'a' => 'En présentiel, vous venez au studio de Lomé : caméras, lumière et régie sont prêtes. À distance, vous restez chez vous (en Afrique ou ailleurs) avec votre téléphone ou ordinateur, et une animatrice au studio vous accompagne pendant le direct.'],
            ['group' => 'concept', 'q' => 'Combien de temps dure un live ?',
                'a' => 'Une séance dure 1 h 30. La régie du studio dirige le direct du début à la fin.'],
            ['group' => 'reservation', 'q' => 'Comment réserver mon live ?',
                'a' => 'Choisissez le mode (présentiel ou à distance), puis le jour et l’heure dans le calendrier, la formule, et renseignez les informations de votre business. Le créneau vous est réservé pendant le paiement.'],
            ['group' => 'reservation', 'q' => 'Deux personnes peuvent-elles réserver le même créneau ?',
                'a' => 'Non. Dès que vous choisissez un créneau, il est bloqué pour vous pendant '.$hold.' minutes, le temps de payer. Un créneau ne peut appartenir qu’à un seul vendeur.'],
            ['group' => 'reservation', 'q' => 'Quels produits puis-je présenter ?',
                'a' => 'Tout produit légal et conforme aux règles de diffusion. Chaque réservation est validée par l’équipe avant le direct : les produits interdits, contrefaits ou dangereux sont refusés et la séance vous est recréditée.'],
            ['group' => 'paiement', 'q' => 'Comment payer ?',
                'a' => 'Par Mobile Money (T-Money ou Flooz). Vous envoyez le montant au numéro indiqué, puis vous saisissez la référence de la transaction : l’équipe vérifie et confirme. Le paiement par carte bancaire arrive pour les vendeurs à distance.'],
            ['group' => 'paiement', 'q' => 'J’ai acheté un pack de plusieurs séances, comment l’utiliser ?',
                'a' => 'Les séances restantes apparaissent dans « Mon espace ». Connectez-vous avec votre e-mail (un code vous est envoyé) et choisissez « Utiliser mes séances » lors de la réservation : aucun nouveau paiement n’est demandé.'],
            ['group' => 'paiement', 'q' => 'Et si ma réservation est refusée ou annulée ?',
                'a' => 'La séance est recréditée sur votre compte pour réserver un autre créneau. Pour un remboursement, contactez l’équipe.'],
            ['group' => 'live', 'q' => 'Que dois-je préparer avant le live ?',
                'a' => 'La liste de vos produits avec leurs prix, quelques photos, le numéro de téléphone et l’adresse à afficher, et les points forts que vous voulez dire. Vous recevez des rappels 3 jours, 1 jour et 2 heures avant.'],
            ['group' => 'live', 'q' => 'Pour un live à distance, quel matériel faut-il ?',
                'a' => 'Un smartphone récent ou un ordinateur avec caméra et micro, et une connexion stable (au moins 1,5 Mb/s en envoi). Un test de connexion est obligatoire la veille : il se fait en 1 minute depuis votre navigateur.'],
            ['group' => 'live', 'q' => 'Comment les clients me contactent-ils ?',
                'a' => 'Votre numéro, votre WhatsApp et votre adresse sont affichés pendant tout le direct. Les spectateurs intéressés vous contactent directement : vous gardez 100 % de vos ventes.'],
        ];
    }

    public static function items(?string $group = null): array
    {
        return array_values(array_filter(self::all(), fn ($i) => $group === null || $i['group'] === $group));
    }

    public static function grouped(): array
    {
        $labels = ['concept' => 'Le concept', 'reservation' => 'Réservation', 'paiement' => 'Paiement et formules', 'live' => 'Le jour du live'];
        $groups = [];
        foreach ($labels as $key => $label) {
            $groups[] = ['key' => $key, 'label' => $label, 'items' => self::items($key)];
        }

        return $groups;
    }
}
