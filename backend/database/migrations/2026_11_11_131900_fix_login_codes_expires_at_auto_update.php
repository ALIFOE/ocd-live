<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sur MySQL / MariaDB réglés avec explicit_defaults_for_timestamp = 0 (MariaDB 10.4 de XAMPP,
 * beaucoup d'hébergements mutualisés), la première colonne TIMESTAMP NOT NULL d'une table reçoit
 * « ON UPDATE CURRENT_TIMESTAMP ». Pour login_codes.expires_at, la moindre mise à jour
 * (essai erroné, consommation) repoussait l'expiration à « maintenant » : le bon code était alors refusé.
 * Une colonne DATETIME n'a jamais ce comportement.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! $this->isMySqlFamily()) {
            return;
        }

        Schema::table('login_codes', function (Blueprint $table) {
            $table->dateTime('expires_at')->change();
        });
    }

    public function down(): void
    {
        if (! $this->isMySqlFamily()) {
            return;
        }

        Schema::table('login_codes', function (Blueprint $table) {
            $table->timestamp('expires_at')->change();
        });
    }

    private function isMySqlFamily(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }
};
