<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubescalafonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subescalafons', function (Blueprint $table) {
            $table->smallIncrements('id_subescalafon');
            $table->string('subescalafon', 30);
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
        Schema::dropIfExists('subescalafons');
    }
}
