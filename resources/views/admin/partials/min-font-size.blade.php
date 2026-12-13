@php
    $minFontSize = 14;
    $keepOriginal = $keepOriginal ?? '#adminSidebar';
@endphp
<script>
(function () {
    const minSize = {{ $minFontSize }};
    const keepOriginal = @json('[data-keep-font-size], ' . $keepOriginal);
    const done = new WeakSet();
    const formTags = ['INPUT', 'SELECT', 'TEXTAREA', 'BUTTON', 'OPTION'];

    function hasOwnText(el) {
        for (const node of el.childNodes) {
            if (node.nodeType === 3 && node.textContent.trim() !== '') return true;
        }
        return false;
    }

    function fix(el) {
        if (!el || done.has(el) || el instanceof SVGElement || el.closest(keepOriginal)) return;
        if (!formTags.includes(el.tagName) && !hasOwnText(el)) return;
        done.add(el);
        const style = getComputedStyle(el);
        if (/Bebas/i.test(style.fontFamily)) return;
        if (parseFloat(style.fontSize) < minSize) {
            el.style.fontSize = minSize + 'px';
            if (parseFloat(style.letterSpacing) > 1) {
                el.style.letterSpacing = '1px';
            }
        }
    }

    function walk(root) {
        if (root.nodeType === 3) {
            fix(root.parentElement);
            return;
        }
        if (root.nodeType !== 1) return;
        fix(root);
        root.querySelectorAll('*').forEach(fix);
    }

    walk(document.body);
    new MutationObserver(changes => {
        changes.forEach(change => change.addedNodes.forEach(walk));
    }).observe(document.body, { childList: true, subtree: true });
})();
</script>
