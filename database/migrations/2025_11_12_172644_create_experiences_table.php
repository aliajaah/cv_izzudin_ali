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
    Schema::create('experiences', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('title', 150);
        $table->string('organization', 150)->nullable();
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->year('start_year')->nullable();
        $table->year('end_year')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });
}
};
