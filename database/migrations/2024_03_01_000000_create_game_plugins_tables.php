<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('game_plugins', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('version')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('download_url');
            $table->string('decompress_type')->default('none'); // none|zip
            $table->string('install_path');
            $table->boolean('delete_all')->default(false);
            $table->timestamps();

            $table->index('name');
            $table->index('category');
        });

        Schema::create('game_plugin_egg', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('game_plugin_id')->unsigned();
            $table->integer('egg_id')->unsigned();

            $table->unique(['game_plugin_id', 'egg_id']);
            $table->index('egg_id');
            $table->foreign('game_plugin_id')->references('id')->on('game_plugins')->onDelete('cascade');
            $table->foreign('egg_id')->references('id')->on('eggs')->onDelete('cascade');
        });

        Schema::create('game_plugin_installed', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('game_plugin_id')->unsigned();
            $table->integer('server_id')->unsigned();
            $table->timestamps();

            $table->unique(['game_plugin_id', 'server_id']);
            $table->index('server_id');
            $table->foreign('game_plugin_id')->references('id')->on('game_plugins')->onDelete('cascade');
            $table->foreign('server_id')->references('id')->on('servers')->onDelete('cascade');
        });

        Schema::create('game_plugin_delete_paths', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('game_plugin_id')->unsigned();
            $table->string('path');
            $table->timestamps();

            $table->index('game_plugin_id');
            $table->foreign('game_plugin_id')->references('id')->on('game_plugins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_plugin_installed');
        Schema::dropIfExists('game_plugin_delete_paths');
        Schema::dropIfExists('game_plugin_egg');
        Schema::dropIfExists('game_plugins');
    }
};
