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
    Schema::create('filiais', function (Blueprint $table) {
        $table->id();
        $table->string('filial', 30);
        $table->timestamps();
    });

    Schema::create('produtos_filiais', function (Blueprint $table) {
        $table->id();

        $table->foreignId('filial_id')->constrained('filiais');
        $table->foreignId('produto_id')->constrained('produtos');

        $table->decimal('preco_venda', 10, 2);
        $table->integer('estoque_minimo');
        $table->integer('estoque_maximo');

        $table->timestamps();
    });

    Schema::table('produtos', function (Blueprint $table) {
        $table->dropColumn(['preco_venda', 'estoque_minimo', 'estoque_maximo']);
    });
}

public function down(): void
{
    Schema::table('produtos', function (Blueprint $table) {
        $table->decimal('preco_venda', 10, 2);
        $table->integer('estoque_minimo');
        $table->integer('estoque_maximo');
    });

    Schema::dropIfExists('produtos_filiais');
    Schema::dropIfExists('filiais');
}
};
