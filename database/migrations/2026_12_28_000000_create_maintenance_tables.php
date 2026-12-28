<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $categories = ['home', 'car', 'appliances', 'garden', 'other'];
        $intervals = ['days', 'weeks', 'months'];

        Schema::create('households', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('invite_code', 12)->unique();
            $t->string('timezone')->default('Africa/Tripoli');
            $t->timestamps();
        });

        // Members are Laravel's users
        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('household_id')->nullable()->constrained();
        });

        Schema::create('tasks', function (Blueprint $t) use ($categories, $intervals) {
            $t->id();
            $t->foreignId('household_id')->constrained();
            $t->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('name');
            $t->enum('category', $categories);
            $t->unsignedInteger('interval_value');
            $t->enum('interval_type', $intervals);
            $t->date('last_done_date');
            $t->date('next_due_date');
            $t->timestamps();
            $t->softDeletes();
            $t->index(['household_id', 'next_due_date']);
        });

        Schema::create('completion_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('task_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->date('done_on');
            $t->decimal('cost', 10, 2)->nullable();
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('reminder_preferences', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->enum('method', ['email', 'browser'])->default('browser');
            $t->unsignedInteger('lead_days')->default(7);
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('task_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->date('due_date');
            $t->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $t->timestamps();
            $t->unique(['task_id', 'user_id', 'due_date']);
        });

        Schema::create('starter_templates', function (Blueprint $t) use ($categories, $intervals) {
            $t->id();
            $t->string('name');
            $t->enum('category', $categories);
            $t->unsignedInteger('interval_value');
            $t->enum('interval_type', $intervals);
        });
    }

    public function down(): void
    {
        foreach (['starter_templates', 'notifications', 'reminder_preferences', 'completion_entries', 'tasks'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropConstrainedForeignId('household_id'));
        Schema::dropIfExists('households');
    }
};
