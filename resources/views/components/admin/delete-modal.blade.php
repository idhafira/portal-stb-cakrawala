{{--
    Modal konfirmasi hapus.
    Dirender di dalam elemen induk dengan state Alpine:
    deleteOpen (bool), deleteName (string), deleteAction (string URL).
--}}
<div x-show="deleteOpen"
     x-cloak
     x-transition.opacity
     class="fixed inset-0 z-[70] flex items-end justify-center p-4 sm:items-center"
     role="dialog"
     aria-modal="true"
     aria-labelledby="delete-modal-title">
    <div class="absolute inset-0 bg-navy-950/60" x-on:click="deleteOpen = false" aria-hidden="true"></div>

    <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600" aria-hidden="true">
                <x-icon name="exclamation-triangle" class="h-5 w-5" />
            </span>
            <div class="min-w-0">
                <h2 id="delete-modal-title" class="text-base font-extrabold text-navy-900">Hapus data ini?</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    <span class="font-semibold text-slate-900" x-text="deleteName"></span>
                    akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
            <button type="button"
                    x-on:click="deleteOpen = false"
                    class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-navy-900 shadow-sm transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                Batal
            </button>

            <form method="POST" :action="deleteAction" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-2 sm:w-auto">
                    <x-icon name="trash" class="h-4 w-4" />
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>
