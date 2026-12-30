{{-- Loads the next batch into #itemsGrid when the visitor reaches the end of the list. Needs $items (paginator).
     Without JavaScript the "आणखी पहा" link opens the next page. --}}
<style>
    .scroll-zone { text-align: center; padding: 20px 0 6px; min-height: 56px; }
    .scroll-zone [hidden] { display: none !important; }
    .sz-loader { display: inline-flex; align-items: center; gap: 10px; color: var(--primary); font-weight: 600; }
    .sz-spinner { width: 26px; height: 26px; border-radius: 50%; border: 3px solid color-mix(in srgb, var(--primary) 20%, transparent); border-top-color: var(--primary); animation: szspin .8s linear infinite; }
    @keyframes szspin { to { transform: rotate(360deg); } }
    .sz-more { display: inline-block; padding: 7px 22px; border-radius: 999px; border: 1.5px solid var(--primary); color: var(--primary); font-weight: 600; text-decoration: none; }
    .sz-more:hover { background: var(--primary); color: #fff; }
    .sz-end { color: #6c757d; font-size: .85rem; }
    .sz-error { color: #b42318; font-size: .9rem; }
</style>
<div class="scroll-zone" id="scrollZone" data-next-page="{{ $items->hasMorePages() ? $items->currentPage() + 1 : '' }}">
    <div class="sz-loader" id="szLoader" hidden><span class="sz-spinner"></span> माहिती लोड होत आहे…</div>
    @if ($items->hasMorePages())
        <a class="sz-more" id="szMore" href="{{ $items->nextPageUrl() }}">आणखी पहा</a>
    @endif
    <div class="sz-end" id="szEnd" @if ($items->hasMorePages()) hidden @endif>सर्व {{ $items->total() }} नोंदी दाखवल्या</div>
    <div class="sz-error" id="szError" hidden>माहिती लोड झाली नाही. <button type="button" class="btn btn-link p-0 align-baseline" id="szRetry">पुन्हा प्रयत्न करा</button></div>
</div>
<script>
(function () {
    const zone = document.getElementById('scrollZone'), grid = document.getElementById('itemsGrid');
    const loader = document.getElementById('szLoader'), more = document.getElementById('szMore');
    const end = document.getElementById('szEnd'), error = document.getElementById('szError');
    let next = zone.dataset.nextPage, busy = false;

    function show(state) {
        loader.hidden = state !== 'loading';
        error.hidden = state !== 'error';
        end.hidden = state !== 'end';
        if (more) more.hidden = state !== 'idle';
    }
    async function load() {
        if (busy || !next) return;
        busy = true; show('loading');
        try {
            const url = new URL(location.href);
            url.searchParams.set('page', next);
            url.searchParams.set('partial', '1');
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();
            grid.insertAdjacentHTML('beforeend', data.html);
            next = data.next_page;
            show(next ? 'idle' : 'end');
        } catch (e) {
            show('error');
        } finally {
            busy = false;
        }
        if (next && error.hidden && zone.getBoundingClientRect().top < innerHeight + 400) setTimeout(load, 50);
    }
    if (more) more.addEventListener('click', function (e) { e.preventDefault(); load(); });
    document.getElementById('szRetry').addEventListener('click', load);
    if ('IntersectionObserver' in window && next) {
        new IntersectionObserver(function (en) { if (en[0].isIntersecting && error.hidden) load(); }, { rootMargin: '400px 0px' }).observe(zone);
    }
})();
</script>
