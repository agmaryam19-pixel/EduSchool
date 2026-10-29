    <footer class="public-footer" id="footer">
        <div class="footer-top grid grid-cols-1 md:grid-cols-4">
            <div class="footer-intro">
                <a class="school-logo footer-logo" href="{{ url('/#accueil') }}"><strong>EduSchool</strong><small>École publique</small></a>
                <p>Une école moderne où chaque élève apprend, grandit et construit son avenir.</p>
            </div>
            <div class="footer-column">
                <h2>Navigation</h2>
                <a href="{{ url('/#accueil') }}">Accueil</a>
                <a href="{{ url('/#apropos') }}">À propos</a>
                <a href="{{ url('/#formations') }}">Nos classes</a>
                <a href="{{ url('/#contact') }}">Contact</a>
                <a href="{{ route('login') }}">Espace personnel</a>
            </div>
            
            <div class="footer-column">
                <h2>Nous contacter</h2>
                <p>24 avenue des Écoles<br>MARROC.CASABLANCA</p>
                <p>0622929598<br>contactEduschool@gamil.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 EduSchool. Tous droits réservés.</span>
            <span>Un établissement tourné vers l’avenir.</span>
        </div>
    </footer>
