<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id('evaluation_ID');
            $table->foreignId('event_ID')->constrained('events', 'event_ID')->cascadeOnDelete();
            $table->string('respondent_name', 150);
            for ($i = 1; $i <= 12; $i++) {
                $table->unsignedTinyInteger("q{$i}");
            }
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
