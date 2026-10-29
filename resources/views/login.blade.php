@extends('layouts.public')

@push('styles')
<style>
:root {
            --school-navy: #122f47;
            --school-gold: #d9b36c;
            --school-teal: #2e8c84;
            --school-cream: #f6f1e7;
        }

        * { box-sizing: border-box; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: #203b50;
            background: var(--school-cream);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        button { cursor: pointer; }

        .login-page {
            display: grid;
            min-height: 100vh;
            place-items: center;
            padding: 36px;
            background-image: radial-gradient(circle at 12% 15%, #d9b36c24, transparent 24%), radial-gradient(circle at 92% 88%, #2e8c841c, transparent 25%);
        }
        .login-shell {
            display: grid;
            width: min(1050px, 100%);
            min-height: 620px;
            grid-template-columns: .92fr 1.08fr;
            overflow: hidden;
            border: 1px solid #e6e2d9;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 24px 70px #122f4718;
        }
        .login-brand-panel {
            position: relative;
            display: flex;
            min-height: 620px;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 42px;
            color: #fff;
            background: var(--school-navy);
        }
        .login-brand-panel::before {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, #0c223f78 0%, #0c223fb8 55%, #0c223fee 100%);
            content: '';
        }
        .login-brand-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 55% center;
            opacity: .48;
        }
        .login-brand-content, .login-brand-bottom { position: relative; z-index: 1; }
        .login-logo { display: inline-block; color: #fff; }
        .login-logo strong {
            display: block;
            font: 600 38px/1 'Cormorant Garamond', serif;
            letter-spacing: -1px;
        }
        .login-logo small {
            display: block;
            margin-top: 7px;
            font-size: 10px;
            letter-spacing: 1.5px;
        }
        .brand-rule { width: 42px; height: 2px; margin: 34px 0 22px; background: var(--school-gold); }
        .brand-kicker { color: #e8c985; font-size: 9px; font-weight: 700; letter-spacing: 2.2px; }
        .login-brand-content h1 {
            max-width: 370px;
            margin: 16px 0 14px;
            font: 600 48px/1.02 'Cormorant Garamond', serif;
            letter-spacing: -.7px;
        }
        .login-brand-content p { max-width: 330px; margin: 0; color: #e0e7ec; font-size: 12px; line-height: 1.8; }
        .login-brand-bottom { color: #d2dce4; font-size: 9px; letter-spacing: .4px; }

        .login-form-panel { display: flex; flex-direction: column; padding: 38px 62px 44px; }
        .login-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-end;
            color: #647187;
            font-size: 10px;
            font-weight: 600;
        }
        .login-back:hover { color: var(--school-teal); }
        .login-form-content { width: min(390px, 100%); margin: auto; padding: 28px 0; }
        .login-form-content .eyebrow { color: var(--school-teal); font-size: 8px; font-weight: 800; letter-spacing: 2px; }
        .login-form-content h2 {
            margin: 10px 0 5px;
            color: var(--school-navy);
            font: 600 43px/1.05 'Cormorant Garamond', serif;
        }
        .login-intro { margin: 0 0 30px; color: #84909c; font-size: 11px; line-height: 1.7; }
        .login-field { display: block; margin-bottom: 19px; }
        .login-field > span { display: block; margin-bottom: 8px; color: #31485b; font-size: 10px; font-weight: 700; }
        .login-field input {
            display: block;
            width: 100%;
            height: 47px;
            padding: 0 14px;
            border: 1px solid #dce2e5;
            border-radius: 5px;
            outline: 0;
            color: #203b50;
            background: #fff;
            font-size: 11px;
            transition: border-color .18s, box-shadow .18s;
        }
        .login-field input::placeholder { color: #aeb8bf; }
        .login-field input:focus { border-color: var(--school-teal); box-shadow: 0 0 0 3px #2e8c841c; }
        .login-options { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 3px 0 24px; }
        .remember-option { display: inline-flex; align-items: center; gap: 8px; color: #647187; font-size: 9px; }
        .remember-option input { width: 14px; height: 14px; margin: 0; accent-color: var(--school-teal); }
        .login-submit {
            display: inline-flex;
            width: 100%;
            height: 46px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 4px;
            color: #1b3143;
            background: var(--school-gold);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            transition: background-color .18s;
        }
        .login-submit:hover { background: #e4c281; }
        .login-footer-note { margin: 23px 0 0; color: #9aa4ad; font-size: 8px; line-height: 1.7; text-align: center; }

        @media (max-width: 760px) {
            .login-page { padding: 20px; }
            .login-shell { max-width: 540px; grid-template-columns: 1fr; }
            .login-brand-panel { min-height: 230px; padding: 26px 30px; }
            .login-logo strong { font-size: 30px; }
            .brand-rule { margin: 20px 0 13px; }
            .login-brand-content h1 { max-width: 440px; margin: 9px 0; font-size: 34px; }
            .login-brand-content p { max-width: 440px; font-size: 10px; }
            .login-brand-bottom { margin-top: 24px; font-size: 8px; }
            .login-form-panel { min-height: 440px; padding: 25px 34px 34px; }
            .login-form-content { padding: 24px 0; }
        }
        @media (max-width: 420px) {
            .login-page { padding: 0; background: #fff; }
            .login-shell { min-height: 100vh; border: 0; border-radius: 0; box-shadow: none; }
            .login-brand-panel { min-height: 190px; padding: 22px 24px; }
            .login-brand-content h1 { font-size: 30px; }
            .login-form-panel { min-height: 0; padding: 22px 24px 34px; }
            .login-back { font-size: 9px; }
            .login-form-content { padding: 20px 0; }
            .login-form-content h2 { font-size: 38px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
</style>
@endpush

@section('content')
    @include('home.sections.header')

<main class="login-page min-h-screen grid place-items-center">
    <div class="login-shell grid w-full">
        <section class="login-brand-panel relative overflow-hidden" aria-label="EduSchool">
            <img class="login-brand-image" src="https://cdn.create.vista.com/api/media/small/676600240/stock-photo-boy-girl-stand-front-blackboard-bright-lively-classroom-setting" alt="Des élèves apprennent ensemble dans une salle de classe">
            <div class="login-brand-content">
                <a class="login-logo" href="{{ url('/') }}" aria-label="EduSchool, revenir à l’accueil">
                    <strong>EduSchool</strong>
                    <small>École publique</small>
                </a>
                <div class="brand-rule" aria-hidden="true"></div>
                <span class="brand-kicker">APPRENDRE · GRANDIR · RÉUSSIR</span>
                <h1>Bienvenue dans votre espace.</h1>
                <p>Retrouvez les informations scolaires et les services EduSchool depuis votre espace personnel.</p>
            </div>
            <div class="login-brand-bottom">Un établissement tourné vers l’avenir.</div>
        </section>

        <section class="login-form-panel" aria-labelledby="login-title">
            <a class="login-back" href="{{ url('/') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5m6 7-7-7 7-7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Retour à l’accueil
            </a>

            <div class="login-form-content">
                <span class="eyebrow">ESPACE PERSONNEL</span>
                <h2 id="login-title">Connexion</h2>
                <p class="login-intro">Connectez-vous à votre compte EduSchool.</p>

                <form method="POST" action="{{ route('login.authenticate') }}" aria-labelledby="login-title">
                    @csrf

                    @if ($errors->any())
                        <div role="alert" style="margin-bottom: 18px; padding: 12px 14px; border: 1px solid #f0d4d0; border-radius: 5px; color: #9b4942; background: #fff5f3; font-size: 10px; line-height: 1.6;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <label class="login-field">
                        <span>Adresse e-mail</span>
                        <input type="email" name="email" placeholder="exemple@eduschool.fr" autocomplete="off" required>
                    </label>

                    <label class="login-field">
                        <span>Mot de passe</span>
                        <input type="password" name="password" placeholder="Votre mot de passe" autocomplete="new-password" required>
                    </label>

                    <div class="login-options">
                        <label class="remember-option">
                            <input type="checkbox" name="remember" value="1">
                            <span>Se souvenir de moi</span>
                        </label>
                    </div>

                    <button class="login-submit" type="submit">Se connecter
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>

                <p class="login-footer-note">Vos informations restent réservées à votre espace EduSchool.</p>
            </div>
        </section>
    </div>
</main>

    @include('home.sections.footer')
@endsection
