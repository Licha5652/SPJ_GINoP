<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personals', function (Blueprint $table) {
             $table->bigIncrements('id_personal');
            $table->string('dni', 10)->unique();
            $table->string('apellido', 30);
            $table->string('nombre', 100);
            $table->date('fecha_nac');
            $table->string('domicilio', 200);
            $table->string('estado_civil', 30)->nullable();
            $table->string('grupo_san', 10)->nullable();
            $table->string('profesion', 30)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('correo', 100)->nullable();
            $table->string('foto', 200)->nullable();
            //
            $table->boolean('eliminado')->default(false);
            $table->integer('create_user_id')->nullable();
            $table->integer('update_user_id')->nullable();            
            $table->integer('delete_user_id')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personals');
    }
}
