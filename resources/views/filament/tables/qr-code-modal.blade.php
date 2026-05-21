<div
    class="flex flex-col items-center gap-6 p-2"
    x-data="{ copied: false }"
>
    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
        <img src="{{ $qrSvg }}" width="200" height="200" alt="QR Code" />
    </div>

    <div class="w-full">
        <p class="mb-1 text-xs font-medium text-gray-500 dark:text-gray-400">Menu URL</p>
        <div class="flex items-center gap-2">
            <input
                type="text"
                readonly
                value="{{ $menuUrl }}"
                class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200"
            >
            <button
                type="button"
                x-on:click="
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText('{{ $menuUrl }}');
                    } else {
                        $el.closest('div').querySelector('input').select();
                        document.execCommand('copy');
                    }
                    copied = true;
                    setTimeout(() => copied = false, 2000);
                "
                class="shrink-0 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
            >
                <span x-show="!copied">Copy</span>
                <span x-show="copied" class="text-green-600 dark:text-green-400">Copied!</span>
            </button>
        </div>
    </div>
</div>
