@props(['route'])
<section class="container pencarian text-center w-50 mx-auto my-5">
    <form action="{{ $route }}" method="GET"
        class="d-flex justify-content-center shadow p-1 bg-white rounded-3">
        <input class="form-control border-0"
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari informasi..."
            aria-label="Search">
        <button class="btn btn-success px-5 fw-semibold" type="submit">Cari</button>
    </form>
</section>