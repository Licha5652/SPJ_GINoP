<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamiliarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('familiars', function (Blueprint $table) {
            $table->bigIncrements('id_familiar');
            $table->unsignedBigInteger('id_personal');
            $table->string('dni', 10);
            $table->string('apellido', 30);
            $table->string('nombre', 100);
            //se elimina el campo parentesco, pasa a la tabla personal_familiars, 18-05-26
            //$table->string('parentesco', 30);

            $table->foreign('id_personal')
                ->references('id_personal')
                ->on('personals')
                ->onDelete('cascade')
                ->onUpdate('cascade');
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
        Schema::dropIfExists('familiars');
    }
}
