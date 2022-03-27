<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsInUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('designation')->nullable()->after('login_status');
            $table->string('company')->nullable()->after('designation');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('client_designation')->nullable()->after('client_status');
            $table->string('client_company')->nullable()->after('client_designation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
    }
}
