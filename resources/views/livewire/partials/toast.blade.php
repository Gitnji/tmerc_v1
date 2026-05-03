{{-- Reusable toast — dispatch with: $this->dispatch('toast', type: 'success', message: '...'); --}}
<div
    x-data="{ visible: false, type: 'success', message: '' }"
    x-on:toast.window="
        type = $event.detail.type || 'success';
        message = $event.detail.message;
        visible = true;
        setTimeout(() => visible = false, type === 'error' ? 6000 : 3000);
    "
    x-show="visible"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed top-4 right-4 z-50 max-w-sm rounded-md shadow-lg p-4 text-sm border"
    :class="{
        'bg-green-50 border-tmerc-success text-tmerc-success': type === 'success',
        'bg-red-50 border-tmerc-danger text-tmerc-danger': type === 'error',
        'bg-yellow-50 border-tmerc-warning text-yellow-800': type === 'warning',
    }"
    style="display:none"
    role="status"
>
    <div class="flex items-start gap-2">
        <span x-text="message" class="flex-1 font-medium"></span>
        <button @click="visible = false" class="opacity-70 hover:opacity-100">×</button>
    </div>
</div>
