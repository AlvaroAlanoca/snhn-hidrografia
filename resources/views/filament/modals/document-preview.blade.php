@php
    $previewUrl = route('snhn.documents.preview', $record);
    $downloadUrl = route('snhn.documents.download', $record);
@endphp

<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-gray-600 dark:text-gray-300">
        <div>
            <span class="font-semibold">Código:</span> {{ $record->codigo }} |
            <span class="font-semibold">Cuenca:</span> {{ $record->cuenca }} |
            <span class="font-semibold">Tamaño:</span> {{ number_format($record->file_size / 1024, 1) }} KB
        </div>
        <div class="flex gap-3">
            <a href="{{ $previewUrl }}" target="_blank" class="text-primary-600 hover:underline font-medium">
                Abrir en nueva pestaña
            </a>
            <a href="{{ $downloadUrl }}" class="text-primary-600 hover:underline font-medium">
                Descargar archivo
            </a>
        </div>
    </div>

    @if ($record->isPdf())
        <iframe
            src="{{ $previewUrl }}#toolbar=1&navpanes=0"
            class="w-full h-[75vh] rounded-lg border border-gray-300 dark:border-gray-700"
            title="Visor PDF - {{ $record->titulo }}"
        ></iframe>
    @elseif ($record->isImage())
        <div class="flex justify-center bg-gray-100 dark:bg-gray-900 p-4 rounded-lg border border-gray-300 dark:border-gray-700">
            <img
                src="{{ $previewUrl }}"
                alt="{{ $record->titulo }}"
                class="max-h-[75vh] w-auto object-contain rounded shadow"
            />
        </div>
    @else
        <p class="text-sm text-danger-600">
            Formato no compatible con vista previa integrada. Usa el enlace de descarga.
        </p>
    @endif
</div>