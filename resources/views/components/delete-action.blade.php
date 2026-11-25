@props(['action', 'message' => 'Are you sure you want to delete this?', 'label' => 'Delete'])
<form action="{{ $action }}" method="POST" class="inline-flex" data-confirm-delete="{{ $message }}" onsubmit="return confirm(this.dataset.confirmDelete)">
    @csrf @method('DELETE')
    <button type="submit" aria-label="{{ $label }}" title="{{ $label }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-rose-50 px-3 text-sm font-bold text-rose-600 hover:bg-rose-100"><i data-lucide="trash-2" class="size-4"></i>{{ $label }}</button>
</form>
