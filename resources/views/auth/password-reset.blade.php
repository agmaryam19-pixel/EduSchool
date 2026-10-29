@extends('layouts.public')

@section('content')
    <main class="flex min-h-screen items-center justify-center bg-[#f6f1e7] px-4 py-12">
        <section class="w-full max-w-lg rounded-xl border border-[#e7e6e1] bg-white p-6 shadow-lg sm:p-9">
            <a href="{{ url('/') }}" class="font-['Cormorant_Garamond'] text-2xl font-bold text-[#122f47]">Edu<span class="text-[#2e8c84]">School</span></a>
            <p class="mt-6 text-xs font-bold uppercase tracking-[.18em] text-[#2e8c84]">Sécurité du compte</p>
            <h1 class="mt-2 font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">Choisir un mot de passe</h1>
            <p class="mt-2 text-sm text-[#788492]">Choisissez un mot de passe d’au moins 8 caractères.</p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <label class="block text-sm font-semibold text-[#344a5d]">Adresse e-mail
                    <input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] px-4 text-sm font-normal outline-none focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('email')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Nouveau mot de passe
                    <input type="password" name="password" required minlength="8" autocomplete="new-password" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] px-4 text-sm font-normal outline-none focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('password')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Confirmer le mot de passe
                    <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] px-4 text-sm font-normal outline-none focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                </label>

                <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#122f47] transition hover:bg-[#e4c281]">Enregistrer mon mot de passe</button>
            </form>
        </section>
    </main>
@endsection
