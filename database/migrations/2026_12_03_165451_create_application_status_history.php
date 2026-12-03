
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_status_history', function (Blueprint $table) {
            $table->id();

            $table->integer('application_id');
            $table->integer('status_id');

            $table->dateTime('created_at')->useCurrent();

            $table->foreign('application_id')
                ->references('id')
                ->on('applications')
                ->cascadeOnDelete();

            $table->foreign('status_id')
                ->references('id')
                ->on('statuses');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_status_history');
    }
};
