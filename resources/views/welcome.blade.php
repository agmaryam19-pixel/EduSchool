@extends('layouts.public')

@push('styles')
<style>
    .home-site:not(.login-site) .motion-reveal {
        opacity: 0;
        transform: translate3d(0, 18px, 0);
        transition:
            opacity 650ms cubic-bezier(.2, .7, .2, 1),
            transform 650ms cubic-bezier(.2, .7, .2, 1),
            background-color 200ms ease,
            box-shadow 200ms ease;
        transition-delay: var(--motion-delay, 0ms);
        will-change: opacity, transform;
    }

    .home-site:not(.login-site) .motion-reveal.is-visible {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        will-change: auto;
    }

    .home-site:not(.login-site) .motion-reveal--from-left:not(.is-visible) {
        transform: translate3d(-20px, 0, 0);
    }

    .home-site:not(.login-site) .motion-reveal--from-right:not(.is-visible) {
        transform: translate3d(20px, 0, 0);
    }

    .home-site:not(.login-site) .motion-reveal--image:not(.is-visible) {
        transform: translate3d(0, 18px, 0) scale(.975);
    }

    .home-site:not(.login-site) .school-hero-copy > .home-typewriter.is-visible {
        display: inline-block;
        width: 0;
        overflow: hidden;
        border-right: 1px solid currentColor;
        white-space: nowrap;
        vertical-align: bottom;
        animation:
            home-typewriter var(--typing-duration) steps(var(--typing-characters), end) 350ms forwards,
            home-typewriter-caret 750ms step-end 350ms infinite;
    }

    .home-site:not(.login-site) .home-typewriter-heading.is-typing .home-typewriter-line {
        display: inline-block;
        width: 0;
        max-width: 100%;
        overflow: hidden;
        white-space: pre;
        vertical-align: bottom;
        animation: home-typewriter var(--typing-duration) steps(var(--typing-characters), end) var(--typing-delay) forwards;
    }

    .home-site:not(.login-site) .home-typewriter-heading.is-typing .home-typewriter-line:last-child {
        border-right: 1px solid currentColor;
        animation:
            home-typewriter var(--typing-duration) steps(var(--typing-characters), end) var(--typing-delay) forwards,
            home-typewriter-caret 750ms step-end var(--typing-delay) infinite;
    }

    .home-site:not(.login-site) .school-hero > img {
        animation: home-hero-image-enter 1.5s cubic-bezier(.2, .7, .2, 1) both;
    }

    @keyframes home-typewriter {
        to { width: var(--typing-width); }
    }

    @keyframes home-hero-image-enter {
        from { opacity: .7; transform: scale(1.035); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes home-typewriter-caret {
        50% { border-color: transparent; }
    }

    .home-site:not(.login-site) .school-pillar.motion-reveal.is-visible:hover,
    .home-site:not(.login-site) .school-service.motion-reveal.is-visible:hover,
    .home-site:not(.login-site) .school-event.motion-reveal.is-visible:hover {
        transform: translate3d(0, -3px, 0);
    }

    .home-site:not(.login-site) .school-gold-button,
    .home-site:not(.login-site) .school-ghost-button,
    .home-site:not(.login-site) .school-outline-button {
        transition:
            background-color 200ms ease,
            color 200ms ease,
            border-color 200ms ease,
            transform 200ms ease;
    }

    .home-site:not(.login-site) .school-gold-button:hover,
    .home-site:not(.login-site) .school-ghost-button:hover,
    .home-site:not(.login-site) .school-outline-button:hover {
        transform: translateY(-2px);
    }

    @media (prefers-reduced-motion: reduce) {
        .home-site:not(.login-site) .motion-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
            will-change: auto;
        }

        .home-site:not(.login-site) .school-gold-button,
        .home-site:not(.login-site) .school-ghost-button,
        .home-site:not(.login-site) .school-outline-button {
            transition: none !important;
        }

        .home-site:not(.login-site) .school-hero-copy > .home-typewriter {
            width: auto !important;
            border-right: 0;
            animation: none !important;
        }

        .home-site:not(.login-site) .school-hero > img {
            clip-path: none;
            animation: none !important;
        }

        .home-site:not(.login-site) .home-typewriter-heading .home-typewriter-line {
            width: auto !important;
            max-width: none;
            overflow: visible;
            border-right: 0;
            animation: none !important;
        }
    }

    .home-site:not(.login-site) main :is(p, a, button, small, label, input, textarea, select, li, span, strong):not(.home-typewriter-line),
    .home-site:not(.login-site) .public-footer :is(p, a, small, span):not(.home-typewriter-line) {
        font-size: max(14px, 1em);
    }

    .home-site:not(.login-site) .home-header--fixed nav a::after { display: none; }

    .home-site:not(.login-site) .school-hero-copy h1 { font-size: 79px; }
    .home-site:not(.login-site) .school-welcome h2,
    .home-site:not(.login-site) .school-news h2 { font-size: 46px; }
    .home-site:not(.login-site) .school-why h2 { font-size: 51px; }
    .home-site:not(.login-site) #contact-title { font-size: 40px; }
    .home-site:not(.login-site) .school-pillar h3 { font-size: 22px; }
    .home-site:not(.login-site) .school-event h3 { font-size: 18px; }
    .home-site:not(.login-site) .footer-column h2 { font-size: 21px; }
    .home-site:not(.login-site) .experience-badge strong { font-size: 42px; }
    .home-site:not(.login-site) .school-stats strong { font-size: 44px; }
    .home-site:not(.login-site) .school-stats strong small { font-size: 22px; }
    .home-site:not(.login-site) .school-event-date strong { font-size: 28px; }
    .home-header__toggle { display: none; }

    @media (max-width: 900px) {
        .home-site:not(.login-site) .school-hero-copy h1 { font-size: 66px; }
    }

    @media (max-width: 700px) {
        .home-site:not(.login-site) .school-hero-copy h1 { font-size: 53px; }
        .home-site:not(.login-site) .school-welcome h2,
        .home-site:not(.login-site) .school-why h2,
        .home-site:not(.login-site) .school-news h2 { font-size: 39px; }

        .home-site:not(.login-site) .school-hero-copy > .home-typewriter {
            font-size: 14px;
            letter-spacing: 0;
        }

        .home-site:not(.login-site) .home-header--fixed {
            height: 76px;
            min-height: 76px;
            flex-wrap: nowrap;
            padding: 8px 16px;
        }

        .home-site:not(.login-site) .home-header--fixed .home-header__toggle {
            display: grid;
            width: 40px;
            height: 40px;
            flex: none;
            place-items: center;
            padding: 0;
            border: 1px solid #ffffff8c;
            border-radius: 6px;
            color: #fff;
            background: transparent;
        }

        .home-site:not(.login-site) .home-header--fixed .home-header__toggle:focus-visible {
            outline: 2px solid var(--school-gold);
            outline-offset: 3px;
        }

        .home-site:not(.login-site) .home-header--fixed nav {
            position: absolute;
            top: 100%;
            right: 0;
            left: 0;
            display: none;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            gap: 0;
            padding: 8px 16px 14px;
            overflow: visible;
            background: var(--school-navy);
            box-shadow: 0 14px 22px #0c223f30;
        }

        .home-site:not(.login-site) .home-header--fixed nav.is-open { display: flex; }
        .home-site:not(.login-site) .home-header--fixed nav a {
            flex: none;
            padding: 12px 8px;
            font-size: 14px;
            letter-spacing: .4px;
            text-align: left;
        }

        .home-site:not(.login-site) .home-header--fixed .header-tools {
            order: initial;
            margin-left: 0;
        }
    }

    @media (min-width: 640px) {
        .home-site:not(.login-site) #contact-title { font-size: 53px; }
    }
</style>
@endpush

@section('content')
    @include('home.sections.header')

    <main>
        @include('home.sections.hero')
        @include('home.sections.pillars')
        @include('home.sections.welcome')
        @include('home.sections.services')
        @include('home.sections.why')
        @include('home.sections.stats')
        @include('home.sections.contact')
    </main>

    @include('home.sections.footer')

    <script>
        (() => {
            const site = document.querySelector('.home-site:not(.login-site)');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (!site) {
                return;
            }

            const menuButton = site.querySelector('.home-header__toggle');
            const primaryNavigation = site.querySelector('#home-primary-navigation');
            if (menuButton && primaryNavigation) {
                const closeMenu = () => {
                    menuButton.setAttribute('aria-expanded', 'false');
                    menuButton.setAttribute('aria-label', 'Ouvrir le menu');
                    primaryNavigation.classList.remove('is-open');
                };

                menuButton.addEventListener('click', () => {
                    const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
                    menuButton.setAttribute('aria-expanded', String(!isExpanded));
                    menuButton.setAttribute('aria-label', isExpanded ? 'Ouvrir le menu' : 'Fermer le menu');
                    primaryNavigation.classList.toggle('is-open', !isExpanded);
                });

                primaryNavigation.addEventListener('click', (event) => {
                    if (event.target.closest('a')) {
                        closeMenu();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeMenu();
                    }
                });

                window.addEventListener('resize', () => {
                    if (window.innerWidth > 700) {
                        closeMenu();
                    }
                });
            }

            if (reduceMotion || !('IntersectionObserver' in window)) {
                return;
            }

            const heroItems = site.querySelectorAll(
                '.school-hero-copy > span, .school-hero-copy > h1, .school-hero-copy > p, .school-hero-copy > .hero-actions'
            );

            heroItems.forEach((element, index) => {
                element.classList.add('motion-reveal');
                element.style.setProperty('--motion-delay', `${index * 110}ms`);
            });

            const typewriter = site.querySelector('.school-hero-copy > span');
            if (typewriter) {
                const text = typewriter.textContent.trim();
                const measureTypewriter = () => {
                    const styles = window.getComputedStyle(typewriter);
                    const measurement = document.createElement('span');
                    measurement.textContent = text;
                    measurement.setAttribute('aria-hidden', 'true');
                    Object.assign(measurement.style, {
                        position: 'absolute',
                        display: 'inline-block',
                        width: 'max-content',
                        visibility: 'hidden',
                        whiteSpace: 'nowrap',
                        fontFamily: styles.fontFamily,
                        fontSize: styles.fontSize,
                        fontWeight: styles.fontWeight,
                        fontStyle: styles.fontStyle,
                        letterSpacing: styles.letterSpacing,
                        textTransform: styles.textTransform,
                    });
                    site.appendChild(measurement);
                    const width = measurement.getBoundingClientRect().width;
                    measurement.remove();
                    typewriter.style.setProperty('--typing-width', `${width}px`);
                };

                typewriter.setAttribute('aria-label', text);
                typewriter.classList.add('home-typewriter');
                measureTypewriter();
                typewriter.style.setProperty('--typing-characters', text.length);
                typewriter.style.setProperty('--typing-duration', `${text.length * 55}ms`);

                let typewriterResizeTimer;
                window.addEventListener('resize', () => {
                    window.clearTimeout(typewriterResizeTimer);
                    typewriterResizeTimer = window.setTimeout(measureTypewriter, 100);
                }, { passive: true });

                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(measureTypewriter);
                }
            }

            const pageHeadings = site.querySelectorAll('.home-header .school-logo strong, main h1, main h2');
            pageHeadings.forEach((heading) => {
                const textNodes = [];
                const walker = document.createTreeWalker(
                    heading,
                    NodeFilter.SHOW_TEXT,
                    {
                        acceptNode: (node) => node.nodeValue.trim()
                            ? NodeFilter.FILTER_ACCEPT
                            : NodeFilter.FILTER_REJECT,
                    }
                );

                while (walker.nextNode()) {
                    textNodes.push(walker.currentNode);
                }

                const lines = textNodes.map((textNode) => {
                    const line = document.createElement('span');
                    line.className = 'home-typewriter-line';
                    line.textContent = textNode.nodeValue;
                    textNode.parentNode.replaceChild(line, textNode);
                    return line;
                });

                let elapsed = 120;
                lines.forEach((line) => {
                    const characterCount = [...line.textContent].length;
                    const duration = characterCount * 42;
                    line.style.setProperty('--typing-width', `${line.getBoundingClientRect().width}px`);
                    line.style.setProperty('--typing-characters', characterCount);
                    line.style.setProperty('--typing-duration', `${duration}ms`);
                    line.style.setProperty('--typing-delay', `${elapsed}ms`);
                    elapsed += duration;
                });

                heading.classList.add('home-typewriter-heading');
            });

            window.requestAnimationFrame(() => {
                heroItems.forEach((element) => element.classList.add('is-visible'));
            });

            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        if (entry.target.classList.contains('home-typewriter-heading')) {
                            entry.target.classList.add('is-typing');
                        }
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.18,
                rootMargin: '0px 0px -7% 0px',
            });

            pageHeadings.forEach((heading) => observer.observe(heading));

            const revealGroups = [
                { selector: '.school-pillars > .school-pillar' },
                { selector: '.school-welcome-copy', direction: 'from-left' },
                { selector: '.school-welcome-image', direction: 'image' },
                { selector: '.school-services > .school-service' },
                { selector: '.school-why-image', direction: 'image' },
                { selector: '.school-why-copy', direction: 'from-right' },
                { selector: '.school-checks > div' },
                { selector: '.school-stats > div' },
                { selector: '.school-news-title' },
                { selector: '.school-event' },
                { selector: '#contact > div > div' },
                { selector: '.public-footer .footer-top > div' },
            ];

            revealGroups.forEach(({ selector, direction }) => {
                site.querySelectorAll(selector).forEach((element, index) => {
                    element.classList.add('motion-reveal');
                    if (direction) {
                        element.classList.add(`motion-reveal--${direction}`);
                    }
                    element.style.setProperty('--motion-delay', `${index * 85}ms`);
                    observer.observe(element);
                });
            });
        })();
    </script>
@endsection
