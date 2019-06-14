<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersConditionalDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_conditional_data', function (Blueprint $table) {
        $table->integer('id', true);
        $table->integer('user_id')->unsigned()->index('user_id');
        $table->integer('offer_id')->index('offer_id');
        $table->string('signature', 191);
        $table->string('ip', 191);
        $table->timestamps();
        $table->softDeletes();
        });
        //
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::drop('users_conditional_data');
    }
}
