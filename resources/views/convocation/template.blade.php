<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Convocation - {{ $code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; padding: 40px; background: #f9f9f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 50px; border: 3px solid #4f46e5; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: #4f46e5; font-size: 32px; margin: 0; }
        .header p { color: #666; font-size: 18px; }
        .info { background: #f0f9ff; padding: 20px; border-radius: 10px; margin: 20px 0; }
        .info p { margin: 10px 0; font-size: 18px; }
        .info strong { color: #1e40af; }
        .qr { text-align: center; margin: 40px 0; }
        .footer { text-align: center; margin-top: 60px; color: #888; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>CONVOCATION OFFICIELLE</h1>
            <p>ShulePay - Portail Étudiant</p>
        </div>

        <div class="info">
            <p><strong>Étudiant :</strong> {{ $nom }}</p>
            <p><strong>Examen :</strong> {{ $examen }}</p>
            <p><strong>Date et heure :</strong> {{ $date }} • {{ $heure }}</p>
            <p><strong>Lieu :</strong> {{ $salle }}</p>
            <p><strong>Durée :</strong> {{ $duree }}</p>
            <p><strong>Matières :</strong> {{ $matieres }}</p>
            <p><strong>Présentation :</strong> Obligatoire {{ $presentation }}</p>
        </div>

        <div class="qr">
            <p><strong>Code unique :</strong> {{ $code }}</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qr_url) }}" alt="QR Code">
            <p style="margin-top: 15px;">Scannez pour vérifier l'authenticité</p>
        </div>

        <div class="footer">
            <p>Document généré le {{ date('d/m/Y à H:i') }} • Vérifiable sur shulepay.mg/verify</p>
        </div>
    </div>
</body>
</html>