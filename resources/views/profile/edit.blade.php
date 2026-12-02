
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-fuchsia-600">
                EVENTPREDICT · ESPACE PERSONNEL
            </p>
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                Mon profil
            </h2>
            <p class="text-sm text-gray-500">
                Gérez vos informations personnelles et la sécurité de votre compte.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 sm:py-12">
        <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Présentation du compte --}}
            <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-fuchsia-700
                        via-fuchsia-600 to-violet-600 shadow-lg">
                <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:p-8">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center
                                rounded-2xl bg-white/15 text-2xl font-bold text-white
                                ring-1 ring-white/30">
                        {{ strtoupper(mb_substr($user->prenom ?? '', 0, 1)) }}{{ strtoupper(mb_substr($user->nom ?? '', 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-fuchsia-100">
                            Bienvenue dans votre espace personnel
                        </p>
                        <h1 class="mt-1 break-words text-2xl font-bold text-white">
                            {{ $user->prenom }} {{ $user->nom }}
                        </h1>
                        <p class="mt-1 break-all text-sm text-fuchsia-100">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="self-start rounded-full bg-white/15 px-3 py-1.5
                                text-xs font-semibold text-white ring-1 ring-white/20
                                sm:self-center">
                        Mon compte
                    </div>
                </div>
            </div>

            {{-- Informations personnelles --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200
                            bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                    rounded-xl bg-fuchsia-50 text-xl text-fuchsia-600">
                            <span aria-hidden="true">♙</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Informations personnelles
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Modifiez votre identité et vos coordonnées.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            {{-- Sécurité --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200
                            bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                    rounded-xl bg-emerald-50 text-xl text-emerald-600">
                            <span aria-hidden="true">♧</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Sécurité du compte
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Changez votre mot de passe pour protéger votre compte.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            {{-- Suppression --}}
            <!-- <section class="overflow-hidden rounded-2xl border border-red-200
                            bg-white shadow-sm">
                <div class="border-b border-red-100 bg-red-50/70 px-6 py-5 sm:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                    rounded-xl bg-red-100 text-xl text-red-600">
                            <span aria-hidden="true">!</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-red-800">
                                Zone de danger
                            </h3>
                            <p class="mt-1 text-sm text-red-700">
                                La suppression du compte est une action définitive.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                   {{-- @include('profile.partials.delete-user-form') --}}
                </div>
            </section>-->

            <p class="pb-2 text-center text-xs text-gray-400">
                EventPredict · Gérez vos informations en toute sécurité.
            </p>
        </div>
    </div>
</x-app-layout>
