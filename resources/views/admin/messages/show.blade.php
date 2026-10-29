@extends('layouts.admin')

@section('page-title', 'Détail du message')
@section('page-description', 'Détail d’un message de contact EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Messages de contact</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Détail du message</h1>
        </div>
        <a href="{{ route('admin.messages.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">
            <span aria-hidden="true">←</span> Retour à la liste
        </a>
    </header>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-md border border-[#bcd9d3] bg-[#eaf5f3] px-4 py-3 text-sm font-semibold text-[#276f68]">{{ session('success') }}</div>
    @endif

    <section class="mb-6 overflow-hidden rounded-xl bg-[#122f47] text-white shadow-[0_18px_45px_#1b334620]" aria-label="Résumé du message">
        <div class="h-1.5 bg-[#d9b36c]"></div>
        <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">{{ $contactMessage->created_at->format('d/m/Y à H:i') }}</p>
                <h2 class="mt-2 break-words font-['Cormorant_Garamond'] text-3xl font-semibold leading-tight sm:text-4xl">{{ $contactMessage->sujet }}</h2>
                <p class="mt-2 text-sm text-white/75">{{ $contactMessage->nom_complet }} · {{ $contactMessage->email }}</p>
            </div>
            <div class="w-full rounded-xl border border-white/20 bg-white/10 px-5 py-4 sm:w-auto sm:min-w-[260px]">
                <p class="text-[10px] font-bold uppercase tracking-widest text-white/65">Statut actuel</p>
                <p class="mt-2 inline-flex rounded-full bg-[#e6c786] px-3 py-1 text-xs font-bold text-[#122f47]">{{ $contactMessage->statut }}</p>

                <div class="mt-4 grid gap-2">
                    @if ($emailReplyUrl)
                        <a href="{{ $emailReplyUrl }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-white px-4 text-xs font-bold text-[#122f47] transition hover:bg-[#f6f1e7]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16v12H4V6Z" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Répondre par e-mail
                        </a>
                    @endif

                    @if ($whatsappUrl)
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-[#25d366] px-4 text-xs font-bold text-[#0b3b24] transition hover:bg-[#5ee28d]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.4-4.1A8 8 0 1 1 20 11.6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.7 8.5c.3-.5.6-.5.9-.5h.6c.2 0 .4.1.5.4l.7 1.5c.1.2.1.4-.1.6l-.5.6c-.1.1-.2.3-.1.5.4.8 1.1 1.5 2 1.9.2.1.4 0 .5-.1l.6-.7c.2-.2.4-.2.6-.1l1.5.7c.3.1.4.3.4.5v.6c0 .3 0 .6-.5.9-.5.3-1.2.5-2 .3-1.2-.3-2.6-1-3.8-2.2-1.2-1.2-1.9-2.6-2.2-3.8-.2-.8 0-1.5.3-2Z" fill="currentColor"/></svg>
                            Répondre par WhatsApp
                        </a>
                    @endif
                </div>

                <p class="mt-3 max-w-[250px] text-[10px] leading-4 text-white/55">
                    @if ($emailReplyUrl || $whatsappUrl)
                        Ces boutons ouvrent votre messagerie ou WhatsApp avec un texte prérempli. Aucun message n’est envoyé automatiquement.
                    @else
                        Aucune coordonnée de réponse n’est disponible pour ce message.
                    @endif
                </p>
            </div>
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-[1.5fr_.8fr]">
        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="message-content-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">01</span>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Contenu</p>
                    <h3 id="message-content-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Message reçu</h3>
                </div>
            </div>
            <p class="whitespace-pre-line text-sm leading-7 text-[#344a5d]">{{ $contactMessage->message }}</p>
        </section>

        <aside class="space-y-6">
            <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-6" aria-labelledby="message-status-title">
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#9b772f]">Suivi</p>
                <h3 id="message-status-title" class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Changer le statut</h3>

                <form method="POST" action="{{ route('admin.messages.statut.update', $contactMessage->id) }}" class="mt-5">
                    @csrf
                    @method('PATCH')
                    <label for="statut" class="mb-2 block text-xs font-bold uppercase tracking-wide text-[#31485b]">Statut</label>
                    <select id="statut" name="statut" class="min-h-11 w-full rounded-lg border border-[#dce2e5] bg-[#fbfaf7] px-3 text-sm text-[#203b50] outline-none focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/20">
                        @foreach ($statuts as $statut)
                            <option value="{{ $statut }}" @if ($contactMessage->statut === $statut) selected @endif>{{ $statut }}</option>
                        @endforeach
                    </select>
                    @error('statut')
                        <p class="mt-2 text-xs font-semibold text-[#b6534d]">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Mettre à jour</button>
                </form>
            </section>

            <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-6" aria-labelledby="message-sender-title">
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Expéditeur</p>
                <h3 id="message-sender-title" class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Coordonnées</h3>
                <dl class="mt-4 space-y-4">
                    <div><dt class="text-xs text-[#788492]">Nom complet</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $contactMessage->nom_complet }}</dd></div>
                    <div><dt class="text-xs text-[#788492]">Adresse e-mail</dt><dd class="mt-1 break-all text-sm font-semibold text-[#203b50]">{{ $contactMessage->email }}</dd></div>
                    <div><dt class="text-xs text-[#788492]">Téléphone / WhatsApp</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $contactMessage->telephone ?: 'Non renseigné' }}</dd></div>
                    <div><dt class="text-xs text-[#788492]">Sujet</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $contactMessage->sujet }}</dd></div>
                    <div><dt class="text-xs text-[#788492]">Date de réception</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $contactMessage->created_at->format('d/m/Y à H:i') }}</dd></div>
                    <div><dt class="text-xs text-[#788492]">Statut</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $contactMessage->statut }}</dd></div>
                </dl>
            </section>
        </aside>
    </div>
</main>
@endsection
