<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActoAdministrativosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acto_administrativos', function (Blueprint $table) {
            $table->bigIncrements('id_acto_administrativo');

            // TIPO DE ACTO ADMINISTRATIVO
            $table->unsignedSmallInteger('id_tipo_acto_administrativo');

            // DATOS DEL ACTO
            $table->string('numero_instrumento', 30);

            // OBJETO
            // PROMOCION / FELICITACIONES / ETC
            $table->string('motivo_instrumento', 100);

            // FECHA DEL ACTO
            $table->date('fecha_instrumento');

            // DETALLE / ARTICULOS RESOLUTIVOS
            $table->text('observacion')->nullable();

            // AUDITORIA
            $table->boolean('eliminado')->default(false);

            $table->integer('create_user_id')->nullable();
            $table->integer('update_user_id')->nullable();
            $table->integer('delete_user_id')->nullable();

            $table->timestamps();

            $table->timestamp('deleted_at')->nullable();

            // FK TIPO ACTO
            $table->foreign('id_tipo_acto_administrativo')
                ->references('id_tipo_acto_administrativo')
                ->on('tipo_acto_administrativos')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('acto_administrativos');
    }
}
