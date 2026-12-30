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
    Schema::create('attendances', function (Blueprint $table) {
        $table->id('attd_ID');                                    // attd_ID
        $table->unsignedBigInteger('event_ID');
        $table->unsignedBigInteger('member_id');
        $table->date('attd_date');
        $table->enum('attd_status', ['present', 'absent', 'late', 'excused'])->default('present');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
