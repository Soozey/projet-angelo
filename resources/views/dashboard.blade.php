<!DOCTYPE html>
<html lang="fr" class="transition-colors duration-300">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portail Étudiant - ShulePay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] } } }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        #sidebar { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        #overlay { transition: opacity 0.3s ease; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition-colors duration-300">

<!-- Overlay -->
<div id="overlay" class="fixed inset-0 bg-black/60 z-40 hidden" onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar – version corrigée et définitive -->
<aside id="sidebar" class="fixed md:relative inset-y-0 left-0 w-64 bg-gradient-to-b from-blue-600 to-blue-800 text-white flex flex-col z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
    <div class="p-6 text-center border-b border-blue-700">
        <h1 class="text-2xl font-black">ShulePay</h1>
        <p class="text-sm opacity-90 mt-1" id="sidebar-subtitle">Portail Étudiant</p>
    </div>
    <nav class="flex-1 px-4 py-6 space-y-2">
        <a href="{{ url('/') }}" class="flex items-center space-x-3 bg-blue-700 px-4 py-3 rounded-lg">
            <i class="fas fa-home"></i><span id="menu-home">Accueil</span>
        </a>
        <a href="#" class="flex items-center space-x-3 hover:bg-blue-700 px-4 py-3 rounded-lg transition"><i class="fas fa-book"></i><span id="menu-courses">Cours</span></a>
        <a href="#" class="flex items-center space-x-3 hover:bg-blue-700 px-4 py-3 rounded-lg transition"><i class="fas fa-money-bill-wave"></i><span id="menu-payments">Paiements</span></a>
        <a href="#" onclick="showConvocations(); closeSidebar(); return false;" class="flex items-center space-x-3 hover:bg-blue-700 px-4 py-3 rounded-lg transition cursor-pointer">
            <i class="fas fa-file-alt"></i><span id="menu-convocations">Convocations</span>
        </a>
        <a href="#" class="flex items-center space-x-3 hover:bg-blue-700 px-4 py-3 rounded-lg transition">
            <i class="fas fa-bell"></i><span>Notifications <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full">3</span></span>
        </a>
        <a href="#" onclick="openSettingsModal(); closeSidebar(); return false;" class="flex items-center space-x-3 hover:bg-blue-700 px-4 py-3 rounded-lg transition cursor-pointer">
            <i class="fas fa-cog"></i><span id="menu-settings">Paramètres</span>
        </a>
    </nav>

    <!-- Profil -->
    <div class="p-4 border-t border-blue-700 relative">
        <label for="user-menu" class="flex items-center space-x-3 cursor-pointer select-none">
            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=6366f1&color=fff" class="w-10 h-10 rounded-full ring-2 ring-white/30">
            <div class="flex-1">
                <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                <p class="text-xs opacity-80">Étudiant</p>
            </div>
            <i class="fas fa-chevron-down text-sm transition-transform peer-checked:rotate-180"></i>
        </label>
        <input type="checkbox" id="user-menu" class="hidden peer">
        <div class="absolute bottom-full left-0 right-0 mb-2 hidden peer-checked:block bg-white dark:bg-gray-800 rounded-lg shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50">
            <a href="#" class="block px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition flex items-center space-x-3">
                <i class="fas fa-user-circle"></i><span id="menu-change-account">Changer de compte</span>
            </a>
            <button type="button" onclick="openLogoutModal(); document.getElementById('user-menu').checked = false;" class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition flex items-center space-x-3">
                <i class="fas fa-sign-out-alt"></i><span id="menu-logout">Déconnexion</span>
            </button>
        </div>
    </div>
