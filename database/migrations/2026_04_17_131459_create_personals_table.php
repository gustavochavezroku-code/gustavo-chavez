<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Filament\Forms\Components\DatePicker;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('personals', function (Blueprint $table) {
            $table->id();
            $table->string('elegible');
            $table->string('apellidos');
            $table->string('cedula');
            $table->string('telefono');
            $table->string('celular');
      
            $table->string('email')->unique();
            $table->string('lugarnac');
            $table->date('fechanac');
            $table->string('estado_civil');
            $table->string('colegiatura');
            $table->string('exequatur');
            $table->string('firma');
            $table->string('foto')->nullable();
            $table->string('titulogrado',50);
            $table->string('carpeta',30);
          
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personals');
    }
};
