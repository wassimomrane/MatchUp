<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * RG-01 : un créneau ne peut être réservé qu'une fois par date, mais seulement
 * parmi les réservations actives. L'ancien index unique incluait les réservations
 * annulées, ce qui empêchait de réserver de nouveau un créneau libéré.
 */
return new class extends Migration
{
    private const INDEX = 'bookings_active_slot_unique';

    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Index simple pour les recherches de disponibilité (et pour les clés étrangères MySQL).
            $table->index(['field_id', 'timeslot_id', 'booking_date'], 'bookings_slot_lookup_index');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['field_id', 'timeslot_id', 'booking_date']);
        });

        // Index unique partiel (PostgreSQL et SQLite). MySQL ne les prend pas en charge :
        // l'unicité y repose alors sur la vérification transactionnelle du contrôleur.
        if (in_array(DB::getDriverName(), ['pgsql', 'sqlite'], true)) {
            DB::statement(
                'CREATE UNIQUE INDEX '.self::INDEX.' ON bookings (field_id, timeslot_id, booking_date) '
                ."WHERE status IN ('pending', 'confirmed')"
            );
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['pgsql', 'sqlite'], true)) {
            DB::statement('DROP INDEX IF EXISTS '.self::INDEX);
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->unique(['field_id', 'timeslot_id', 'booking_date']);
            $table->dropIndex('bookings_slot_lookup_index');
        });
    }
};