</aside>
    <!-- Main content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 px-8 py-4 flex items-center justify-between sticky top-0 z-40">
            <button onclick="toggleSidebar()" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white md:hidden">
                <i class="fas fa-bars text-2xl"></i>
            </button>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white" id="title-dashboard">Tableau de bord</h2>
            <div class="hidden md:block absolute left-1/2 -translate-x-1/2">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                    <input type="text" id="search-input" placeholder="Rechercher étudiant, paiement, convocation..." class="w-96 pl-12 pr-4 py-3 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm">
                </div>
            </div>
            <div class="flex items-center space-x-6">
                <button class="md:hidden text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    <i class="fas fa-search text-xl"></i>
                </button>
                <div class="relative">
                    <i class="fas fa-bell text-gray-600 dark:text-gray-400 text-xl cursor-pointer hover:text-gray-900 dark:hover:text-white"></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold">4</span>
                </div>
            </div>
        </header>

        <!-- Dashboard Page -->
        <div id="dashboard-page" class="p-8 overflow-y-auto flex-1">
            <section class="mb-10">
                <h3 class="text-xl font-bold mb-4 flex items-center text-gray-800 dark:text-white"><i class="fas fa-money-bill-wave text-green-600 mr-3"></i> <span id="title-payments">Paiements</span></h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-red-500">
                        <p class="text-gray-600 dark:text-gray-400" id="pay-this-month">À payer ce mois-ci</p>
                        <p class="text-4xl font-black text-red-600 mt-2">185 000 Ar</p>
                        <button class="mt-4 w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition flex items-center justify-center">
                            <i class="fas fa-mobile-alt mr-2"></i> <span id="pay-mobile-money">Payer avec Mobile Money</span>
                        </button>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <p class="text-gray-600 dark:text-gray-400" id="total-paid">Total payé cette année</p>
                        <p class="text-4xl font-black text-green-600 mt-2">415 000 Ar</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <p class="text-gray-600 dark:text-gray-400" id="next-deadline">Prochaine échéance</p>
                        <p class="text-2xl font-bold mt-2">15 décembre 2025</p>
                    </div>
                </div>
            </section>

            <section class="mb-10">
                <h3 class="text-xl font-bold mb-4 flex items-center text-gray-800 dark:text-white"><i class="fas fa-file-signature text-indigo-600 mr-3"></i> <span id="title-convocations">Convocations</span></h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-green-200 dark:border-green-900">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-lg" id="exam-math">Examen Mathématiques</p>
                                <p class="text-gray-600 dark:text-gray-400" id="convocation-date">Lundi 15 décembre • 10h00</p>
                                <p class="text-gray-600 dark:text-gray-400" id="convocation-location">Salle Amphi B12 - Antananarivo</p>
                            </div>
                            <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm font-bold" id="paid">Payé</span>
                        </div>
                        <button onclick="showConvocations()" class="mt-4 w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 flex items-center justify-center">
                            <i class="fas fa-eye mr-2"></i> <span id="view-convocations">Voir les détails & télécharger</span>
                        </button>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-300 dark:border-gray-700 opacity-75">
                        <p class="font-bold text-lg" id="session-june">Session Juin 2026</p>
                        <p class="text-gray-600 dark:text-gray-400 mt-2" id="payment-pending">Paiement en attente</p>
                        <button class="mt-4 w-full bg-gray-400 text-white py-3 rounded-xl cursor-not-allowed" id="soon-available">Bientôt disponible</button>
                    </div>
                </div>
            </section>

            <section>
                <h3 class="text-xl font-bold mb-4 flex items-center text-gray-800 dark:text-white"><i class="fas fa-book-open text-blue-600 mr-3"></i> <span id="title-courses">Mes cours</span></h3>
                <div class="grid md:grid-cols-4 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 text-center hover:shadow-xl transition">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <p class="font-bold text-gray-800 dark:text-white" id="course-math">Mathématiques</p>
                        <button class="mt-4 text-blue-600 dark:text-blue-400 font-bold">Accéder →</button>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 text-center hover:shadow-xl transition">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl">
                            <i class="fas fa-atom"></i>
                        </div>
                        <p class="font-bold text-gray-800 dark:text-white" id="course-physics">Physique</p>
                        <button class="mt-4 text-blue-600 dark:text-blue-400 font-bold">Accéder →</button>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 text-center hover:shadow-xl transition">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl">
                            <i class="fas fa-flask"></i>
                        </div>
                        <p class="font-bold text-gray-800 dark:text-white" id="course-chemistry">Chimie</p>
                        <button class="mt-4 text-blue-600 dark:text-blue-400 font-bold">Accéder →</button>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 text-center hover:shadow-xl transition">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl">
                            <i class="fas fa-dna"></i>
                        </div>
                        <p class="font-bold text-gray-800 dark:text-white" id="course-biology">Biologie</p>
                        <button class="mt-4 text-blue-600 dark:text-blue-400 font-bold">Accéder →</button>
                    </div>
                </div>
            </section>
        </div>

        <!-- Convocations détaillée -->
         <!-- PAGE CONVOCATIONS DÉTAILLÉE (version finale) -->
         <div id="convocations-page" class="p-8 overflow-y-auto flex-1 hidden">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-3xl font-black mb-10 text-gray-800 dark:text-white flex items-center">
                    <i class="fas fa-file-signature text-indigo-600 mr-4 text-4xl"></i>
                    <span id="convocations-page-title">Mes convocations officielles</span>
                </h2>

                <div class="space-y-12">

                    <!-- Convocation 1 : Payée -->
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border-l-8 border-green-500">
                        <div class="p-10">
                            <div class="flex justify-between items-start mb-8">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-black mb-4" id="convoc1-title">Examen Mathématiques</h3>
                                    <div class="space-y-4 text-lg text-gray-600 dark:text-gray-400">
                                        <p><i class="fas fa-calendar-day mr-3 text-indigo-600"></i><span id="convoc1-date">Lundi 15 décembre 2025 • 10h00 - 13h00</span></p>
                                        <p><i class="fas fa-map-marker-alt mr-3 text-indigo-600"></i><span id="convoc1-location">Salle Amphi B12 - Antananarivo</span></p>
                                        <p><i class="fas fa-clock mr-3 text-indigo-600"></i>Durée : 3 heures • Matières : Algèbre, Géométrie, Analyse</p>
                                        <p><i class="fas fa-info-circle mr-320 text-indigo-600"></i>Présentation obligatoire 30 minutes avant le début</p>
                                    </div>
                                </div>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-6 py-3 rounded-full font-bold text-lg shadow-lg" id="convoc1-status">Payé</span>
                            </div>

                            <button onclick="downloadConvocation('SHULE-2025-MATH-001')" 
        class="group relative w-full overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-1 shadow-2xl transition-all duration-500 hover:shadow-indigo-500/50 hover:scale-[1.02] active:scale-100">
    
    <div class="flex items-center justify-center gap-4 rounded-2xl bg-gray-900 px-8 py-6 text-white transition-all duration-300 group-hover:bg-transparent">
        <div class="relative">
            <i class="fas fa-download text-3xl drop-shadow-lg transition-transform duration-300 group-hover:scale-125"></i>
            <!-- Effet shine au hover -->
            <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"></div>
        </div>
        
        <div class="text-left">
            <div class="text-xl font-black tracking-tight" id="download-convocation-btn">
                Télécharger la convocation officielle
            </div>
            <div class="text-sm font-medium opacity-90">
                PDF sécurisé • QR Code • Signature numérique
            </div>
        </div>
        
        <i class="fas fa-shield-alt text-2xl text-green-400 animate-pulse"></i>
    </div>
