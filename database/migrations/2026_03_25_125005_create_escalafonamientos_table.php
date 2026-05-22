<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEscalafonamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('escalafonamientos', function (Blueprint $table) {
            $table->bigIncrements('id_escalafonamiento');
            $table->unsignedBigInteger('id_personal');
            $table->unsignedSmallInteger('id_escalafon');
            $table->unsignedSmallInteger('id_subescalafon');
            $table->unsignedSmallInteger('id_sit_revista');
            $table->unsignedSmallInteger('id_grado');
            $table->date('fecha_vigencia_desde');
            $table->date('fecha_vigencia_hasta')->nullable();
            $table->foreign('id_personal')
                ->references('id_personal')
                ->on('personals')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_escalafon')
                ->references('id_escalafon')
                ->on('escalafons')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('id_subescalafon')
                ->references('id_subescalafon')
                ->on('subescalafons')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('id_sit_revista')
                ->references('id_sit_revista')
                ->on('situacion_revistas')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('id_grado')
                ->references('id_grado')
                ->on('grados')
                ->onDelete('restrict')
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
        Schema::dropIfExists('escalafonamientos');
    }
}
