    <header class="home-header flex items-center justify-between{{ request()->routeIs('login') ? ' home-header--login' : '' }}">
        <a class="school-logo" href="{{ url('/#accueil') }}" aria-label="EduSchool, accueil">
            <strong>EduSchool</strong>
            <small>École publique</small>
        </a>

        <nav aria-label="Navigation principale">
            <a href="{{ url('/#accueil') }}" @if (request()->is('/')) aria-current="page" @endif>Accueil</a>
            <a href="{{ url('/#apropos') }}">À propos</a>
            <a href="{{ url('/#formations') }}">Nos formations</a>
            <a href="{{ url('/#actualites') }}">Actualités</a>
           <a href="{{ url('/#contact') }}" @if (request()->is('/')) aria-current="page" @endif>Contact</a>
        </nav>

        <div class="header-tools flex items-center">
            <a class="school-login" href="{{ route('login') }}">Connexion
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </header>

