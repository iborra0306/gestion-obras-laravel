<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * La migración original de partes_especialista solo admitía 'pendiente' en estado_pago,
 * así que un parte nunca podía marcarse como pagado (igual que en partes_proveedor).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partes_especialista', function (Blueprint $table) {
            $table->enum('estado_pago', ['pendiente', 'pagado'])->default('pendiente')->change();
        });
    }

    public function down(): void
    {
        Schema::table('partes_especialista', function (Blueprint $table) {
            $table->enum('estado_pago', ['pendiente'])->default('pendiente')->change();
        });
    }
};
