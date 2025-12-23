<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlteringOfficeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offices', function (Blueprint $table) {
            $table->string('department_id')->after('title');
            $table->string('section_id')->after('department_id');
            $table->string('address')->nullable()->after('section_id');
            $table->string('city')->after('address');
            $table->string('district')->after('city');
            $table->string('state')->after('district');
            $table->string('status')->after('state');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offices', function (Blueprint $table) {
            $table->dropColumn(['department_id', 'section_id','address','city','district','state','status']);
        });
    }
}
