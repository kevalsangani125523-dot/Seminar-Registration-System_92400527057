// Seminar Registration — progressive enhancement. The app works without this file.
(function () {
    'use strict';

    // Count-up numbers: <span data-count="42">42</span>
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        if (reduce || target === 0) { el.textContent = target; return; }
        var start = null, duration = 1100;
        el.textContent = '0';
        function tick(ts) {
            if (start === null) start = ts;
            var p = Math.min(1, (ts - start) / duration);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased);
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });

    // Toasts: auto-dismiss after 5s or on close.
    function dismiss(toast) {
        if (!toast || toast.classList.contains('leaving')) return;
        toast.classList.add('leaving');
        setTimeout(function () { toast.remove(); }, 350);
    }
    document.querySelectorAll('.toast').forEach(function (toast) {
        setTimeout(function () { dismiss(toast); }, 5000);
        var close = toast.querySelector('button');
        if (close) close.addEventListener('click', function () { dismiss(toast); });
    });

    // Styled delete confirmation: <form data-confirm="Message">
    var dialog = document.getElementById('confirm-dialog');
    if (dialog && typeof dialog.showModal === 'function') {
        var pending = null;
        var text = dialog.querySelector('[data-confirm-text]');
        document.addEventListener('submit', function (e) {
            var form = e.target;
            var message = form.getAttribute && form.getAttribute('data-confirm');
            if (!message) return;
            e.preventDefault();
            pending = form;
            text.textContent = message;
            dialog.showModal();
        });
        dialog.addEventListener('click', function (e) {
            if (e.target.matches('[data-confirm-yes]') && pending) {
                var form = pending; pending = null;
                dialog.close();
                form.removeAttribute('data-confirm');
                form.submit();
            } else if (e.target.matches('[data-confirm-no]') || e.target === dialog) {
                pending = null;
                dialog.close();
            }
        });
    } else {
        // No <dialog> support: fall back to the browser confirm box.
        document.addEventListener('submit', function (e) {
            var message = e.target.getAttribute && e.target.getAttribute('data-confirm');
            if (message && !window.confirm(message)) e.preventDefault();
        });
    }
})();
