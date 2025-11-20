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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name', 100);
        $table->string('email', 100)->nullable();
        $table->string('phone', 20)->nullable();
        $table->text('address')->nullable();
        $table->date('birth_date')->nullable();
        $table->text('about')->nullable();
        $table->string('photo', 255)->nullable(); // path: uploads/profile/...
        $table->timestamps();
    });
}
};
