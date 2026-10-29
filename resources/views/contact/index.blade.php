@extends('layouts.public')

@section('page-title', 'Contact | EduSchool')
@section('page-description', 'Contactez EduSchool pour toute question sur les inscriptions, les classes ou la vie scolaire.')

@section('content')
    @include('home.sections.header')

    <main>
        <section class="relative overflow-hidden bg-[#122f47] pb-20 pt-36 text-white sm:pt-40 lg:pb-24 lg:pt-44" aria-labelledby="contact-page-title">
            <div class="pointer-events-none absolute -right-24 top-24 h-72 w-72 rounded-full border border-[#d9b36c]/25" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -left-20 bottom-0 h-64 w-64 rounded-full bg-[#2e8c84]/20 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-1/3 top-0 h-40 w-40 rounded-full bg-[#d9b36c]/10 blur-2xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-6xl px-6 md:px-8">
                <nav class="mb-8 flex flex-wrap items-center gap-2 text-[10px] font-bold uppercase tracking-[.18em] text-white/60" aria-label="Fil d’Ariane">
                    <a href="{{ url('/') }}" class="transition hover:text-[#e6c786]">Accueil</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-[#e6c786]" aria-current="page">Contact</span>
                </nav>

                <div class="grid gap-10 lg:grid-cols-[1.15fr_.85fr] lg:items-end">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#e6c786]">Nous sommes à votre écoute</p>
                        <h1 id="contact-page-title" class="mt-4 max-w-2xl font-['Cormorant_Garamond'] text-5xl font-semibold leading-[.95] tracking-tight sm:text-6xl lg:text-7xl">Parlons de votre<br><span class="text-[#e6c786]">projet scolaire.</span></h1>
                        <p class="mt-6 max-w-xl text-sm leading-7 text-white/75">Une question sur les inscriptions, l’organisation des classes ou la vie scolaire ? Écrivez-nous ou contactez directement l’administration d’EduSchool.</p>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm sm:p-6">
                        <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#e6c786]">Accueil administratif</p>
                        <div class="mt-4 space-y-3 text-sm">
                            <a href="tel:+212622929598" class="flex items-center gap-3 rounded-xl bg-white/10 px-3 py-3 transition hover:bg-white/15">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#2e8c84] text-white" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M7 4h3l1.5 4-2 1.5a13 13 0 0 0 5 5l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10.7 19 5 13.3 5 6c0-1.1.9-2 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                                </span>
                                <span><small class="block text-[10px] font-semibold uppercase tracking-wide text-white/55">Téléphone</small><strong class="mt-0.5 block text-sm font-semibold text-white">06 22 92 95 98</strong></span>
                            </a>
                            <a href="mailto:contactEduschool@gamil.com" class="flex items-center gap-3 rounded-xl bg-white/10 px-3 py-3 transition hover:bg-white/15">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#d9b36c] text-[#122f47]" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4V6Z" stroke="currentColor" stroke-width="1.6"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                <span class="min-w-0"><small class="block text-[10px] font-semibold uppercase tracking-wide text-white/55">E-mail</small><strong class="mt-0.5 block break-all text-sm font-semibold text-white">contactEduschool@gamil.com</strong></span>
                            </a>
                        </div>
                        <p class="mt-4 text-[11px] leading-5 text-white/55">Réponse sous 24 à 48 heures ouvrées. Aucun message n’est envoyé automatiquement.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-[#f6f1e7] py-16 md:py-20" aria-labelledby="contact-details-title">
            <div class="mx-auto max-w-6xl px-6 md:px-8">
                <div class="mb-10 max-w-2xl">
                    <span class="school-kicker">COORDONNÉES & FORMULAIRE</span>
                    <h2 id="contact-details-title" class="mt-3 font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight text-[#17334a] sm:text-5xl">Un échange simple et direct.</h2>
                    <div class="school-title-line" aria-hidden="true"></div>
                    <p class="text-sm leading-7 text-[#788492]">Choisissez le moyen qui vous convient. Le formulaire est transmis directement à l’administration et chaque demande est suivie par notre équipe.</p>
                </div>

                <div class="grid gap-8 lg:grid-cols-[.82fr_1.18fr] lg:gap-10">
                    <aside class="space-y-4" aria-label="Moyens de contact">
                        <div class="rounded-2xl border border-[#e5dfd3] bg-white p-5 shadow-[0_12px_30px_#1b334610]">
                            <div class="flex items-start gap-4">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#eaf5f3] text-[#2e8c84]" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                                </span>
                                <div><h3 class="font-['Cormorant_Garamond'] text-xl font-semibold text-[#122f47]">Adresse</h3><p class="mt-1 text-sm leading-6 text-[#647187]">24 avenue des Écoles<br>MARROC.CASABLANCA</p></div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-[#e5dfd3] bg-white p-5 shadow-[0_12px_30px_#1b334610]">
                            <div class="flex items-start gap-4">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#fbf3e3] text-[#9b772f]" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M12 8v4l2.5 1.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                </span>
                                <div><h3 class="font-['Cormorant_Garamond'] text-xl font-semibold text-[#122f47]">Délai de réponse</h3><p class="mt-1 text-sm leading-6 text-[#647187]">Nous répondons généralement sous 24 à 48 heures ouvrées.</p></div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-[#dceae6] bg-[#eaf5f3] p-5">
                            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#276f68]">Bon à savoir</p>
                            <p class="mt-2 text-sm leading-6 text-[#456175]">Pour faciliter le suivi, indiquez un sujet précis et, si vous le souhaitez, votre numéro WhatsApp. L’administration pourra vous répondre par e-mail ou par WhatsApp.</p>
                        </div>
                    </aside>

                    <div class="rounded-2xl border border-[#e5dfd3] bg-white p-6 shadow-[0_18px_45px_#1b334610] sm:p-8">
                        @include('contact.partials.form')
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('home.sections.footer')
@endsection
