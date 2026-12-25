@props(['action', 'label', 'entity' => 'data'])

<div x-data="{ open: false }" @keydown.escape.window="open = false" class="inline-flex">
    <button
        type="button"
        @click="open = true"
        class="px-gutter-sm py-1.5 rounded bg-light-error-container text-light-on-error-container text-label-md hover:opacity-90 transition-opacity duration-150"
    >
        Hapus
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-black/40"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-delete-title-{{ md5($action) }}"
    >
        <form method="POST" action="{{ $action }}" class="w-full max-w-sm bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
            @csrf
            @method('DELETE')

            <div class="flex items-center gap-gutter-sm">
                <span class="w-10 h-10 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">delete</span>
                </span>
                <h3 id="confirm-delete-title-{{ md5($action) }}" class="text-title-md text-light-primary">Konfirmasi Hapus</h3>
            </div>

            <p class="text-body-md text-light-on-surface-variant">
                Yakin ingin menghapus {{ $entity }} <span class="font-semibold text-light-on-surface">{{ $label }}</span>? Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
                <button type="button" @click="open = false" class="px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface text-label-lg hover:bg-light-surface-container-low">
                    Batal
                </button>
                <button type="submit" class="px-gutter-md py-2 rounded bg-light-error text-light-on-error text-label-lg hover:opacity-90">
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
