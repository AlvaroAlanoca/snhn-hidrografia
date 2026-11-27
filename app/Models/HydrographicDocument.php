<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HydrographicDocument extends Model
{
    protected $fillable = [
        'codigo',
        'titulo',
        'tipo_documento',
        'cuenca',
        'fecha_emision',
        'descripcion',
        'file_path',
        'file_original_name',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
        ];
    }

protected static function booted(): void
    {
        static::saving(function (self $document): void {
            if (! $document->uploaded_by && Auth::check()) {
                $document->uploaded_by = Auth::id();
            }

            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('local');

            if ($document->isDirty('file_path') && $document->file_path && $disk->exists($document->file_path)) {
                $document->mime_type = $disk->mimeType($document->file_path) ?: 'application/octet-stream';
                $document->file_size = $disk->size($document->file_path);
            }
        });

        static::deleting(function (self $document): void {
            if ($document->file_path && Storage::disk('local')->exists($document->file_path)) {
                Storage::disk('local')->delete($document->file_path);
            }
        });
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }
}