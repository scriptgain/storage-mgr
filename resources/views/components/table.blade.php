@props(['flush' => false, 'fit' => true])
{{-- Styled table. Consumers write plain <thead>/<tbody>/<th>/<td>; cell styling
     is applied automatically. The table always fits its container (fixed layout):
     long text cells truncate with an ellipsis and get a hover tooltip, so the
     table never scrolls sideways. Plain CSS so the purged build can't strip it.

     `fit` (on by default) caps the table at the remaining viewport height and
     scrolls the ROWS inside their own box, so the header, the tabs and the rail
     never leave the top of the screen when a list grows. Pass :fit="false" for a
     short table that is part of a longer page. --}}
<style>
    .vx-table { width: 100%; table-layout: fixed; }
    /* The scroller must be a CONTAINING BLOCK, or a statically positioned child
       resolves against the initial containing block and its scrollable overflow
       still reaches the viewport: the page scrolls behind a box that looks
       capped. position:relative is what makes the cap real. */
    .vx-table-fit {
        position: relative;
        overflow-y: auto;
        max-height: calc(100vh - 22rem);
    }
    .vx-table-fit thead th {
        position: sticky;
        top: 0;
        z-index: 1;
    }
    @media (max-width: 1023px) {
        .vx-table-fit { max-height: none; overflow-y: visible; }
    }
    .vx-table td, .vx-table th { white-space: nowrap; }
    /* Truncate text cells to their column; leave cells holding controls alone. */
    .vx-table td:not(:has(button, form, input, select, .vx-badge)),
    .vx-table th:not(:has(button, form, input, select, .vx-badge)) { overflow: hidden; text-overflow: ellipsis; }
    /* Selection / narrow utility columns size to their control, not an equal share. */
    .vx-table th.w-10, .vx-table td.w-10 { width: 5rem; }
    /* Right-aligned trailing columns are almost always action buttons: give them
       enough fixed width for up to four icon buttons so nothing is clipped. */
    .vx-table th.text-right:last-child, .vx-table td.text-right:last-child { width: 13rem; }
</style>
<div class="{{ $flush ? '' : 'rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden' }}">
  <div class="{{ $fit ? 'vx-table-fit' : '' }}">
    <table {{ $attributes->merge(['class' =>
        'vx-table w-full text-sm text-left tabular '
        . '[&_thead]:bg-slate-50 [&_thead_th]:px-4 [&_thead_th]:py-3 [&_thead_th]:font-medium [&_thead_th]:text-xs [&_thead_th]:uppercase [&_thead_th]:tracking-wide [&_thead_th]:text-slate-500 '
        . '[&_tbody_tr]:border-t [&_tbody_tr]:border-slate-100 [&_tbody_tr:hover]:bg-slate-50/60 '
        . '[&_tbody_td]:px-4 [&_tbody_td]:py-3 [&_tbody_td]:text-slate-700 [&_tbody_td]:align-middle']) }}>
        {{ $slot }}
    </table>
  </div>
</div>
<script>
    // A truncated cell gets the app's OWN tooltip, never the browser's. The
    // native one is unstyled, waits about a second, lands where the user agent
    // puts it, and does not exist on touch at all - so on a phone the full value
    // of a truncated cell was simply unreachable. data-tip is what the global
    // engine in the layout reads.
    (function () {
        function tag() {
            document.querySelectorAll('.vx-table td').forEach(function (td) {
                if (td.querySelector('[data-tip]') || td.hasAttribute('data-tip')) return;
                if (td.scrollWidth > td.clientWidth + 1) {
                    td.setAttribute('data-tip', td.textContent.trim());
                    td.removeAttribute('title');
                }
            });
        }
        if (document.readyState !== 'loading') tag();
        else document.addEventListener('DOMContentLoaded', tag);
        // Re-tag after a resize: which columns overflow changes with the width.
        var t; window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(tag, 150); });
    })();
</script>
