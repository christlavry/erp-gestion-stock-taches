<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            En attente d'approbation
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-center">
                        <div class="mb-4">
                            <svg class="mx-auto h-12 w-12 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 mb-4">
                            Compte en attente d'activation
                        </h3>

                        <p class="text-gray-600 mb-6">
                            Merci pour votre inscription, <strong>{{ auth()->user()->name }}</strong> !
                        </p>

                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                            <p class="text-yellow-800">
                                ⏳ Votre compte a été créé avec succès. Un administrateur doit maintenant
                                vous attribuer un rôle pour activer votre accès complet à l'application.
                            </p>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <h4 class="font-semibold text-blue-900 mb-2">Informations de votre compte :</h4>
                            <dl class="text-left max-w-md mx-auto">
                                <div class="py-2 flex justify-between">
                                    <dt class="text-blue-700 font-medium">Nom :</dt>
                                    <dd class="text-blue-900">{{ auth()->user()->name }}</dd>
                                </div>
                                <div class="py-2 flex justify-between">
                                    <dt class="text-blue-700 font-medium">Email :</dt>
                                    <dd class="text-blue-900">{{ auth()->user()->email }}</dd>
                                </div>
                                <div class="py-2 flex justify-between">
                                    <dt class="text-blue-700 font-medium">Statut :</dt>
                                    <dd class="text-yellow-600 font-semibold">En attente</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="text-sm text-gray-500">
                            <p class="mb-2">Vous recevrez une notification par email une fois votre compte activé.</p>
                            <p>En attendant, vous pouvez vous déconnecter ou mettre à jour votre profil.</p>
                        </div>

                        <div class="mt-6 flex justify-center gap-4">
                            <a href="{{ route('profile.edit') }}"
                               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Modifier mon profil
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                    Se déconnecter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>