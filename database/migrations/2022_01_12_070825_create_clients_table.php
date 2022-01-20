<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('client_name')->index();
            $table->string('client_name_slug');
            $table->string('client_email')->index();
            $table->string('client_mobile')->unique()->index();
            $table->string('client_join_date')->nullable();
            $table->string('client_district')->nullable();
            $table->string('client_address')->nullable();
            $table->string('client_post_code')->nullable();
            $table->string('client_nid')->nullable();
            $table->string('client_zone')->nullable();
            $table->foreign('client_zone')->nullable();
            $table->string('client_profile_image')->nullable();
            $table->integer('client_total_participate')->default(0);
            $table->integer('client_total_success_participate')->nullable();
            $table->float('client_total_earn')->default(0);
            $table->float('client_total_paid')->default(0);
            $table->string('client_status')->default(0);
            $table->string('client_created_by')->nullable();
            $table->string('client_updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clients');
    }
}