</button>

                            <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
                                Document signé numériquement • QR code unique • Vérifiable sur <a href="/verify" class="underline hover:text-indigo-600">shulepay.mg/verify</a>
                            </p>
                        </div>
                    </div>

                    <!-- Convocation 2 : En attente -->
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border-l-8 border-orange-500 opacity-95">
                        <div class="p-10">
                            <h3 class="text-2xl font-black mb-4" id="convoc2-title">Session Juin 2026</h3>
                            <p class="text-lg text-gray-600 dark:text-gray-400 mb-8" id="convoc2-desc">La convocation sera disponible dès validation du paiement</p>
                            <button class="w-full bg-gradient-to-r from-gray-500 to-gray-600 text-white py-6 rounded-2xl cursor-not-allowed font-bold text-xl opacity-80">
                                <i class="fas fa-clock mr-3"></i>
                                <span id="convoc2-btn">En attente de paiement</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bouton Retour -->
                <div class="mt-16 text-center">
                    <button onclick="document.getElementById('convocations-page').classList.add('hidden'); document.getElementById('dashboard-page').classList.remove('hidden'); document.getElementById('title-dashboard').textContent = translations[localStorage.getItem('language') || 'fr'].title_dashboard;" 
                            class="inline-flex items-center px-10 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-2xl font-bold text-lg shadow-xl transition transform hover:scale-105">
                        <i class="fas fa-arrow-left mr-4"></i>
                        Retour au tableau de bord
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modales -->
<div id="settingsModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[9999] hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white" id="settings-title">Paramètres</h3>
            <button onclick="closeSettingsModal()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white" id="dark-mode-label">Mode sombre</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400" id="dark-mode-desc">Réduit la fatigue oculaire la nuit</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="darkModeToggle" class="sr-only peer">
                    <div class="w-14 h-7 bg-gray-300 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-white" id="language-label">Langue</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400" id="language-desc">Choisissez votre langue préférée</p>
                </div>
                <select id="languageSelect" class="bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="fr">Français</option>
                    <option value="mg">Malagasy</option>
                    <option value="en">English</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div id="logoutModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[9999] hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4">
        <div class="text-center mb-6">
            <div class="w-20 h-20 mx-auto bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                <i class="fas fa-sign-out-alt text-4xl text-red-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-6" id="logout-title">Déconnexion</h3>
            <p class="text-gray-600 dark:text-gray-400 mt-3" id="logout-message">Voulez-vous vraiment vous déconnecter ?</p>
        </div>
        <div class="flex gap-4">
            <button onclick="closeLogoutModal()" class="flex-1 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <span id="logout-cancel">Non, annuler</span>
            </button>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white rounded-xl font-bold hover:from-red-600 hover:to-pink-700 transition shadow-lg">
                    <span id="logout-confirm">Oui, déconnecter</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT COMPLET (tout est là) -->
