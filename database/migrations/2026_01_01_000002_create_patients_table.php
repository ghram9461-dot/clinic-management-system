<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('full_name', 160);
            $table->string('phone', 30);
            $table->date('birth_date');
            $table->string('gender', 10);
            $table->string('address', 255);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('phone');
            $table->index('full_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
