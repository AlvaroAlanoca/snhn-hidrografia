<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hydrographic_documents', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('titulo', 255);
            $table->enum('tipo_documento', [
                'carta_nautica',
                'mapa_batimetrico',
                'boletin_hidrografico',
                'informe_tecnico',
                'fotografia_aerea',
            ])->index();
            $table->string('cuenca', 120)->index();
            $table->date('fecha_emision')->index();
            $table->text('descripcion')->nullable();

            // Metadatos del archivo almacenado
            $table->string('file_path');
            $table->string('file_original_name')->nullable();
            $table->string('mime_type', 100)->index();
            $table->unsignedBigInteger('file_size')->default(0);

            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            // Índice compuesto y FULLTEXT para búsquedas rápidas en MySQL
            $table->fullText(['codigo', 'titulo', 'cuenca', 'descripcion'], 'idx_snhn_doc_search');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hydrographic_documents');
    }
};