<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panneType', function (Blueprint $table) {
            $table->id(); // id auto-increment
            $table->string('nom');
            $table->integer('duree');
            $table->decimal('prix', 10, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panneType');
    }
};
