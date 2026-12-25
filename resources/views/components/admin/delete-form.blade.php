@props(['action', 'message' => 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.', 'label' => 'Hapus'])

{{-- Tombol hapus dengan konfirmasi sebelum mengirim permintaan DELETE. --}}
<form
    method="POST"
    action="{{ $action }}"
    data-confirm-message="{{ $message }}"
    x-data
    x-on:submit="if (! window.confirm($el.dataset.confirmMessage)) { $event.preventDefault(); }"
    {{ $attributes->merge(['class' => 'inline']) }}
>
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-button border border-red-300 bg-red-50 text-red-800 font-label text-label-md hover:bg-red-100 transition-colors duration-[120ms]"
    >
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
        {{ $label }}
    </button>
</form>
