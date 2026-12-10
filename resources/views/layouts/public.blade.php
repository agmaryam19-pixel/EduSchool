<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('page-description', 'EduSchool, une école moderne et bienveillante où chaque élève trouve sa voie et construit son avenir.')">
    <title>@yield('page-title', 'EduSchool — École publique')</title>

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --school-navy: #122f47;
            --school-deep-navy: #0c223f;
            --school-gold: #d9b36c;
            --school-teal: #2e8c84;
            --school-cream: #f6f1e7;
            --school-ink: #203b50;
            --school-muted: #788492;
            --school-line: #e7e6e1;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-width: 320px;
            margin: 0;
            color: var(--school-ink);
            background: #fff;
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        button, a { font: inherit; }
        a { color: inherit; text-decoration: none; }
        button { cursor: pointer; }
        .home-site { position: relative; min-height: 100vh; overflow: hidden; }

        .home-header {
            position: absolute;
            z-index: 30;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 108px;
            padding: 0 max(4vw, 48px);
            color: #fff;
        }
        .school-logo {
            display: block;
            min-width: 150px;
            padding: 0;
            border: 0;
            color: #fff;
            text-align: left;
            background: transparent;
        }
        .school-logo strong {
            display: block;
            font: 600 36px/1 'Cormorant Garamond', serif;
            letter-spacing: -1px;
        }
        .school-logo small {
            display: block;
            margin-top: 5px;
            font: 400 11px/1.2 'DM Sans', sans-serif;
            letter-spacing: 1.4px;
        }
        .home-header nav { display: flex; align-items: center; gap: 30px; }
        .home-header nav a {
            position: relative;
            padding: 10px 0;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            text-shadow: 0 1px 12px #0006;
        }
        .home-header nav a:hover::after,
        .home-header nav a[aria-current="page"]::after {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            width: 10px;
            height: 3px;
            margin: auto;
            background: #fff;
            content: '';
        }
        .header-tools { display: flex; align-items: center; gap: 0; }
        .school-login {
            display: inline-flex;
            height: 36px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 13px;
            border: 1px solid #ffffff8c;
            color: #fff;
            background: transparent;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
        }
        .school-login:hover { color: var(--school-navy); background: #fff; }
        .home-header--login {
            position: sticky;
            top: 0;
            z-index: 50;
            height: 82px;
            color: #fff;
            background: var(--school-navy);
        }
        .home-header--fixed { position: fixed; }
        .home-header--login .school-logo,
        .home-header--login nav a { color: #fff; }
        .home-site.login-site { overflow: visible; }

        .school-hero {
            position: relative;
            height: 760px;
            overflow: hidden;
            color: #fff;
            background: var(--school-navy);
        }
        .school-hero > img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 48%;
        }
        .school-hero-shade { position: absolute; inset: 0; background: #0a1d2b63; }
        .school-hero-copy {
            position: absolute;
            top: 51%;
            left: max(8vw, 85px);
            max-width: 620px;
            transform: translateY(-42%);
        }
        .school-hero-copy > span {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 3px;
        }
        .school-hero-copy h1 {
            margin: 20px 0 22px;
            font: 600 67px/.94 'Cormorant Garamond', serif;
            letter-spacing: -2px;
            text-shadow: 0 2px 24px #071b2d50;
        }
        .school-hero-copy h1 em { color: #fff; font-style: normal; }
        .school-hero-copy > p {
            max-width: 470px;
            margin: 0 0 30px;
            color: #f2f4f4;
            font-size: 14px;
            line-height: 1.7;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .school-gold-button,
        .school-ghost-button,
        .school-outline-button {
            display: inline-flex;
            height: 43px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 20px;
            border: 0;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            transition: background-color .18s, color .18s, border-color .18s;
        }
        .school-gold-button { color: #1b3143; background: var(--school-gold); }
        .school-gold-button:hover { background: #e4c281; }
        .school-ghost-button { border: 1px solid #ffffffa6; color: #fff; background: transparent; }
        .school-ghost-button:hover { color: var(--school-navy); background: #fff; }
        .school-scroll {
            position: absolute;
            right: 45px;
            bottom: 45px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 0;
            color: #fff;
            background: transparent;
            font-size: 7px;
            letter-spacing: 2px;
            transform: rotate(90deg);
            transform-origin: 100% 100%;
        }
        .school-scroll span { width: 42px; height: 1px; background: #fff; }

        .school-pillars {
            position: relative;
            z-index: 5;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            max-width: 1180px;
            margin: -58px auto 0;
            box-shadow: 0 18px 45px #1b334623;
        }
        .school-pillar {
            position: relative;
            display: grid;
            min-height: 166px;
            grid-template-columns: 40px minmax(0, 1fr) 18px;
            align-items: center;
            gap: 15px;
            padding: 27px 28px;
            border: 0;
            color: #fff;
            text-align: left;
            background: #173850;
        }
        .school-pillar:first-child { color: #213444; background: #d4ae69; }
        .school-pillar:nth-child(2) { background: #2c8d84; }
        .school-pillar > span:first-child {
            position: absolute;
            top: 13px;
            right: 17px;
            opacity: .55;
            font: 600 11px 'Cormorant Garamond', serif;
        }
        .school-pillar > svg:first-of-type { width: 29px; height: 29px; }
        .school-pillar h3 { margin: 0 0 7px; font: 600 20px/1.1 'Cormorant Garamond', serif; }
        .school-pillar p { margin: 0; font-size: 8.5px; line-height: 1.5; opacity: .82; }
        .school-pillar > svg:last-child { opacity: .7; transition: transform .2s, opacity .2s; }
        .school-pillar:hover > svg:last-child { opacity: 1; transform: translateX(4px); }

        .school-welcome {
            display: grid;
            max-width: 1130px;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            align-items: center;
            gap: 100px;
            margin: 0 auto;
            padding: 115px 30px 105px;
        }
        .school-kicker { color: var(--school-teal); font-size: 8px; font-weight: 800; letter-spacing: 2px; }
        .school-welcome h2,
        .school-why h2,
        .school-news h2 {
            margin: 15px 0;
            color: #17334a;
            font: 600 42px/1.06 'Cormorant Garamond', serif;
            letter-spacing: -1px;
        }
        .school-title-line { width: 37px; height: 2px; margin: 25px 0; background: var(--school-gold); }
        .school-welcome-copy p { max-width: 470px; color: var(--school-muted); font-size: 10.5px; line-height: 1.8; }
        .school-welcome-copy p.lead { color: #34495a; font: 600 14px/1.65 'Cormorant Garamond', serif; }
        .school-outline-button { margin-top: 17px; border: 1px solid #bfc8cd; color: #29465a; background: transparent; }
        .school-outline-button:hover { border-color: var(--school-teal); color: var(--school-teal); }
        .school-welcome-image { position: relative; height: 480px; }
        .school-welcome-image::before {
            position: absolute;
            bottom: -17px;
            left: -17px;
            width: 65%;
            height: 70%;
            background: var(--school-cream);
            content: '';
        }
        .school-welcome-image img { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: cover; }
        .experience-badge {
            position: absolute;
            z-index: 2;
            right: -28px;
            bottom: 32px;
            display: flex;
            width: 132px;
            height: 108px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #20394c;
            background: var(--school-gold);
        }
        .experience-badge strong { font: 600 38px 'Cormorant Garamond', serif; }
        .experience-badge span { font-size: 7px; font-weight: 700; line-height: 1.5; letter-spacing: 1px; }

        .school-services {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            padding: 0 max(5vw, 55px);
            border-top: 1px solid var(--school-line);
            border-bottom: 1px solid var(--school-line);
        }
        .school-service {
            display: flex;
            min-height: 122px;
            align-items: center;
            gap: 13px;
            padding: 20px;
            border: 0;
            border-left: 1px solid var(--school-line);
            color: #274259;
            text-align: left;
            background: #fff;
            transition: background-color .18s;
        }
        .school-service:last-child { border-right: 1px solid var(--school-line); }
        .school-service:hover { background: #f7f4ec; }
        .school-service > svg:first-child { flex: none; color: var(--school-teal); }
        .school-service-copy { min-width: 0; }
        .school-service strong { display: block; font: 600 14px 'Cormorant Garamond', serif; }
        .school-service small { display: block; margin-top: 4px; color: #919ba2; font-size: 7.5px; }
        .school-service > svg:last-child { flex: none; margin-left: auto; color: #9ca6ac; }

        .school-why {
            display: grid;
            min-height: 600px;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            color: #fff;
            background: var(--school-navy);
        }
        .school-why-image { min-height: 600px; overflow: hidden; }
        .school-why-image img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.82); }
        .school-why-copy { display: flex; flex-direction: column; justify-content: center; padding: 85px max(7vw, 75px); }
        .school-why .school-kicker { color: #65c7bb; }
        .school-why h2 { color: #fff; font-size: 46px; }
        .school-why-copy > p { max-width: 500px; color: #b9c6cf; font-size: 10.5px; line-height: 1.8; }
        .school-checks { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 22px 0 30px; }
        .school-checks > div { display: flex; align-items: flex-start; gap: 10px; }
        .school-checks > div > svg { flex: none; padding: 2px; border: 1px solid #d9b36c80; border-radius: 50%; color: var(--school-gold); }
        .school-checks strong { display: block; font-size: 9px; }
        .school-checks small { display: block; margin-top: 4px; color: #94a8b7; font-size: 7.5px; }
        .school-why .school-gold-button { align-self: flex-start; }

        .school-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            padding: 58px max(9vw, 90px);
            background: var(--school-cream);
        }
        .school-stats > div { padding: 0 12px; border-left: 1px solid #d9d3c7; text-align: center; }
        .school-stats > div:last-child { border-right: 1px solid #d9d3c7; }
        .school-stats strong { display: block; color: #18364d; font: 600 40px 'Cormorant Garamond', serif; }
        .school-stats strong small { font-size: 20px; }
        .school-stats span { color: #79858c; font-size: 7px; letter-spacing: 1.6px; }

        .school-news { max-width: 1150px; margin: 0 auto; padding: 100px 30px; }
        .school-news-title { display: flex; flex-direction: column; align-items: center; margin-bottom: 45px; text-align: center; }
        .school-news-title h2 { margin-bottom: 12px; }
        .school-news-title a { display: inline-flex; align-items: center; gap: 5px; color: var(--school-teal); font-size: 8px; }
        .school-events { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-top: 1px solid #dfe3e5; border-bottom: 1px solid #dfe3e5; }
        .school-event {
            display: flex;
            min-height: 150px;
            align-items: center;
            gap: 20px;
            padding: 25px;
            border: 0;
            border-left: 1px solid #dfe3e5;
            color: #203b50;
            text-align: left;
            background: #fff;
        }
        .school-event:last-child { border-right: 1px solid #dfe3e5; }
        .school-event:hover { background: #f8f6f0; }
        .school-event-date {
            display: flex;
            width: 55px;
            height: 66px;
            flex: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: var(--school-teal);
            font-size: 7px;
            letter-spacing: 1px;
        }
        .school-event:nth-child(2) .school-event-date { color: #1c3549; background: var(--school-gold); }
        .school-event:nth-child(3) .school-event-date { background: var(--school-navy); }
        .school-event-date strong { font: 600 25px/1 'Cormorant Garamond', serif; }
        .school-event small { color: #309086; font-size: 6.5px; letter-spacing: 1px; }
        .school-event h3 { margin: 6px 0; font: 600 16px 'Cormorant Garamond', serif; }
        .school-event p { margin: 0; color: #8a969e; font-size: 7.5px; }

        .public-footer { padding: 55px max(6vw, 60px) 18px; color: #fff; background: #102b40; }
        .footer-top { display: grid; max-width: 1250px; grid-template-columns: 1.5fr 1fr 1fr 1.2fr; gap: 45px; margin: 0 auto; }
        .footer-logo { margin-bottom: 18px; }
        .footer-intro p { max-width: 260px; color: #b3c1cd; font-size: 10px; line-height: 1.8; }
        .footer-column h2 { margin: 7px 0 17px; color: #fff; font: 600 19px 'Cormorant Garamond', serif; }
        .footer-column a,
        .footer-column p { display: block; margin: 0 0 11px; color: #b3c1cd; font-size: 9px; line-height: 1.8; }
        .footer-column a:hover { color: var(--school-gold); }
        .footer-bottom {
            display: flex;
            max-width: 1250px;
            justify-content: space-between;
            gap: 20px;
            margin: 40px auto 0;
            padding-top: 17px;
            border-top: 1px solid #ffffff24;
            color: #98adc4;
            font-size: 8px;
        }

        @media (max-width: 1100px) {
            .home-header { padding-right: 32px; padding-left: 32px; }
            .home-header nav { gap: 18px; }
            .school-pillars { margin-right: 30px; margin-left: 30px; }
            .school-services { grid-template-columns: repeat(3, minmax(0, 1fr)); padding: 0 30px; }
            .school-service:nth-child(4) { border-left: 1px solid var(--school-line); }
            .school-service:nth-child(n+4) { border-top: 1px solid var(--school-line); }
            .school-service:nth-child(3) { border-right: 1px solid var(--school-line); }
            .school-why-copy { padding: 65px 45px; }
        }
        @media (max-width: 900px) {
            .home-header { height: 84px; }
            .school-logo strong { font-size: 30px; }
            .home-header nav { gap: 14px; }
            .home-header nav a { font-size: 8px; }
            .school-hero { height: 670px; }
            .school-hero-copy { left: 40px; }
            .school-hero-copy h1 { font-size: 56px; }
            .school-pillars { grid-template-columns: 1fr; margin: 0; box-shadow: none; }
            .school-pillar { min-height: 130px; }
            .school-welcome { grid-template-columns: 1fr; gap: 55px; padding: 80px 45px; }
            .school-welcome-image { height: 430px; }
            .school-services { grid-template-columns: 1fr 1fr; padding: 0 35px; }
            .school-service:nth-child(3) { border-right: 0; }
            .school-service:nth-child(2n) { border-right: 1px solid var(--school-line); }
            .school-service:nth-child(n+3) { border-top: 1px solid var(--school-line); }
            .school-why { grid-template-columns: 1fr; }
            .school-why-image { min-height: 0; height: 430px; }
            .school-why-copy { padding: 65px 50px; }
            .school-events { grid-template-columns: 1fr; }
            .school-event { border-right: 1px solid #dfe3e5; border-bottom: 1px solid #dfe3e5; }
            .school-event:last-child { border-bottom: 0; }
            .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 30px; }
        }
        @media (max-width: 600px) {
            .home-header {
                height: auto;
                min-height: 102px;
                flex-wrap: wrap;
                align-content: center;
                gap: 0;
                padding: 8px 16px;
                background: linear-gradient(180deg, #0c223ff2 0%, #0c223fc9 100%);
            }
            .home-header--login { min-height: 76px; background: var(--school-navy); }
            .school-logo { min-width: 0; }
            .school-logo strong { font-size: 25px; }
            .school-logo small { font-size: 7px; }
            .header-tools { order: 2; margin-left: auto; }
            .home-header nav {
                display: flex;
                order: 3;
                flex: 1 0 100%;
                justify-content: space-between;
                gap: 14px;
                overflow-x: auto;
                padding-top: 3px;
                scrollbar-width: none;
            }
            .home-header nav a { flex: none; font-size: 7px; white-space: nowrap; }
            .school-login { padding: 0 8px; border: 0; }
            .school-login svg { display: none; }
            .school-hero { height: 620px; }
            .school-hero > img { object-position: 58% center; }
            .school-hero-copy { top: 49%; right: 24px; left: 24px; }
            .school-hero-copy h1 { margin: 18px 0; font-size: 45px; }
            .school-hero-copy > p { max-width: 380px; font-size: 11px; }
            .school-hero-copy > span { font-size: 8px; letter-spacing: 2px; }
            .school-gold-button, .school-ghost-button { padding: 0 13px; font-size: 7.5px; }
            .school-scroll { display: none; }
            .school-pillar { min-height: 125px; padding: 22px; }
            .school-welcome { gap: 40px; padding: 65px 24px; }
            .school-welcome h2, .school-why h2, .school-news h2 { font-size: 35px; }
            .school-welcome-image { height: 350px; }
            .experience-badge { right: -5px; }
            .school-services { grid-template-columns: 1fr; padding: 0 24px; }
            .school-service, .school-service:nth-child(2n), .school-service:nth-child(3) { border-right: 1px solid var(--school-line); }
            .school-service { min-height: 92px; }
            .school-service + .school-service { border-top: 1px solid var(--school-line); }
            .school-why-image { height: 320px; }
            .school-why-copy { padding: 55px 25px; }
            .school-checks { grid-template-columns: 1fr; }
            .school-stats { grid-template-columns: 1fr 1fr; gap: 25px 0; padding: 40px 24px; }
            .school-stats > div:nth-child(3) { grid-column: 1 / -1; border-left: 0; }
            .school-stats > div:nth-child(odd) { border-left: 0; }
            .school-stats > div:last-child { border-right: 0; }
            .school-news { padding: 70px 24px; }
            .school-event { gap: 14px; padding: 20px 14px; }
            .public-footer { padding: 45px 25px 18px; }
            .footer-top { grid-template-columns: 1fr 1fr; gap: 28px 20px; }
            .footer-intro { grid-column: 1 / -1; }
            .footer-bottom { flex-direction: column; margin-top: 25px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
        }

        .home-site:not(.login-site) .home-header .school-logo strong { font-size: 44px; }
        .home-site:not(.login-site) .school-hero-copy h1 { font-size: 72px; }
        @media (max-width: 900px) {
            .home-site:not(.login-site) .home-header .school-logo strong { font-size: 36px; }
            .home-site:not(.login-site) .school-hero-copy h1 { font-size: 60px; }
        }
        @media (max-width: 600px) {
            .home-site:not(.login-site) .home-header .school-logo strong { font-size: 29px; }
            .home-site:not(.login-site) .school-hero-copy h1 { font-size: 48px; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="home-site min-h-screen bg-white{{ request()->routeIs('login') ? ' login-site' : '' }}">
    @yield('content')
</div>
</body>
</html>
