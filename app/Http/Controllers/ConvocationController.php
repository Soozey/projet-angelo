<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ConvocationController extends Controller
{
    public function generate($code)
    {
        // Sécurité basique (à améliorer plus tard avec auth + DB)
        $allowedCodes = ['SHULE-2025-MATH-001'];
        if (!in_array($code, $allowedCodes)) {
            abort(404);
        }

        // Données de la convocation
        $data = [
            'code' => $code,
            'nom' => auth()->user()->name,
            'examen' => 'Examen Mathématiques',
            'date' => 'Lundi 15 décembre 2025',
            'heure' => '10h00 - 13h00',
            'salle' => 'Salle Amphi B12 - Antananarivo',
            'duree' => '3 heures',
            'matieres' => 'Algèbre, Géométrie, Analyse',
            'presentation' => '30 minutes avant le début',
            'qr_url' => url('/verify/' . $code),
        ];

        // Génère le PDF
        $pdf = Pdf::loadView('convocation.template', $data);

        // Téléchargement direct
        return $pdf->stream('convocation-' . $code . '.pdf');
        // ou return $pdf->download('convocation-' . $code . '.pdf'); si tu veux forcer le téléchargement
    }
}