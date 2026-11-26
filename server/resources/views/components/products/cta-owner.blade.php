{{-- Edit opens the listing modal (POST /listings/{id}); Mark as sold / Delete submit PATCH /listings/{id}/status (owner checked on the server). --}}
<button
    type="button"
    @click="$dispatch('open-listing-modal', { mode: 'edit' })"
    class="w-full py-3 rounded-xl text-center bg-brand text-white font-bold hover:bg-brand/90 transition-all duration-200 shadow-sm hover:shadow-md active:scale-95"
>
    Edit listing
</button>
<button
    type="button"
    @click="$dispatch('open-mark-sold')"
    class="w-full py-3 px-4 border-2 border-brand text-brand rounded-xl text-sm font-bold text-center hover:bg-brand hover:text-white transition-all duration-200 active:scale-95"
>
    Mark as sold
</button>
<button
    type="button"
    @click="$dispatch('open-delete-listing')"
    class="w-full py-3 px-4 bg-red-100 text-red-700 rounded-xl text-sm font-semibold text-center hover:bg-red-200 transition"
>
    Delete
</button>
