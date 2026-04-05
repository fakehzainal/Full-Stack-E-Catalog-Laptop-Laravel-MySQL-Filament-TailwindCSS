<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $title ?? 'E-Catalog Laptop' }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary-container": "#0052ff",
                        "inverse-surface": "#283044",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#4cd6ff",
                        "on-tertiary-fixed": "#001f28",
                        "primary-fixed": "#dde1ff",
                        "tertiary": "#005569",
                        "surface-container-highest": "#dae2fd",
                        "on-surface": "#131b2e",
                        "on-tertiary-container": "#bcecff",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#d5e3fc",
                        "inverse-primary": "#b7c4ff",
                        "surface-variant": "#dae2fd",
                        "on-secondary": "#ffffff",
                        "surface-container": "#eaedff",
                        "outline": "#737688",
                        "on-primary-fixed-variant": "#0038b6",
                        "background": "#faf8ff",
                        "surface-container-high": "#e2e7ff",
                        "on-primary-container": "#dfe3ff",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed": "#b7eaff",
                        "primary-fixed-dim": "#b7c4ff",
                        "surface-bright": "#faf8ff",
                        "inverse-on-surface": "#eef0ff",
                        "on-background": "#131b2e",
                        "tertiary-container": "#006f89",
                        "on-secondary-fixed-variant": "#3a485b",
                        "outline-variant": "#c3c5d9",
                        "on-secondary-container": "#57657a",
                        "surface": "#faf8ff",
                        "on-error": "#ffffff",
                        "on-secondary-fixed": "#0d1c2e",
                        "on-primary-fixed": "#001452",
                        "surface-tint": "#004ced",
                        "surface-dim": "#d2d9f4",
                        "secondary": "#515f74",
                        "on-primary": "#ffffff",
                        "on-surface-variant": "#434656",
                        "secondary-fixed-dim": "#b9c7df",
                        "secondary-container": "#d5e3fc",
                        "primary": "#003ec7",
                        "surface-container-low": "#f2f3ff",
                        "surface-container-lowest": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#004e60"
                    },
                    fontFamily: {
                        "headline": ["Inter"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-nav {
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }
    </style>
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed">
    @include('partials.layout.top-nav', ['navItems' => $navItems ?? []])

    <main class="pt-20 pb-24 md:pb-0">
        @yield('hero')
        @yield('content')
    </main>

    @include('partials.layout.footer')
    @include('partials.layout.mobile-nav', [
        'mobileNavItems' => $mobileNavItems ?? [],
        'navItems' => $navItems ?? [],
    ])

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));

            if (navLinks.length === 0) {
                return;
            }

            const setActiveState = (activeLink = null) => {
                navLinks.forEach((link) => {
                    const activeClass = link.dataset.navActiveClass || '';
                    const inactiveClass = link.dataset.navInactiveClass || '';

                    if (inactiveClass) {
                        link.classList.remove(...inactiveClass.split(' '));
                    }

                    if (activeClass) {
                        link.classList.remove(...activeClass.split(' '));
                    }

                    const shouldBeActive = activeLink
                        ? link === activeLink
                        : link.dataset.navInitialActive === 'true';

                    link.classList.add(...(shouldBeActive ? activeClass : inactiveClass).split(' ').filter(Boolean));
                });
            };

            const findHashMatch = () => {
                if (!window.location.hash) {
                    return null;
                }

                return navLinks.find((link) => {
                    const href = link.getAttribute('href');

                    if (!href) {
                        return false;
                    }

                    const url = new URL(href, window.location.origin);

                    return url.pathname === window.location.pathname && url.hash === window.location.hash;
                }) || null;
            };

            const syncActiveLink = () => {
                const hashMatch = findHashMatch();
                setActiveState(hashMatch);
            };

            navLinks.forEach((link) => {
                link.addEventListener('click', () => {
                    const href = link.getAttribute('href');

                    if (!href) {
                        return;
                    }

                    const url = new URL(href, window.location.origin);

                    if (url.pathname === window.location.pathname) {
                        setActiveState(link);
                    }
                });
            });

            window.addEventListener('hashchange', syncActiveLink);
            syncActiveLink();
        });
    </script>
    @stack('scripts')
</body>
</html>
