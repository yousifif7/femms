<form method="GET" class="flex items-center gap-2">
    @foreach (request()->except('sort', 'page') as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
    <label for="sort" class="text-sm text-luxury-black/60">Sort by</label>
    <select
        id="sort"
        name="sort"
        onchange="this.form.submit()"
        class="rounded-sm border-luxury-gold/30 text-sm shadow-sm focus:border-luxury-gold focus:ring-luxury-gold bg-white"
    >
        <option value="name_asc" @selected($sort === 'name_asc')>Name (A–Z)</option>
        <option value="name_desc" @selected($sort === 'name_desc')>Name (Z–A)</option>
        <option value="price_asc" @selected($sort === 'price_asc')>Price (low to high)</option>
        <option value="price_desc" @selected($sort === 'price_desc')>Price (high to low)</option>
    </select>
</form>
