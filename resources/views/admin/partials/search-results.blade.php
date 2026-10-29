@if ($recherche === '')
    <section class="rounded-2xl border border-[#dceae6] bg-[#eaf5f3] p-5 text-sm text-[#647187]" role="status">
        Commencez à saisir un nom, un matricule, une classe ou une matière.
    </section>
@elseif ($nombreResultats === 0)
    <section class="rounded-2xl border border-[#e9e3d8] bg-white px-5 py-10 text-center shadow-sm" role="status">
        <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#fbf3e3] text-xl text-[#9b772f]" aria-hidden="true">!</span>
        <h2 class="mt-4 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Aucun résultat trouvé</h2>
        <p class="mt-2 text-sm text-[#788492]">Essayez un nom, un matricule, un code de matière ou une information de classe.</p>
    </section>
@else
    <section class="mb-6 rounded-2xl border border-[#dceae6] bg-[#eaf5f3] p-4 sm:p-5" aria-label="Résumé des résultats">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm font-semibold text-[#122f47]">{{ $nombreResultats }} résultat(s) affiché(s)</p>
            <p class="text-xs text-[#647187]">Maximum 10 résultats par catégorie</p>
        </div>
        <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
            <span class="rounded-full bg-white px-3 py-1.5 text-[#276f68]">Élèves : {{ $eleves->count() }}</span>
            <span class="rounded-full bg-white px-3 py-1.5 text-[#806326]">Professeurs : {{ $professeurs->count() }}</span>
            <span class="rounded-full bg-white px-3 py-1.5 text-[#52789c]">Classes : {{ $classes->count() }}</span>
            <span class="rounded-full bg-white px-3 py-1.5 text-[#886caa]">Matières : {{ $matieres->count() }}</span>
        </div>
    </section>

    <div class="grid gap-4 xl:grid-cols-2">
        @if ($eleves->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-[#e9e3d8] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efeee9] px-5 py-4">
                    <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Élèves</h2>
                    <span class="rounded-full bg-[#eaf5f3] px-3 py-1 text-xs font-semibold text-[#276f68]">{{ $eleves->count() }}</span>
                </div>
                <ul class="divide-y divide-[#efeee9] px-5">
                    @foreach ($eleves as $eleve)
                        <li><a href="{{ route('admin.eleves.show', $eleve->id) }}" class="group flex min-h-16 items-center justify-between gap-3 py-3 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2e8c84]"><span class="min-w-0"><strong class="block truncate text-sm text-[#344a5d] group-hover:text-[#276f68]">{{ $eleve->prenom }} {{ $eleve->nom }}</strong><small class="mt-1 block text-xs text-[#788492]">Matricule : {{ $eleve->identifiant }}</small></span><span class="shrink-0 text-xs font-semibold text-[#276f68]">Voir la fiche <span aria-hidden="true">→</span></span></a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($professeurs->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-[#e9e3d8] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efeee9] px-5 py-4"><h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Professeurs</h2><span class="rounded-full bg-[#fbf3e3] px-3 py-1 text-xs font-semibold text-[#806326]">{{ $professeurs->count() }}</span></div>
                <ul class="divide-y divide-[#efeee9] px-5">
                    @foreach ($professeurs as $professeur)
                        <li><a href="{{ route('professeurs.show', $professeur->id) }}" class="group flex min-h-16 items-center justify-between gap-3 py-3 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2e8c84]"><span class="min-w-0"><strong class="block truncate text-sm text-[#344a5d] group-hover:text-[#276f68]">{{ $professeur->prenom }} {{ $professeur->nom }}</strong><small class="mt-1 block text-xs text-[#788492]">{{ $professeur->specialite ?: 'Spécialité non renseignée' }}</small></span><span class="shrink-0 text-xs font-semibold text-[#276f68]">Voir la fiche <span aria-hidden="true">→</span></span></a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($classes->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-[#e9e3d8] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efeee9] px-5 py-4"><h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Classes</h2><span class="rounded-full bg-[#edf1f6] px-3 py-1 text-xs font-semibold text-[#52789c]">{{ $classes->count() }}</span></div>
                <ul class="divide-y divide-[#efeee9] px-5">
                    @foreach ($classes as $classe)
                        <li><a href="{{ route('admin.classes.show', $classe->id) }}" class="group flex min-h-16 items-center justify-between gap-3 py-3 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2e8c84]"><span class="min-w-0"><strong class="block truncate text-sm text-[#344a5d] group-hover:text-[#276f68]">{{ $classe->nom }}</strong><small class="mt-1 block truncate text-xs text-[#788492]">{{ $classe->niveau }}@if($classe->annee_scolaire) · {{ $classe->annee_scolaire }}@endif @if($classe->salle) · Salle {{ $classe->salle }}@endif</small></span><span class="shrink-0 text-xs font-semibold text-[#276f68]">Voir la fiche <span aria-hidden="true">→</span></span></a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($matieres->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-[#e9e3d8] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efeee9] px-5 py-4"><h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Matières</h2><span class="rounded-full bg-[#f2eef8] px-3 py-1 text-xs font-semibold text-[#886caa]">{{ $matieres->count() }}</span></div>
                <ul class="divide-y divide-[#efeee9] px-5">
                    @foreach ($matieres as $matiere)
                        <li><a href="{{ route('matieres.show', $matiere->id) }}" class="group flex min-h-16 items-center justify-between gap-3 py-3 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2e8c84]"><span class="min-w-0"><strong class="block truncate text-sm text-[#344a5d] group-hover:text-[#276f68]">{{ $matiere->nom }}</strong><small class="mt-1 block truncate text-xs text-[#788492]">Code : {{ $matiere->code }} · {{ $matiere->statut }}</small></span><span class="shrink-0 text-xs font-semibold text-[#276f68]">Voir la fiche <span aria-hidden="true">→</span></span></a></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endif
