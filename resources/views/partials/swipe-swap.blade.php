<script>
    (function () {
        'use strict';

        var MIN_DISTANCE = 80;
        var DIRECTION_RATIO = 1.25;
        var CLOSE_MS = 620;
        var REVEAL_MS = 700;
        var STORE_KEY = 'nas_swap_v2';

        var IS_DESKTOP = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        var REDUCED = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var overlay = null;
        var isNavigating = false;
        var activePointer = null;
        var startX = 0, startY = 0, startTime = 0;
        var dragging = false;

        function targetFor(dx) {
            var targets = window.__SWIPE_TARGETS;
            return targets ? (dx < 0 ? targets.left : targets.right) : null;
        }

        function isInteractive(el) {
            return el && el.closest('a, button, input, textarea, select, label, [contenteditable="true"], [data-no-swap], .nasc-chat-window, .contact-modal-overlay, .fcarousel');
        }

        function pageLabel(url) {
            var p = String(url || '').split(/[?#]/)[0].replace(/\/+$/, '');
            return /\/details/.test(p) ? 'Details' : 'Home';
        }

        function makeOverlay(kind) {
            var el = document.createElement('div');
            el.className = 'swap-overlay swap-overlay--' + kind;
            el.style.opacity = '1';
            el.setAttribute('aria-hidden', 'true');

            var stamp = document.createElement('div');
            stamp.className = 'swap-stamp';
            stamp.innerHTML = '<i class="fa-solid fa-chevron-right"></i><span></span>';
            el.appendChild(stamp);

            if (kind === 'curtain') {
                var l = document.createElement('div');
                l.className = 'swap-curtain swap-curtain--left';
                var r = document.createElement('div');
                r.className = 'swap-curtain swap-curtain--right';
                var seam = document.createElement('div');
                seam.className = 'swap-seam';
                el.insertBefore(l, stamp);
                el.insertBefore(r, stamp);
                el.appendChild(seam);
            }
            return el;
        }

        function setStamp(overlay, url, dir) {
            var span = overlay.querySelector('.swap-stamp span');
            if (span) span.textContent = pageLabel(url);
            overlay.classList.toggle('swap-overlay--dir-right', dir > 0);
        }

        function removeOverlay() {
            if (overlay) overlay.remove();
            overlay = null;
            document.documentElement.classList.remove('page-swipe-active');
        }

        function commitNavigation(url, dir, existing) {
            if (isNavigating || !url) return;
            isNavigating = true;
            window.dispatchEvent(new CustomEvent('swapstart'));

            if (REDUCED) {
                window.location.assign(url);
                return;
            }

            var kind = existing && existing.classList.contains('swap-overlay--curtain')
                ? 'curtain'
                : (existing ? 'slide' : (IS_DESKTOP ? 'curtain' : 'slide'));

            overlay = existing || makeOverlay(kind);
            setStamp(overlay, url, dir);
            if (!existing) document.body.appendChild(overlay);
            overlay.style.pointerEvents = 'auto';

            try {
                sessionStorage.setItem(STORE_KEY, JSON.stringify({ kind: kind, dir: dir }));
            } catch (e) {}

            if (kind === 'curtain') {
                requestAnimationFrame(function () { overlay.classList.add('is-cover'); });
                if (navigator.vibrate) navigator.vibrate(10);
                window.setTimeout(function () { window.location.assign(url); }, CLOSE_MS);
            } else {
                overlay.classList.remove('is-dragging');
                overlay.classList.add('swap-overlay--cover');
                overlay.style.transition = 'transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease';
                overlay.style.transform = 'translateX(0)';
                overlay.style.opacity = '1';
                if (navigator.vibrate) navigator.vibrate(10);
                window.setTimeout(function () { window.location.assign(url); }, 300);
            }
        }

        function navigate(url, from) {
            var dir = (from === 'left') ? 1 : -1;
            commitNavigation(url, dir, null);
        }

        function cancelSwipe(dx) {
            if (!overlay) return;
            overlay.classList.remove('is-dragging');
            overlay.style.transition = 'transform 0.28s ease, opacity 0.2s ease';
            overlay.style.transform = dx > 0 ? 'translateX(-100%)' : 'translateX(100%)';
            overlay.style.opacity = '0';
            window.setTimeout(removeOverlay, 290);
        }

        function revealOnLoad() {
            var stored = null;
            try { stored = JSON.parse(sessionStorage.getItem(STORE_KEY) || 'null'); } catch (e) {}
            try { sessionStorage.removeItem(STORE_KEY); } catch (e) {}
            if (!stored || REDUCED) return;

            var kind = (stored.kind === 'curtain' && IS_DESKTOP) ? 'curtain' : 'slide';
            overlay = makeOverlay(kind);
            setStamp(overlay, window.location.pathname, stored.dir);
            overlay.style.pointerEvents = 'auto';
            document.body.appendChild(overlay);

            if (kind === 'curtain') {
                overlay.classList.add('is-cover');
                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        overlay.classList.remove('is-cover');
                    });
                });
                window.setTimeout(removeOverlay, REVEAL_MS);
            } else {
                overlay.classList.add('swap-overlay--cover');
                overlay.style.transform = 'translateX(0)';
                overlay.style.opacity = '1';
                requestAnimationFrame(function () {
                    overlay.style.transition = 'transform 0.42s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.35s ease';
                    overlay.style.transform = stored.dir < 0 ? 'translateX(-101%)' : 'translateX(101%)';
                    overlay.style.opacity = '0';
                });
                window.setTimeout(removeOverlay, 450);
            }
        }

        window.__swapTo = function (url, from) { navigate(url, from); };

        revealOnLoad();

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                isNavigating = false;
                removeOverlay();
            }
        });

        document.addEventListener('pointerdown', function (event) {
            if (isNavigating || !event.isPrimary || (event.pointerType === 'mouse' && event.button !== 0) || isInteractive(event.target)) return;
            activePointer = event.pointerId;
            startX = event.clientX;
            startY = event.clientY;
            startTime = performance.now();
            dragging = false;
        }, { passive: true });

        document.addEventListener('pointermove', function (event) {
            if (event.pointerId !== activePointer) return;
            var dx = event.clientX - startX;
            var dy = event.clientY - startY;
            var distance = Math.abs(dx);
            var target = targetFor(dx);

            if (!dragging) {
                if (distance < 12) return;
                if (distance <= Math.abs(dy) * DIRECTION_RATIO || !target) {
                    activePointer = null;
                    return;
                }
                dragging = true;
                overlay = makeOverlay('slide');
                overlay.classList.add('is-dragging');
                setStamp(overlay, target, dx > 0 ? 1 : -1);
                document.body.appendChild(overlay);
                document.documentElement.classList.add('page-swipe-active');
                window.dispatchEvent(new CustomEvent('swapstart'));
                if (navigator.vibrate) navigator.vibrate(6);
            }

            overlay.style.transition = 'none';
            overlay.style.pointerEvents = 'auto';
            overlay.style.transform = dx > 0
                ? 'translateX(calc(-100% + ' + distance + 'px))'
                : 'translateX(calc(100% - ' + distance + 'px))';
            overlay.style.opacity = String(Math.min(1, 0.25 + distance / 200));
            var stamp = overlay.querySelector('.swap-stamp');
            if (stamp) stamp.classList.toggle('is-visible', distance > 40);
            event.preventDefault();
        }, { passive: false });

        function finishSwipe(event) {
            if (event.pointerId !== activePointer) return;
            var dx = event.clientX - startX;
            var dy = event.clientY - startY;
            var target = targetFor(dx);
            var velocity = Math.abs(dx) / Math.max(1, performance.now() - startTime);
            var shouldNavigate = dragging && target && Math.abs(dx) > Math.abs(dy) * DIRECTION_RATIO
                && (Math.abs(dx) >= MIN_DISTANCE || velocity >= 0.55);
            var activeOverlay = overlay;
            activePointer = null;
            dragging = false;

            if (!activeOverlay) return;
            if (!shouldNavigate) return cancelSwipe(dx);
            commitNavigation(target, dx < 0 ? -1 : 1, activeOverlay);
        }

        document.addEventListener('pointerup', finishSwipe, { passive: true });
        document.addEventListener('pointercancel', function (event) {
            if (event.pointerId !== activePointer) return;
            activePointer = null;
            dragging = false;
            cancelSwipe(event.clientX - startX);
        }, { passive: true });

        document.addEventListener('keydown', function (event) {
            if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey || isInteractive(event.target)) return;
            var dx = event.key === 'ArrowRight' ? -1 : event.key === 'ArrowLeft' ? 1 : 0;
            var target = dx && targetFor(dx);
            if (!target) return;
            event.preventDefault();
            navigate(target, dx > 0);
        });
    })();
</script>