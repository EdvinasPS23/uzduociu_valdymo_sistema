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
        Schema::table('tasks', function (Blueprint $table) {

            // statusas: todo | doing | done
            $table->string('status')->default('todo')->change();

            // terminas
            $table->date('due_date')->nullable()->after('assignee_id');

            // prioritetas: 1-low, 2-medium, 3-high, 4-urgent
            $table->unsignedTinyInteger('priority')->default(2)->after('due_date');

            // kada užduotis užbaigta
            $table->timestamp('completed_at')->nullable()->after('priority');

            // soft delete (Asana style archyvavimas)
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->dropColumn([
                'due_date',
                'priority',
                'completed_at',
                'deleted_at',
            ]);

        });
    }
};
