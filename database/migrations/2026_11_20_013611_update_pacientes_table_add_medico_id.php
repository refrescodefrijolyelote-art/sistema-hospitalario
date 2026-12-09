<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pacientes', 'area')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->dropColumn('area');
            });
        }

        Schema::table('pacientes', function (Blueprint $table) {
            $table->foreignId('medico_id')
                  ->nullable()
                  ->after('telefono')
                  ->constrained('medicos')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropForeign(['medico_id']);
            $table->dropColumn('medico_id');
            $table->string('area', 60)->nullable();
        });
    }
};
