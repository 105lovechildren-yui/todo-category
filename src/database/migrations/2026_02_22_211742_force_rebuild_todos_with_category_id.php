<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ForceRebuildTodosWithCategoryId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('todos_rebuild_tmp')) {
            Schema::drop('todos_rebuild_tmp');
        }

        Schema::create('todos_rebuild_tmp', function (Blueprint $table) {
            $table->id();
            $table->string('content');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->timestamps();
        });

        DB::table('todos_rebuild_tmp')->insertUsing(
            ['id', 'content', 'category_id', 'created_at', 'updated_at'],
            DB::table('todos')->select('id', 'content', DB::raw('NULL as category_id'), 'created_at', 'updated_at')
        );

        Schema::drop('todos');
        Schema::rename('todos_rebuild_tmp', 'todos');

        Schema::table('todos', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('todos_rebuild_tmp')) {
            Schema::drop('todos_rebuild_tmp');
        }
    }
}
