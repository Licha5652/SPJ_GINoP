<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamiliarPersonalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('familiar_personal', function (Blueprint $table) {
            $table->bigIncrements('id_familiar_personal');

            $table->unsignedBigInteger('id_personal');
            $table->unsignedBigInteger('id_familiar');

            $table->string('parentesco', 30);

            $table->boolean('eliminado')->default(false);
            $table->integer('create_user_id')->nullable();
            $table->integer('update_user_id')->nullable();
            $table->integer('delete_user_id')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();

            $table->foreign('id_personal')
                ->references('id_personal')
                ->on('personals')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_familiar')
                ->references('id_familiar')
                ->on('familiars')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('familiar_personal');
    }
}
