# API v1 — contrat pour le site et l’application mobile

Base : `https://<domaine>/api/v1` · JSON · heures en **UTC ISO 8601** (`2026-12-01T14:00:00Z`) ;
chaque inscription fournit aussi l’heure locale de Lomé (`local`, fuseau `Africa/Lome`).

## Authentification

| Client | Mécanisme |
|---|---|
| Site web | Session Laravel + en-tête `X-CSRF-TOKEN` (Sanctum « stateful ») |
| Application mobile | `Authorization: Bearer <token>` obtenu par code e-mail |
| Lien de suivi (sans compte) | En-tête `X-Booking-Key: <access_key>` ou paramètre `?cle=` |

Envoyer `X-Client: mobile` depuis l’application (statistiques par canal).

```
POST /auth/code     { email }                              → 200 { message }
POST /auth/verify   { email, code, device_name? }          → 200 { token, user }
POST /auth/logout   (Bearer)                               → 200
GET  /me            (Bearer)                               → { user: { …, business } }
GET  /me/bookings   (Bearer, paginé)                       → { data: [Booking], links, meta }
GET  /me/credits    (Bearer)                               → { data: [Credit] }
```

## Catalogue et disponibilités

```
GET /config                                   marque, modes, pays, contact, moyens de paiement, version mini de l’app
GET /packages?mode=presentiel|distance        { data: [Package] }
GET /availability/month?month=2026-12         { month, label, previous, next, days: [{ date, status, available, total }] }
GET /availability/day?date=2026-12-01         { date, label, slots: [{ starts_at, local_start, local_end, available, reason, reason_label }] }
```

`mode` : `presentiel` (sur place) ou `distance` (en ligne).
`status` d’un jour : `available` · `full` · `closed`. `reason` d’un horaire : `taken`, `too_soon`, `closed`, `before_opening`, `beyond_horizon`.

## Inscription

```
POST /bookings
{
  "mode": "presentiel" | "distance",
  "starts_at": "2026-12-01T14:00:00Z",
  "package": "inscription-simple",   // ou "credit_id": 12 (crédits d’inscription, Bearer requis)
  "country": "TG",
  "products": "Précisions pour l’équipe : participants, besoins particuliers…",
  "notes": null,
  "contact":  { "name", "email", "phone" },          // pré-rempli si connecté
  "business": { "name", "activity", "address", "city", "public_phone", "whatsapp", "socials": { "facebook", "tiktok", "instagram" } },
  "consent_recording": true,
  "accept_terms": true
}
→ 201 { data: Booking }          place bloquée 10 min (status pending_payment) ou to_validate si crédit
→ 409 { message, code }          code = slot_taken | slot_too_soon | slot_closed | slot_not_a_slot | slot_busy
→ 422 { message, errors }        erreurs de validation en français, clés « business.name », etc.
```

`business` représente l’**église locale ou le groupe** du participant (nom, ministère / fonction, ville, téléphone).
Conserver `data.reference` et `data.access_key` sur l’appareil.

```
GET  /bookings/{ref}                          → { data: Booking }
POST /bookings/{ref}/cancel                   seulement avant paiement (libère la place)
GET  /bookings/{ref}/calendar.ics             fichier agenda
POST /bookings/{ref}/payments/manual          { method: tmoney|flooz, payer_phone, payer_reference } → status payment_submitted
POST /bookings/{ref}/payments/checkout        → { checkout_url }  (si agrégateur activé ; ouvrir dans un navigateur intégré)
POST /bookings/{ref}/connection-test          { camera, microphone, upload_mbps, download_mbps?, latency_ms?, device? } → { passed, advice }
POST /connection-test/upload                  corps binaire (~1 Mo) pour mesurer le débit montant
POST /events                                  { type, booking?, properties?, session? } → 204
```

### États d’une inscription (`status.value`)

`pending_payment` → `payment_submitted` → `to_validate` → `confirmed` → `ready` → `live` (en cours) → `completed`
et sorties : `expired` (délai de paiement dépassé), `cancelled`, `refused`.

### Objet Booking (extrait)

```json
{
  "reference": "SHL-7KQ2MX",
  "access_key": "…",
  "status": { "value": "pending_payment", "label": "En attente de paiement" },
  "mode": { "value": "presentiel", "label": "Sur place" },
  "starts_at": "2026-12-04T14:00:00Z",
  "local": { "timezone": "Africa/Lome", "date": "2026-12-04", "start": "14:00", "end": "15:30", "label": "Vendredi 4 décembre 2026 · 14h00 – 15h30" },
  "hold_seconds_left": 587,
  "needs_payment": true,
  "package": { "slug": "inscription-simple", "name": "Inscription simple", "price": 5000, "price_label": "5 000 FCFA" },
  "payment": { "status": { "value": "pending" }, "amount": 5000, "currency": "XOF", "checkout_available": false },
  "payment_instructions": { "account_name": "Association AGAPE", "numbers": { "tmoney": "+228…", "flooz": "+228…" }, "amount_label": "5 000 FCFA", "mention": "SHL-7KQ2MX" },
  "links": { "tracking": "https://…/inscription/SHL-7KQ2MX?cle=…", "calendar": "…", "connection_test": null }
}
```

## Règles de compatibilité

- Les champs existants de la v1 ne changent jamais de sens ; de nouveaux champs peuvent apparaître (l’application doit ignorer les inconnus).
- Toute rupture passe par `/api/v2`, la v1 restant active le temps de la mise à jour des applications.
- `GET /config` renvoie `app.min_version` : l’application invite à se mettre à jour si sa version est inférieure.
- Limites : 120 requêtes/min ; 10/min pour la création d’inscription et le paiement ; 5/min pour les codes de connexion.
