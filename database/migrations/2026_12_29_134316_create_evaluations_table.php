<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->bigIncrements('eval_ID');
            $table->unsignedBigInteger('member_ID');
            $table->unsignedBigInteger('event_ID');
            $table->unsignedTinyInteger('rating');
            $table->date('eval_date');
            $table->timestamps();

            $table->foreign('member_ID')
                ->references('member_ID')
                ->on('members')
                ->cascadeOnDelete();

            $table->foreign('event_ID')
                ->references('event_ID')
                ->on('events')
                ->cascadeOnDelete();

            $table->unique(['member_ID', 'event_ID'], 'evaluations_member_event_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
