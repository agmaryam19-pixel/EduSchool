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

            if (!site || reduceMotion || !('IntersectionObserver' in window)) {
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
                typewriter.setAttribute('aria-label', text);
                typewriter.style.setProperty('--typing-width', `${typewriter.getBoundingClientRect().width}px`);
                typewriter.style.setProperty('--typing-characters', text.length);
                typewriter.style.setProperty('--typing-duration', `${text.length * 55}ms`);
                typewriter.classList.add('home-typewriter');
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
