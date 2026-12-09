@props([
    'id' => 'app-modal',
    'maxWidth' => 'max-w-xl',
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
    <div class="bg-surface border border-subtle rounded-2xl shadow-2xl w-full {{ $maxWidth }} max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-subtle flex items-center justify-between shrink-0">
            <h3 data-modal-title class="font-bold text-base">{{ $title ?? 'Dialog' }}</h3>
            <button type="button" onclick="window.PlayRentModal.close('{{ $id }}')" class="p-1.5 rounded-lg hover:bg-elevated text-secondary">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div data-modal-body class="p-5 overflow-y-auto text-sm space-y-4">
            {{ $slot }}
        </div>
        @isset($footer)
            <div data-modal-footer class="px-5 py-3.5 border-t border-subtle bg-elevated/50 flex items-center justify-end gap-2 shrink-0">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
