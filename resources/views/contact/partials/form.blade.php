                    @if (session('success'))
                        <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-[#bcd9d3] bg-[#eaf5f3] px-4 py-4 text-sm text-[#276f68]">
                            <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-[#2e8c84]" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="m5 12 4.2 4L19 6.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span><strong class="block font-bold">Message envoyé</strong><span class="mt-1 block leading-6">{{ session('success') }}</span></span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mb-6 rounded-xl border border-[#ead4d0] bg-[#fff4f2] px-4 py-3 text-sm font-semibold text-[#a95750]">
                            Veuillez corriger les erreurs ci-dessous avant de renvoyer le formulaire.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="grid gap-5">
                        @csrf

                        <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                            <label for="site_web">Site web</label>
                            <input id="site_web" type="text" name="site_web" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="nom_complet" class="mb-2 block text-xs font-bold uppercase tracking-wide text-[#31485b]">Nom complet <span class="text-[#b6534d]">*</span></label>
                                <input id="nom_complet" type="text" name="nom_complet" value="{{ old('nom_complet') }}" required maxlength="255" autocomplete="name" @error('nom_complet') aria-invalid="true" aria-describedby="nom_complet-error" @enderror class="min-h-12 w-full rounded-lg border border-[#dce2e5] bg-[#fbfaf7] px-4 text-sm text-[#203b50] outline-none transition placeholder:text-[#aeb8bf] focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20">
                                @error('nom_complet')
                                    <p id="nom_complet-error" class="mt-2 text-xs font-semibold text-[#b6534d]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-xs font-bold uppercase tracking-wide text-[#31485b]">Adresse e-mail <span class="text-[#b6534d]">*</span></label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="min-h-12 w-full rounded-lg border border-[#dce2e5] bg-[#fbfaf7] px-4 text-sm text-[#203b50] outline-none transition placeholder:text-[#aeb8bf] focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20">
                                @error('email')
                                    <p id="email-error" class="mt-2 text-xs font-semibold text-[#b6534d]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="telephone" class="mb-2 block text-xs font-bold uppercase tracking-wide text-[#31485b]">Téléphone / WhatsApp <span class="font-medium normal-case tracking-normal text-[#8b96a1]">(facultatif)</span></label>
                                <input id="telephone" type="tel" name="telephone" value="{{ old('telephone') }}" maxlength="30" autocomplete="tel" inputmode="tel" placeholder="+212 6 00 00 00 00" @error('telephone') aria-invalid="true" aria-describedby="telephone-error" @enderror class="min-h-12 w-full rounded-lg border border-[#dce2e5] bg-[#fbfaf7] px-4 text-sm text-[#203b50] outline-none transition placeholder:text-[#aeb8bf] focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20">
                                @error('telephone')
                                    <p id="telephone-error" class="mt-2 text-xs font-semibold text-[#b6534d]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sujet" class="mb-2 block text-xs font-bold uppercase tracking-wide text-[#31485b]">Sujet du message <span class="text-[#b6534d]">*</span></label>
                                <input id="sujet" type="text" name="sujet" value="{{ old('sujet') }}" required maxlength="255" @error('sujet') aria-invalid="true" aria-describedby="sujet-error" @enderror class="min-h-12 w-full rounded-lg border border-[#dce2e5] bg-[#fbfaf7] px-4 text-sm text-[#203b50] outline-none transition placeholder:text-[#aeb8bf] focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20">
                                @error('sujet')
                                    <p id="sujet-error" class="mt-2 text-xs font-semibold text-[#b6534d]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="mb-2 block text-xs font-bold uppercase tracking-wide text-[#31485b]">Message détaillé <span class="text-[#b6534d]">*</span></label>
                            <textarea id="message" name="message" rows="6" required maxlength="5000" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror class="w-full rounded-lg border border-[#dce2e5] bg-[#fbfaf7] px-4 py-3 text-sm leading-6 text-[#203b50] outline-none transition placeholder:text-[#aeb8bf] focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20">{{ old('message') }}</textarea>
                            @error('message')
                                <p id="message-error" class="mt-2 text-xs font-semibold text-[#b6534d]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <button type="submit" class="school-gold-button">Envoyer le message</button>
                            <p class="text-xs leading-5 text-[#8b96a1]">Les champs marqués d’un astérisque sont obligatoires. Votre numéro reste facultatif.</p>
                        </div>
                    </form>
