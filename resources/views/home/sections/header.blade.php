    <header class="home-header flex items-center justify-between{{ request()->routeIs('login') || request()->is('/') ? ' home-header--login' : '' }}{{ request()->is('/') ? ' home-header--fixed' : '' }}">
        <a class="school-logo" href="{{ url('/#accueil') }}" aria-label="EduSchool, accueil">
            <strong>EduSchool</strong>
            <small>École publique</small>
        </a>

        <nav id="home-primary-navigation" aria-label="Navigation principale">
            <a href="{{ url('/#accueil') }}" @if (request()->is('/')) aria-current="page" @endif>Accueil</a>
            <a href="{{ url('/#apropos') }}">À propos</a>
            <a href="{{ url('/#formations') }}">Nos formations</a>
            <a href="{{ url('/#actualites') }}">Actualités</a>
           <a href="{{ url('/#contact') }}">Contact</a>
        </nav>

        @if (request()->is('/'))
            <button class="home-header__toggle" type="button" aria-expanded="false" aria-controls="home-primary-navigation" aria-label="Ouvrir le menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </button>
        @endif

        <div class="header-tools flex items-center">
            <a class="school-login" href="{{ route('login') }}">Connexion
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </header>