<script>

    // Convocations
    function showConvocations() {
        document.getElementById('dashboard-page').classList.add('hidden');
        document.getElementById('convocations-page').classList.remove('hidden');
        const currentLang = localStorage.getItem('language') || 'fr';
        const translatedTitle = translations[currentLang]?.title_convocations || 'Convocations';
        document.getElementById('title-dashboard').textContent = translatedTitle;
    }

    function downloadConvocation(code) {
        window.location.href = `/convocation/pdf/${code}`;
    }

    // Modales
    function openSettingsModal() { document.getElementById('settingsModal').classList.remove('hidden'); }
    function closeSettingsModal() { document.getElementById('settingsModal').classList.add('hidden'); }
    function openLogoutModal() { 
        document.getElementById('logoutModal').classList.remove('hidden'); 
        document.getElementById('user-menu').checked = false; 
    }
    function closeLogoutModal() { document.getElementById('logoutModal').classList.add('hidden'); }

    document.querySelectorAll('#settingsModal, #logoutModal, #overlay').forEach(m => 
        m.addEventListener('click', e => e.target === m && (m.id === 'overlay' ? closeSidebar() : m.classList.add('hidden')))
    );

    // Dark mode
    const darkToggle = document.getElementById('darkModeToggle');
    const html = document.documentElement;
    if (localStorage.getItem('darkMode') === 'enabled') {
        html.classList.add('dark');
        darkToggle.checked = true;
    }
    darkToggle.addEventListener('change', () => {
        if (darkToggle.checked) {
            html.classList.add('dark');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            html.classList.remove('dark');
            localStorage.setItem('darkMode', 'disabled');
        }
    });

    // TRADUCTIONS (les 3 langues complètes)
    const translations = {
        fr: {
            sidebar_subtitle: "Portail Étudiant",
            menu_home: "Accueil",
            menu_courses: "Cours",
            menu_payments: "Paiements",
            menu_convocations: "Convocations",
            menu_settings: "Paramètres",
            menu_change_account: "Changer de compte",
            menu_logout: "Déconnexion",
            title_dashboard: "Tableau de bord",
            title_payments: "Paiements",
            title_convocations: "Convocations",
            title_courses: "Mes cours",
            pay_this_month: "À payer ce mois-ci",
            total_paid: "Total payé cette année",
            next_deadline: "Prochaine échéance",
            pay_mobile_money: "Payer avec Mobile Money",
            soon_available: "Bientôt disponible",
            search_placeholder: "Rechercher étudiant, paiement, convocation...",
            exam_math: "Examen Mathématiques",
            convocation_date: "Lundi 15 décembre • 10h00",
            convocation_location: "Salle Amphi B12 - Antananarivo",
            session_june: "Session Juin 2026",
            payment_pending: "Paiement en attente",
            paid: "Payé",
            course_math: "Mathématiques",
            course_physics: "Physique",
            course_chemistry: "Chimie",
            course_biology: "Biologie",
            settings_title: "Paramètres",
            dark_mode_label: "Mode sombre",
            dark_mode_desc: "Réduit la fatigue oculaire la nuit",
            language_label: "Langue",
            language_desc: "Choisissez votre langue préférée",
            logout_title: "Déconnexion",
            logout_message: "Voulez-vous vraiment vous déconnecter ?",
            logout_cancel: "Non, annuler",
            logout_confirm: "Oui, déconnecter",
            convocations_page_title: "Mes convocations officielles",
            convoc1_title: "Examen Mathématiques",
            convoc1_date: "Lundi 15 décembre 2025 • 10h00 - 13h00",
            convoc1_location: "Salle Amphi B12 - Antananarivo",
            convoc1_status: "Payé",
            download_convocation_btn: "Télécharger la convocation officielle (PDF sécurisé)",
            convoc2_title: "Session Juin 2026",
            convoc2_desc: "La convocation sera disponible après validation du paiement",
            convoc2_btn: "En attente de paiement",
            view_convocations: "Voir les détails & télécharger"
        },
        mg: {
            sidebar_subtitle: "Vavahady Mpianatra",
            menu_home: "Fandraisana",
            menu_courses: "Kilin'ny fianarana",
            menu_payments: "Fandoavam-bola",
            menu_convocations: "Antsipiriany",
            menu_settings: "Fikirakirana",
            menu_change_account: "Hanova kaonty",
            menu_logout: "Hivoaka",
            title_dashboard: "Tabilao",
            title_payments: "Fandoavam-bola",
            title_convocations: "Antsipiriany",
            title_courses: "Kilin'ny fianarana",
            pay_this_month: "Aloavy amin'ity volana ity",
            total_paid: "Total aloavy tamin'ity taona ity",
            next_deadline: "Faran'ny fe-potoana manaraka",
            pay_mobile_money: "Mandoa amin'ny Mobile Money",
            soon_available: "Ho avy tsy ho ela",
            search_placeholder: "Karohy mpianatra, fandoavam-bola, antsipiriany...",
            exam_math: "Fanadinana Matematika",
            convocation_date: "Alatsinainy 15 Desambra • 10 ora",
            convocation_location: "Efitra Amphi B12 - Antananarivo",
            session_june: "Fotoam-pivoriana Jona 2026",
            payment_pending: "Miandry fandoavam-bola",
            paid: "Voaloa",
            course_math: "Matematika",
            course_physics: "Fizika",
            course_chemistry: "Chimie",
            course_biology: "Biolojia",
            settings_title: "Fikirakirana",
            dark_mode_label: "Maizina",
            dark_mode_desc: "Mampihena ny reraky ny maso amin'ny alina",
            language_label: "Fiteny",
            language_desc: "Fidio ny fiteninao tianao",
            logout_title: "Hivoaka",
            logout_message: "Tena te hivoaka ve ianao ?",
            logout_cancel: "Tsia, aza",
            logout_confirm: "Eny, hivoaka",
            convocations_page_title: "Ny antsipirianiko ofisialy",
            convoc1_title: "Fanadinana Matematika",
            convoc1_date: "Alatsinainy 15 Desambra 2025 • 10 ora - 13 ora",
            convoc1_location: "Efitra Amphi B12 - Antananarivo",
            convoc1_status: "Voaloa",
            download_convocation_btn: "Alaina ny antsipiriany ofisialy (PDF azo antoka)",
            convoc2_title: "Fotoam-pivoriana Jona 2026",
            convoc2_desc: "Ho azo ny antsipiriany rehefa voamarina ny fandoavam-bola",
            convoc2_btn: "Miandry fandoavam-bola",
            view_convocations: "Hijery ny antsipiriany"
        },
        en: {
            sidebar_subtitle: "Student Portal",
            menu_home: "Home",
            menu_courses: "Courses",
            menu_payments: "Payments",
            menu_convocations: "Summons",
            menu_settings: "Settings",
            menu_change_account: "Change account",
            menu_logout: "Logout",
            title_dashboard: "Dashboard",
            title_payments: "Payments",
            title_convocations: "Summons",
            title_courses: "My courses",
            pay_this_month: "To pay this month",
            total_paid: "Total paid this year",
            next_deadline: "Next deadline",
            pay_mobile_money: "Pay with Mobile Money",
            soon_available: "Coming soon",
            search_placeholder: "Search student, payment, summons...",
            exam_math: "Mathematics Exam",
            convocation_date: "Monday December 15 • 10:00 AM",
            convocation_location: "Room Amphi B12 - Antananarivo",
            session_june: "June 2026 Session",
            payment_pending: "Payment pending",
            paid: "Paid",
            course_math: "Mathematics",
            course_physics: "Physics",
            course_chemistry: "Chemistry",
            course_biology: "Biology",
            settings_title: "Settings",
            dark_mode_label: "Dark mode",
            dark_mode_desc: "Reduces eye strain at night",
            language_label: "Language",
            language_desc: "Choose your preferred language",
            logout_title: "Logout",
            logout_message: "Do you really want to log out?",
            logout_cancel: "No, cancel",
            logout_confirm: "Yes, log out",
            convocations_page_title: "My official summons",
            convoc1_title: "Mathematics Exam",
            convoc1_date: "Monday December 15, 2025 • 10:00 AM - 1:00 PM",
            convoc1_location: "Room Amphi B12 - Antananarivo",
            convoc1_status: "Paid",
            download_convocation_btn: "Download official summons (secure PDF)",
            convoc2_title: "June 2026 Session",
            convoc2_desc: "The summons will be available after payment validation",
            convoc2_btn: "Payment pending",
            view_convocations: "View details & download"
        }
    };

    // Initialisation langue
    const langSelect = document.getElementById('languageSelect');
    const savedLang = localStorage.getItem('language') || 'fr';
    langSelect.value = savedLang;
    applyLanguage(savedLang);

    langSelect.addEventListener('change', function() {
        const lang = this.value;
        localStorage.setItem('language', lang);
        applyLanguage(lang);
    });

    // Application de la langue
    function applyLanguage(lang) {
        const t = translations[lang];

        document.getElementById('sidebar-subtitle').textContent = t.sidebar_subtitle;
        document.getElementById('menu-home').textContent = t.menu_home;
        document.getElementById('menu-courses').textContent = t.menu_courses;
        document.getElementById('menu-payments').textContent = t.menu_payments;
        document.getElementById('menu-convocations').textContent = t.menu_convocations;
        document.getElementById('menu-settings').textContent = t.menu_settings;
        document.getElementById('menu-change-account').textContent = t.menu_change_account;
        document.getElementById('menu-logout').textContent = t.menu_logout;

        document.getElementById('title-dashboard').textContent = t.title_dashboard;
        if (document.getElementById('convocations-page') && !document.getElementById('convocations-page').classList.contains('hidden')) {
            document.getElementById('title-dashboard').textContent = t.title_convocations;
        }

        document.getElementById('title-payments').textContent = t.title_payments;
        document.getElementById('title-convocations').textContent = t.title_convocations;
        document.getElementById('title-courses').textContent = t.title_courses;
        document.getElementById('pay-this-month').textContent = t.pay_this_month;
        document.getElementById('total-paid').textContent = t.total_paid;
        document.getElementById('next-deadline').textContent = t.next_deadline;
        document.getElementById('pay-mobile-money').textContent = t.pay_mobile_money;
        document.getElementById('soon-available').textContent = t.soon_available;
        document.getElementById('search-input').placeholder = t.search_placeholder;
        document.getElementById('exam-math').textContent = t.exam_math;
        document.getElementById('convocation-date').textContent = t.convocation_date;
        document.getElementById('convocation-location').textContent = t.convocation_location;
        document.getElementById('session-june').textContent = t.session_june;
        document.getElementById('payment-pending').textContent = t.payment_pending;
        document.getElementById('paid').textContent = t.paid;
        document.getElementById('course-math').textContent = t.course_math;
        document.getElementById('course-physics').textContent = t.course_physics;
        document.getElementById('course-chemistry').textContent = t.course_chemistry;
        document.getElementById('course-biology').textContent = t.course_biology;
        document.getElementById('view-convocations').textContent = t.view_convocations;

        document.getElementById('settings-title').textContent = t.settings_title;
        document.getElementById('dark-mode-label').textContent = t.dark_mode_label;
        document.getElementById('dark-mode-desc').textContent = t.dark_mode_desc;
        document.getElementById('language-label').textContent = t.language_label;
        document.getElementById('language-desc').textContent = t.language_desc;
        document.getElementById('logout-title').textContent = t.logout_title;
        document.getElementById('logout-message').textContent = t.logout_message;
        document.getElementById('logout-cancel').textContent = t.logout_cancel;
        document.getElementById('logout-confirm').textContent = t.logout_confirm;

        if (document.getElementById('convocations-page-title')) document.getElementById('convocations-page-title').textContent = t.convocations_page_title;
        if (document.getElementById('convoc1-title')) document.getElementById('convoc1-title').textContent = t.convoc1_title;
        if (document.getElementById('convoc1-date')) document.getElementById('convoc1-date').textContent = t.convoc1_date;
        if (document.getElementById('convoc1-location')) document.getElementById('convoc1-location').textContent = t.convoc1_location;
        if (document.getElementById('convoc1-status')) document.getElementById('convoc1-status').textContent = t.convoc1_status;
        if (document.getElementById('download-convocation-btn')) document.getElementById('download-convocation-btn').textContent = t.download_convocation_btn;
        if (document.getElementById('convoc2-title')) document.getElementById('convoc2-title').textContent = t.convoc2_title;
        if (document.getElementById('convoc2-desc')) document.getElementById('convoc2-desc').textContent = t.convoc2_desc;
        if (document.getElementById('convoc2-btn')) document.getElementById('convoc2-btn').textContent = t.convoc2_btn;
    }

    // Recherche
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                document.querySelectorAll('#dashboard-page .rounded-2xl').forEach(card => {
                    const text = card.textContent.toLowerCase();
                    card.style.display = query === '' || text.includes(query) ? '' : 'none';
                });
            });
        }
    });
</script>
</body>
</html>