<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRentSignauresTable extends Migration {

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        //
        Schema::table('rent_signatures', function (Blueprint $table) {
         $table->smallInteger('signature_type')->nullable()->change();
         $table->string('signature', 255)->after('signature_type');
         $table->string('fullname', 255)->after('signature');

        $table->smallInteger('type')->comment('1 => \'buyer\', 2 => \'seller\', 3 => \'cobuyer\', 4 => \'coseller\'')->after('fullname');
        $table->smallInteger('affix_status')->comment('0 => \'signature not done\', 1 => \'signature done\'')->after('type');
        $table->integer('state_id')->nullable()->after('affix_status');
        $table->string('county', 191)->nullable()->after('state_id');
        $table->string('city', 191)->nullable()->after('county');
        $table->integer('zip_code')->nullable()->after('city');
        $table->bigInteger('phone_no')->nullable()->after('zip_code');
        $table->string('address', 191)->nullable()->after('phone_no');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        //
        Schema::table('rent_signatures', function (Blueprint $table) {
        $table->smallInteger('signature_type')->change();
//        $table->dropColumn('signature');
        $table->dropColumn('fullname');
        $table->dropColumn('type');
        $table->dropColumn('affix_status');
        $table->dropColumn('county');
        $table->dropColumn('state_id');
        $table->dropColumn('zip_code');
        $table->dropColumn('city');
        $table->dropColumn('phone_no');
        $table->dropColumn('address');
    });
    }

}
