<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Palpod Admin</title>

    <script>
        (function () {
            var saved = localStorage.getItem('palpod-admin-theme');
            var theme = saved === 'light' ? 'light' : 'dark';
            document.documentElement.classList.toggle('dark', theme === 'dark');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo_palpod2.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="group/body min-h-screen overflow-hidden bg-[var(--adm-canvas)] font-['Roboto',sans-serif] text-[var(--adm-text)] antialiased transition-colors duration-200">
    <script>
        if (localStorage.getItem('palpod-admin-sidebar') === 'hidden') {
            document.body.classList.add('sidebar-hidden');
        }
    </script>

    {{-- Admin Sidebar --}}
    <x-admin.sidebar />

    {{-- Mobile Backdrop --}}
    <div data-admin-sidebar-overlay
         class="pointer-events-none fixed inset-0 z-40 bg-black/50 opacity-0 transition-opacity duration-200 motion-reduce:transition-none group-[.sidebar-open]/body:pointer-events-auto group-[.sidebar-open]/body:opacity-100 lg:hidden"></div>

    {{-- Main Workspace Panel --}}
    <div class="fixed inset-y-0 left-0 right-0 p-2.5 pb-0 transition-[left] duration-200 ease-out motion-reduce:transition-none lg:left-[260px] lg:group-[.sidebar-hidden]/body:left-[76px]">
        <div class="custom-scrollbar flex h-full flex-col overflow-y-auto overflow-x-hidden rounded-t-[24px] border border-[var(--adm-border)]/70 bg-[var(--adm-panel)] transition-colors duration-200">

            {{-- Admin Topbar --}}
            <x-admin.topbar
                :heading="trim($__env->yieldContent('heading', 'Dashboard'))"
                :subheading="trim($__env->yieldContent('subheading', ''))"
            />

            {{-- Page Content --}}
            <main class="flex-1 px-4 pb-8 pt-4 sm:px-6 lg:px-8">
                <x-admin.alert />

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Shared Delete Confirmation Dialog --}}
    <x-admin.confirm-delete-modal />

    <script>
        (function () {
            var root = document.documentElement;
            var body = document.body;
            var desktop = window.matchMedia('(min-width: 1024px)');
            var dialog = document.getElementById('confirm-delete-dialog');
            var deleteForm = document.getElementById('confirm-delete-form');
            var deleteTargetLabel = document.getElementById('confirm-delete-label');

            function syncThemeUi() {
                var isDark = root.classList.contains('dark');
                document.querySelectorAll('[data-theme-icon]').forEach(function (el) {
                    el.textContent = isDark ? 'light_mode' : 'dark_mode';
                });
            }

            syncThemeUi();

            function closeUserMenu() {
                var dropdown = document.querySelector('[data-user-menu-dropdown]');
                var toggle = document.querySelector('[data-user-menu-toggle]');
                if (dropdown) {
                    dropdown.classList.add('hidden');
                }
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            }

            function toggleSidebar() {
                if (desktop.matches) {
                    var isHidden = body.classList.toggle('sidebar-hidden');
                    localStorage.setItem('palpod-admin-sidebar', isHidden ? 'hidden' : 'open');
                } else {
                    body.classList.toggle('sidebar-open');
                }
            }

            function setNotificationDrawer(open) {
                var drawer = document.querySelector('[data-notification-drawer]');
                var backdrop = document.querySelector('[data-notification-backdrop]');
                if (!drawer || !backdrop) {
                    return;
                }
                drawer.classList.toggle('translate-x-full', !open);
                drawer.setAttribute('aria-hidden', String(!open));
                backdrop.classList.toggle('pointer-events-none', !open);
                backdrop.classList.toggle('opacity-0', !open);
                backdrop.classList.toggle('opacity-100', open);
            }

            document.addEventListener('click', function (e) {
                if (e.target.closest('[data-notification-toggle]')) {
                    closeUserMenu();
                    var drawer = document.querySelector('[data-notification-drawer]');
                    var isClosed = drawer ? drawer.classList.contains('translate-x-full') : true;
                    setNotificationDrawer(isClosed);
                    return;
                }

                if (e.target.closest('[data-notification-close]') || e.target.closest('[data-notification-backdrop]')) {
                    setNotificationDrawer(false);
                    return;
                }
                var userMenuToggle = e.target.closest('[data-user-menu-toggle]');
                if (userMenuToggle) {
                    var menuRoot = userMenuToggle.closest('[data-user-menu]');
                    var dropdown = menuRoot ? menuRoot.querySelector('[data-user-menu-dropdown]') : null;
                    if (dropdown) {
                        var isHidden = dropdown.classList.toggle('hidden');
                        userMenuToggle.setAttribute('aria-expanded', String(!isHidden));
                    }
                    return;
                }

                if (!e.target.closest('[data-user-menu]')) {
                    closeUserMenu();
                }

                var themeBtn = e.target.closest('[data-theme-toggle]');
                if (themeBtn) {
                    var nextIsDark = !root.classList.contains('dark');
                    var applyTheme = function () {
                        root.classList.toggle('dark', nextIsDark);
                        localStorage.setItem('palpod-admin-theme', nextIsDark ? 'dark' : 'light');
                        syncThemeUi();
                    };

                    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    if (reduceMotion || typeof document.startViewTransition !== 'function') {
                        applyTheme();
                        return;
                    }

                    var rect = themeBtn.getBoundingClientRect();
                    var x = rect.left + rect.width / 2;
                    var y = rect.top + rect.height / 2;
                    var endRadius = Math.hypot(
                        Math.max(x, window.innerWidth - x),
                        Math.max(y, window.innerHeight - y)
                    );

                    root.setAttribute('data-theme-switching', '');

                    var transition = document.startViewTransition(applyTheme);
                    transition.ready.then(function () {
                        root.animate(
                            {
                                clipPath: [
                                    'circle(0px at ' + x + 'px ' + y + 'px)',
                                    'circle(' + endRadius + 'px at ' + x + 'px ' + y + 'px)',
                                ],
                            },
                            {
                                duration: 420,
                                easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                                pseudoElement: '::view-transition-new(root)',
                            }
                        );
                    });
                    transition.finished.finally(function () {
                        root.removeAttribute('data-theme-switching');
                    });
                    return;
                }

                var toggleBtn = e.target.closest('[data-admin-sidebar-toggle]');
                if (toggleBtn) {
                    toggleSidebar();
                    return;
                }

                if (e.target.closest('[data-admin-sidebar-overlay]')) {
                    body.classList.remove('sidebar-open');
                    return;
                }

                var dismissBtn = e.target.closest('[data-dismiss-alert]');
                if (dismissBtn) {
                    var alertBox = dismissBtn.closest('[data-alert-box]');
                    if (alertBox) {
                        alertBox.remove();
                    }
                    return;
                }

                var deleteBtn = e.target.closest('[data-confirm-delete]');
                if (deleteBtn && dialog && deleteForm) {
                    deleteForm.setAttribute('action', deleteBtn.getAttribute('data-delete-action') || '');
                    if (deleteTargetLabel) {
                        deleteTargetLabel.textContent = deleteBtn.getAttribute('data-delete-label') || 'item ini';
                    }
                    if (typeof dialog.showModal === 'function') {
                        dialog.showModal();
                    }
                    return;
                }

                if (e.target.closest('[data-close-delete-dialog]') && dialog) {
                    dialog.close();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    body.classList.remove('sidebar-open');
                    closeUserMenu();
                    setNotificationDrawer(false);
                }
            });

            desktop.addEventListener('change', function () {
                body.classList.remove('sidebar-open');
            });
        })();
    </script>
</body>
</html>
