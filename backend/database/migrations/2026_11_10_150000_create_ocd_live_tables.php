<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('activity');
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country', 8)->default('TG');
            $table->string('public_phone', 32);
            $table->string('whatsapp', 32)->nullable();
            $table->json('socials')->nullable();
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sessions_count')->default(1);
            $table->unsignedInteger('price');
            $table->string('currency', 3)->default('XOF');
            $table->unsignedSmallInteger('validity_days')->nullable();
            $table->json('modes');
            $table->json('features')->nullable();
            $table->boolean('includes_announcement')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->smallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('studio_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('weekday'); // 1 = lundi … 7 = dimanche (ISO-8601)
            $table->string('start_time', 5);         // HH:MM, heure du studio
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['weekday', 'start_time']);
        });

        Schema::create('blackouts', function (Blueprint $table) {
            $table->id();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique(); // sert aussi d'identifiant de transaction côté agrégateur
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('business_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('amount');
            $table->string('currency', 3)->default('XOF');
            $table->string('provider', 20);            // manual | cinetpay | …
            $table->string('method', 20)->nullable();  // tmoney | flooz | card
            $table->string('status', 20)->default('pending')->index();
            $table->string('provider_reference')->nullable();
            $table->string('payer_phone', 32)->nullable();
            $table->string('payer_reference', 80)->nullable(); // référence saisie par le client (mode manuel)
            $table->text('checkout_url')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'provider_reference']);
            // Une même référence Mobile Money ne peut pas payer deux réservations.
            $table->unique(['provider', 'payer_reference']);
        });

        Schema::create('credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('business_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            // unique : un paiement ne crédite qu'une seule fois (idempotence).
            $table->foreignId('payment_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('sessions_total');
            $table->unsignedSmallInteger('sessions_used')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 16)->unique();
            $table->string('access_key', 64);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->foreignId('credit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('mode', 12);
            $table->string('country', 8);
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->dateTime('blocked_until'); // fin + tampon de mise en place
            $table->string('status', 20)->index();
            // Verrou de créneau : non nul tant que la réservation occupe le studio.
            // L'index unique garantit « zéro double réservation » sur tous les SGBD.
            $table->string('slot_lock', 40)->nullable()->unique();
            $table->dateTime('hold_expires_at')->nullable()->index();
            $table->text('products');
            $table->text('notes')->nullable();
            $table->timestamp('consent_recording_at')->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->json('connection_test')->nullable();
            $table->timestamp('connection_tested_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->text('refusal_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->json('reminders_sent')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('source', 10)->default('web'); // web | mobile | admin
            $table->timestamps();
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 20);
            $table->string('event_key', 120);
            $table->json('payload');
            $table->string('result', 40)->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'event_key']);
        });

        // Journal comportemental (section 6 du cadrage) : à remplir dès le premier jour.
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('session_id', 100)->nullable();
            $table->string('type', 40)->index();
            $table->nullableMorphs('subject');
            $table->json('properties')->nullable();
            $table->string('channel', 10)->default('web');
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('login_codes', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('code_hash');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // PostgreSQL (recommandé en production) : la base refuse elle-même deux
        // occupations du studio qui se chevauchent, même en cas de replanification manuelle.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
            DB::statement(
                'ALTER TABLE bookings ADD CONSTRAINT bookings_no_overlap '
                .'EXCLUDE USING gist (tsrange(starts_at, blocked_until) WITH &&) '
                .'WHERE (slot_lock IS NOT NULL)'
            );
        }
    }

    public function down(): void
    {
        foreach ([
            'notifications', 'contact_messages', 'login_codes', 'events', 'webhook_events',
            'bookings', 'credits', 'payments', 'blackouts', 'studio_slots', 'packages', 'businesses',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
