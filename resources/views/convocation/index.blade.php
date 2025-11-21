<x-app-layout>
    <div class="p-8">
        <h1 class="text-3xl font-black mb-8 flex items-center">
            <i class="fas fa-file-signature text-indigo-600 mr-4"></i> Mes convocations
        </h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Convocation payée -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-8 border border-green-200 dark:border-green-900">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-2xl font-bold" id="exam-title">Examen Mathématiques</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">Session Décembre 2025</p>
                    </div>
                    <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-4 py-2 rounded-full font-bold text-sm">Payé</span>
                </div>

                <div class="space-y-3 text-gray-700 dark:text-gray-300">
                    <p><i class="fas fa-calendar mr-3"></i> Lundi 15 décembre 2025 • 10h00</p>
                    <p><i class="fas fa-map-marker-alt mr-3"></i> Salle Amphi B12 - Antananarivo</p>
                    <p><i class="fas fa-university mr-3"></i> CNTEMAD Antananarivo</p>
                </div>

                <div class="mt-8 flex gap-4">
                    <a href="{{ route('convocation.generate', 'SHULE-2025-EX123') }}" 
                       class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-bold hover:bg-indigo-700 transition text-center flex items-center justify-center">
                        <i class="fas fa-download mr-2"></i> Télécharger PDF
                    </a>
                    <button class="bg-gray-200 dark:bg-gray-700 px-6 py-4 rounded-2xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        <i class="fas fa-qrcode text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Convocation en attente -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-8 border border-gray-300 dark:border-gray-700 opacity-75">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-2xl font-bold">Session Juin 2026</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">Tous niveaux</p>
                    </div>
                    <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 px-4 py-2 rounded-full font-bold text-sm">En attente</span>
                </div>

                <div class="space-y-3 text-gray-700 dark:text-gray-300">
                    <p><i class="fas fa-clock mr-3"></i> Paiement requis avant le 30 avril 2026</p>
                    <p><i class="fas fa-exclamation-triangle mr-3 text-orange-500"></i> Frais : 200 000 Ar</p>
                </div>

                <div class="mt-8">
                    <button class="w-full bg-gray-400 text-white py-4 rounded-2xl cursor-not-allowed">
                        Bientôt disponible
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>