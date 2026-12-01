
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
        Schema::table('salary_processings', function (Blueprint $table) {

            $table->decimal('leave_days', 8, 2)
                ->default(0)
                ->after('absent_days');

            $table->decimal('total_hours', 10, 2)
                ->default(0)
                ->after('paid_days');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_processings', function (Blueprint $table) {

            $table->dropColumn([
                'leave_days',
                'total_hours',
            ]);

        });
    }
};
