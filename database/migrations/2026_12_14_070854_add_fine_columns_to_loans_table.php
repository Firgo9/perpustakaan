<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('loans', 'loan_date')) {
                $table->dateTime('loan_date')->nullable();
            }

            if (!Schema::hasColumn('loans', 'due_date')) {
                $table->dateTime('due_date')->nullable();
            }

            if (!Schema::hasColumn('loans', 'returned_at')) {
                $table->dateTime('returned_at')->nullable();
            }

            if (!Schema::hasColumn('loans', 'status')) {
                $table->string('status', 30)->default('borrowed');
            }

            if (!Schema::hasColumn('loans', 'late_days')) {
                $table->unsignedInteger('late_days')->default(0);
            }

            if (!Schema::hasColumn('loans', 'fine_amount')) {
                $table->unsignedInteger('fine_amount')->default(0);
            }

            if (!Schema::hasColumn('loans', 'fine_status')) {
                $table->string('fine_status', 20)->default('none');
            }

            if (!Schema::hasColumn('loans', 'fine_note')) {
                $table->text('fine_note')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasColumn('loans', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            $columns = [
                'loan_date',
                'due_date',
                'returned_at',
                'status',
                'late_days',
                'fine_amount',
                'fine_status',
                'fine_note',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('loans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};