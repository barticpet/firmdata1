<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            
            // Câmpurile din fișierul dvs.
            $table->string('denumire');
            $table->string('cui')->unique();
            $table->string('cod_inmatriculare')->nullable();
            $table->string('stare')->nullable();
            $table->date('data_inmatriculare')->nullable();
            $table->string('euid')->nullable();
            $table->string('forma_juridica')->nullable();
            $table->string('adr_tara')->nullable();
            $table->string('adr_judet')->nullable();
            $table->string('adr_localitate')->nullable();
            $table->string('adr_den_strada')->nullable();
            $table->string('adr_nr_strada')->nullable();
            $table->string('adr_bloc')->nullable();
            $table->string('adr_scara')->nullable();
            $table->string('adr_etaj')->nullable();
            $table->string('adr_apartament')->nullable();
            $table->string('adr_cod_postal')->nullable();
            $table->string('adr_sector')->nullable();
            $table->text('adr_completare')->nullable();
            
            $table->timestamps();
            
            // Index pentru căutări rapide
            $table->index('cui');
            $table->index('denumire');
        });
    }

    public function down()
    {
        Schema::dropIfExists('companies');
    }
};