<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('topic', 100)->nullable()->after('slug')->index();
            $table->string('mode', 20)->default('practice')->after('topic')->index(); // practice | ranked
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->string('mode', 20)->default('practice')->after('quiz_id')->index(); // practice | ranked
        });
    }

    public function down(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex(['mode']);
            $table->dropColumn('mode');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex(['topic']);
            $table->dropIndex(['mode']);
            $table->dropColumn(['topic', 'mode']);
        });
    }
};
