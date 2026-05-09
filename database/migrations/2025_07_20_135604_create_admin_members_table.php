<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('s_adminpanel', function (Blueprint $table) {
        $table->id();
        $table->string('timeperiod')->nullable(); 

        $table->string('name1');
        $table->string('role1'); 
        $table->string('image1')->nullable(); 
        $table->string('facebook1')->nullable();
        $table->string('instagram1')->nullable();
        $table->string('linkedin1')->nullable();

        $table->string('name2');
        $table->string('role2'); 
        $table->string('image2')->nullable(); 
        $table->string('facebook2')->nullable();
        $table->string('instagram2')->nullable();
        $table->string('linkedin2')->nullable();

        $table->string('name3');
        $table->string('role3'); 
        $table->string('image3')->nullable(); 
        $table->string('facebook3')->nullable();
        $table->string('instagram3')->nullable();
        $table->string('linkedin3')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('s_adminpanel');
    }
};
