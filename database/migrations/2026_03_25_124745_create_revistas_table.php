<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRevistasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('revistas', function (Blueprint $table) {
            $table->bigIncrements('id_revista');
            $table->unsignedBigInteger('id_personal')->unique();
            $table->string('legajo', 30)->unique();
            $table->string('credencial', 10);
            $table->date('fecha_ingreso');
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
        Schema::dropIfExists('revistas');
    }
}
