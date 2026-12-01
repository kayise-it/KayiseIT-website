<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Staff sales moved to Kit Accounting (Sales CRM). Drop Website SoT table.
     */
    public function up(): void
    {
        Schema::dropIfExists('staff_sales');
    }

    public function down(): void
    {
        // Intentionally empty — restore from Kit import / backup if needed.
    }
};
