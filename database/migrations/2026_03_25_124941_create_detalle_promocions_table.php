<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetallePromocionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detalle_promocions', function (Blueprint $table) {
            $table->unsignedBigInteger('id_acto_administrativo')->primary();
            $table->unsignedSmallInteger('id_grado');
            $table->date('fecha_vigencia');
            $table->foreign('id_acto_administrativo')
                ->references('id_acto_administrativo')
                ->on('acto_administrativos')
                ->onDelete('cascade')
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
        Schema::dropIfExists('detalle_promocions');
    }
}
