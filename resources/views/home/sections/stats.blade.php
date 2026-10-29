        <section class="school-stats grid grid-cols-2 md:grid-cols-3" aria-label="EduSchool en chiffres">
            <div><strong>{{ number_format($nombreEleves, 0, ',', ' ') }}</strong><span>ÉLÈVES</span></div>
            <div><strong>{{ number_format($nombreProfesseurs, 0, ',', ' ') }}</strong><span>PROFESSEURS</span></div>
            <div><strong>{{ number_format($nombreClasses, 0, ',', ' ') }}</strong><span>CLASSES</span></div>
        </section>
