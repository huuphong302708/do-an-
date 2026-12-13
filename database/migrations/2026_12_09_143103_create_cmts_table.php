<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cmts', function (Blueprint $table) {
            $table->id();
            $table->text('cmt');
            $table->integer('id_user');
            $table->integer('id_blog');
            $table->string('avatar_user')->nullable();
            $table->string('name_user');
            $table->integer('level')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cmts');
    }
};
