<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(){
    Schema::create('pelajars', function (Blueprint $table) {
        $table->id();                          // ID auto increment
        $table->string('nama');                // Nama pelajar
        $table->string('no_matrik')->unique(); // No matrik pelajar
        $table->decimal('cgpa', 3, 2);         // Contoh 3.75
        $table->timestamps();                  // created_at & updated_at
    });
}
public function down()
{
    Schema::dropIfExists('pelajars');
}};
