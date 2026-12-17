<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_defaults', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('pay_day')->default(25);
            $table->decimal('hours_per_week', 4, 1)->default(40);
            $table->string('work_hours');
            $table->string('work_location');
            $table->unsignedTinyInteger('annual_leave_days')->default(15);
            $table->unsignedTinyInteger('probation_months')->default(3);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_defaults');
    }
};
