<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // RELACIÓN CON PERSONAL
            $table->unsignedBigInteger('id_personal')->nullable();

            // AUTENTICACIÓN
            $table->string('username', 30)->unique();
            $table->string('password');

            // ESTADO
            $table->boolean('activo')->default(true);

            // LARAVEL
            $table->rememberToken();

            // FK
            $table->foreign('id_personal')
                ->references('id_personal')
                ->on('personals')
                ->onDelete('set null')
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
        Schema::dropIfExists('users');
    }
}
