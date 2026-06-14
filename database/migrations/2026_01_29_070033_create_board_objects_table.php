<?php

use App\Models\Board;
use App\Models\User;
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
        Schema::create('board_objects', function (Blueprint $table) {
            $table->id();
            $table->string('client')->nullable();
            $table->foreignIdFor(Board::class)->constrained('boards')->cascadeOnDelete();
            $table->enum('type', ['text','image','rect','circle','line','pencil']);
            $table->json('path')->nullable();
            $table->string('color')->nullable();
            $table->float('stroke_width')->nullable();
            $table->float('x');
            $table->float('y');
            $table->float('width');
            $table->float('height');
            $table->float('rotation');
            $table->text('text')->nullable();
            $table->string('image_url')->nullable();
            $table->foreignIdFor(User::class)->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('board_objects');
    }
};
