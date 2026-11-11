<?php

namespace App\Notifications\Channels;

/**
 * Message WhatsApp Business (Cloud API).
 * Hors fenêtre de 24 h, Meta impose un modèle (template) approuvé :
 * renseignez $template + $parameters ; sinon le texte libre est envoyé.
 */
final class WhatsAppMessage
{
    public function __construct(
        public readonly string $text,
        public readonly ?string $template = null,
        public readonly array $parameters = [],
        public readonly string $language = 'fr',
    ) {}
}
