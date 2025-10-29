<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Barryvdh\DomPDF\Facade\Pdf; // Assurez-vous que cette ligne est présente et que dompdf est installé

class InvoiceController extends Controller
{
    /**
     * Affiche la liste des factures.
     */
    public function index()
    {
        if (!Gate::allows('manage-reservations')) {
            abort(403);
        }

        // Simplement pour afficher la page Livewire 'invoices.index'
        return view('invoices.index', [
            'header' => 'Gestion des Factures',
        ]);
    }

    /**
     * Génère et affiche la facture au format PDF.
     * Cette méthode est appelée lorsque l'utilisateur clique sur "Voir Facture"
     * et utilise la vue Blade 'invoices.invoice-pdf'.
     *
     * @param \App\Models\Invoice $invoice L'instance de la facture à afficher (injectée par Route Model Binding).
     */
    public function show(Invoice $invoice)
    {
        if (!Gate::allows('manage-reservations')) {
            abort(403);
        }

        // 1. Charger les relations nécessaires pour la facture (Stay, Reservation, Client, Room)
        // Ceci garantit que toutes les données sont prêtes pour le rendu du PDF.
        $invoice->load('stay.reservation.client', 'stay.reservation.room');
        
        // 2. Génération du PDF
        
        // Charger la vue Blade avec les données de la facture
        $pdf = Pdf::loadView('invoices.invoice-pdf', compact('invoice'));
        
        // Renvoyer le PDF en streaming pour l'afficher dans le navigateur
        // Le nom de fichier est défini pour le téléchargement éventuel.
        return $pdf->stream("facture-{$invoice->invoice_number}.pdf");
        
        /* // OPTION ALTERNATIVE : Renvoyer le PDF pour téléchargement direct :
        // return $pdf->download("facture-{$invoice->invoice_number}.pdf");
        */
    }
}
