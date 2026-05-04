<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forum_threads', function (Blueprint $table): void {
            $table->string('category')->default('umum')->after('body');
            $table->foreignId('best_answer_comment_id')->nullable()->after('reply_count')->constrained('forum_comments')->nullOnDelete();
        });

        Schema::table('forum_comments', function (Blueprint $table): void {
            $table->unsignedInteger('upvotes_count')->default(0)->after('body');
        });

        Schema::create('forum_comment_votes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('forum_comment_id')->constrained('forum_comments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['forum_comment_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_comment_votes');

        Schema::table('forum_comments', function (Blueprint $table): void {
            $table->dropColumn('upvotes_count');
        });

        Schema::table('forum_threads', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('best_answer_comment_id');
            $table->dropColumn('category');
        });
    }
};
