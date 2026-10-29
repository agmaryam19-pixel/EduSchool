        <section class="bg-[#f6f1e7] py-20 md:py-24" id="contact" aria-labelledby="contact-title">
            <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-6 md:grid-cols-[.9fr_1.1fr] md:px-8 lg:gap-16">
                <div class="flex flex-col justify-center">
                    <span class="school-kicker">NOUS CONTACTER</span>
                    <h2 id="contact-title" class="mt-4 font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight text-[#17334a] sm:text-5xl">Une question ?<br>Écrivez-nous.</h2>
                    <div class="school-title-line" aria-hidden="true"></div>
                    <p class="max-w-md text-sm leading-7 text-[#788492]">Une question sur les inscriptions, les classes ou la vie scolaire ? Remplissez le formulaire ci-dessous ou retrouvez toutes nos coordonnées sur la page contact.</p>
                    <div class="mt-8 grid gap-4 text-sm text-[#526575] sm:grid-cols-2 md:grid-cols-1 lg:grid-cols-2">
                        <div class="flex items-start gap-3 rounded-xl border border-[#e5dfd3] bg-white/70 p-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#eaf5f3] text-[#2e8c84]" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                            </span>
                            <span><strong class="block text-xs font-bold uppercase tracking-wide text-[#122f47]">Adresse</strong><small class="mt-1 block text-xs leading-5 text-[#788492]">24 avenue des Écoles<br>MARROC.CASABLANCA</small></span>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-[#e5dfd3] bg-white/70 p-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#fbf3e3] text-[#9b772f]" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M7 4h3l1.5 4-2 1.5a13 13 0 0 0 5 5l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10.7 19 5 13.3 5 6c0-1.1.9-2 2-2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                            </span>
                            <span><strong class="block text-xs font-bold uppercase tracking-wide text-[#122f47]">Téléphone</strong><small class="mt-1 block text-xs leading-5 text-[#788492]"><a class="hover:text-[#2e8c84]" href="tel:+212622929598">06 22 92 95 98</a></small></span>
                        </div>
                    </div>
                    <a href="{{ url('/#contact') }}" class="mt-6 inline-flex w-fit items-center gap-2 text-xs font-bold uppercase tracking-wide text-[#276f68] transition hover:text-[#122f47]">Voir la page contact <span aria-hidden="true">→</span></a>
                </div>

                <div class="rounded-2xl border border-[#e5dfd3] bg-white p-6 shadow-[0_18px_45px_#1b334610] sm:p-8">
                    @include('contact.partials.form')
                </div>
            </div>
        </section>
