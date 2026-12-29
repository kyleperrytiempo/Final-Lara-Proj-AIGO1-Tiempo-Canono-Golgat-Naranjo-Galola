<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->bigIncrements('attd_ID');
            $table->unsignedBigInteger('member_ID');
            $table->unsignedBigInteger('event_ID');
            $table->date('attd_date');
            $table->string('attd_status');
            $table->timestamps();

            $table->foreign('member_ID')
                ->references('member_ID')
                ->on('members')
                ->cascadeOnDelete();

            $table->foreign('event_ID')
                ->references('event_ID')
                ->on('events')
                ->cascadeOnDelete();

            $table->unique(['member_ID', 'event_ID'], 'attendances_member_event_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
