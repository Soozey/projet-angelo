<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShulePay – Payer l'école sans faire la queue</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#6366f1' }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 min-h-screen text-white">

    <!-- Header fixe -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/10 backdrop-blur-lg border-b border-white/20">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-3xl font-black text-indigo-600">S</div>
                <span class="text-3xl font-bold">ShulePay</span>
            </div>

            <div class="flex items-center gap-4">
                <!-- SÉLECTEUR DE LANGUE – texte toujours visible -->
                <select id="landingLanguageSelect" class="bg-white/20 hover:bg-white/30 text-white font-medium border border-white/40 rounded-full px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 cursor-pointer transition">
                    <option value="fr" class="bg-gray-800 text-white">Français</option>
                    <option value="mg" class="bg-gray-800 text-white">Malagasy</option>
                    <option value="en" class="bg-gray-800 text-white">English</option>
                </select>

                <!-- Boutons traduits -->
                <a href="/login" id="btn-login" class="px-8 py-3 border border-white/40 rounded-full hover:bg-white/10 transition">Connexion</a>
                <a href="/register" id="btn-register" class="px-9 py-3 bg-yellow-400 text-indigo-900 rounded-full font-bold hover:bg-yellow-300 transition shadow-xl">S’inscrire</a>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <main class="pt-32 pb-20 text-center px-6">
        <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight">
            <span id="hero-title">Payer l’école</span><br>
            <span class="text-yellow-300" id="hero-subtitle">sans faire la queue</span>
        </h1>
        <p class="text-xl md:text-2xl opacity-90 mb-12 max-w-4xl mx-auto" id="hero-operators">
            Orange Money • MVola • MTN MoMo • Airtel Money<br>
            <span id="hero-receipt">Reçu instantané + Convocation officielle avec QR code vérifiable</span>
        </p>
        <a href="/register" class="inline-block px-12 py-6 bg-yellow-400 text-indigo-900 text-2xl font-black rounded-3xl hover:bg-yellow-300 transition shadow-2xl" id="hero-cta">
            Commencer maintenant →
        </a>
    </main>

    <!-- 3 cartes -->
    <section class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10 -mt-10">
        <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-10 text-center border border-white/20">
            <div class="text-7xl mb-6">💳</div>
            <h3 class="text-3xl font-bold mb-4" id="card1-title">Paiement Mobile Money</h3>
            <p class="text-lg opacity-90" id="card1-desc">Instantané • Tous les opérateurs • Zéro frais cachés</p>
        </div>

        <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-10 text-center border border-white/20">
            <div class="text-7xl mb-6">📱</div>
            <h3 class="text-3xl font-bold mb-6" id="card2-title">Convocation Sécurisée</h3>
            <div class="bg-white p-8 rounded-3xl shadow-2xl inline-block">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=https://shulepay.test/verify/SHULE-2025-EX123" alt="QR">
                <p class="mt-4 font-mono text-xl text-gray-800">SHULE-2025-EX123</p>
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-10 text-center border border-white/20">
            <div class="text-7xl mb-6">🔒</div>
            <h3 class="text-3xl font-bold mb-4" id="card3-title">100% Sécurisé 24/7</h3>
            <p class="text-lg opacity-90" id="card3-desc">Signature numérique • QR unique • Vérification publique</p>
        </div>
    </section>

    <footer class="mt-20 py-10 text-center opacity-80" id="footer-text">
        © 2025 ShulePay Africa – L'éducation sans frontières ni files d'attente
    </footer>

    <!-- SCRIPT DE TRADUCTION (tout est bon) -->
    <script>
        const translations = {
            fr: {
                btn_login: "Connexion",
                btn_register: "S’inscrire",
                hero_title: "Payer l’école",
                hero_subtitle: "sans faire la queue",
                hero_operators: "Orange Money • MVola • MTN MoMo • Airtel Money",
                hero_receipt: "Reçu instantané + Convocation officielle avec QR code vérifiable",
                hero_cta: "Commencer maintenant →",
                card1_title: "Paiement Mobile Money",
                card1_desc: "Instantané • Tous les opérateurs • Zéro frais cachés",
                card2_title: "Convocation Sécurisée",
                card3_title: "100% Sécurisé 24/7",
                card3_desc: "Signature numérique • QR unique • Vérification publique",
                footer_text: "© 2025 ShulePay Africa – L'éducation sans frontières ni files d'attente"
            },
            mg: {
                btn_login: "Hiditra",
                btn_register: "Hisoratra anarana",
                hero_title: "Mandoa ny sekoly",
                hero_subtitle: "tsy mila mijoro en eo",
                hero_operators: "Orange Money • MVola • MTN MoMo • Airtel Money",
                hero_receipt: "Rosia avy hatrany + Antsipiriany ofisialy misy QR azo jerena",
                hero_cta: "Manomboka izao →",
                card1_title: "Fandoavam-bola Mobile Money",
                card1_desc: "Avy hatrany • Opérateur rehetra • Tsy misy sarany miafina",
                card2_title: "Antsipiriany azo antoka",
                card3_title: "100% Azo antoka 24/7",
                card3_desc: "Soniamy nomerika • QR tokana • Fanamarinana ho an'ny daholobe",
                footer_text: "© 2025 ShulePay Africa – Ny fianarana tsy misy sisintany na filaharana"
            },
            en: {
                btn_login: "Login",
                btn_register: "Sign up",
                hero_title: "Pay school fees",
                hero_subtitle: "without queuing",
                hero_operators: "Orange Money • MVola • MTN MoMo • Airtel Money",
                hero_receipt: "Instant receipt + Official summons with verifiable QR code",
                hero_cta: "Get started now →",
                card1_title: "Mobile Money Payment",
                card1_desc: "Instant • All operators • No hidden fees",
                card2_title: "Secure Summons",
                card3_title: "100% Secure 24/7",
                card3_desc: "Digital signature • Unique QR • Public verification",
                footer_text: "© 2025 ShulePay Africa – Education without borders or queues"
            }
        };

        const langSelect = document.getElementById('landingLanguageSelect');
        const savedLang = localStorage.getItem('language') || 'fr';
        langSelect.value = savedLang;
        applyLanguage(savedLang);

        langSelect.addEventListener('change', function() {
            const lang = this.value;
            localStorage.setItem('language', lang);
            applyLanguage(lang);
        });

        function applyLanguage(lang) {
            const t = translations[lang];

            document.getElementById('btn-login').textContent = t.btn_login;
            document.getElementById('btn-register').textContent = t.btn_register;
            document.getElementById('hero-title').textContent = t.hero_title;
            document.getElementById('hero-subtitle').textContent = t.hero_subtitle;
            document.getElementById('hero-operators').innerHTML = t.hero_operators + '<br>' + t.hero_receipt;
            document.getElementById('hero-cta').textContent = t.hero_cta;
            document.getElementById('card1-title').textContent = t.card1_title;
            document.getElementById('card1-desc').textContent = t.card1_desc;
            document.getElementById('card2-title').textContent = t.card2_title;
            document.getElementById('card3-title').textContent = t.card3_title;
            document.getElementById('card3-desc').textContent = t.card3_desc;
            document.getElementById('footer-text').textContent = t.footer_text;
        }
    </script>
</body>
</html>