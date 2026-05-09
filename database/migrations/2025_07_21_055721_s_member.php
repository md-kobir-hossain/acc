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
    Schema::table('s_member', function (Blueprint $table) {
        $table->string('name')->nullable()->change();
        $table->string('role')->nullable()->change();
        $table->string('image')->nullable()->change();
        $table->string('facebook')->nullable()->change();
        $table->string('instagram')->nullable()->change();
        $table->string('linkedin')->nullable()->change();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('s_member');
    }
};
