<!DOCTYPE html>
<html lang="fr">
@include('layouts.head')
<head>
    
    <style>
        /* Override styles to ensure single page and remove blue links */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: white;
        }
        
        /* Remove any blue links or watermarks */
        .document-watermark,
        .watermark-logo,
        .watermark-text {
            display: none !important;
        }
        
        a, a:hover, a:visited {
            text-decoration: none;
            color: inherit !important;
        }
        
        /* Ensure receipt stays on one page */
        .receipt-invoice-wrapper {
            max-width: 210mm;
            width: 100%;
            margin: 0 auto;
            background: white !important;
            padding: 5mm 10mm; /* CHANGED: reduced padding from 8mm 12mm to 5mm 10mm */
            font-family: 'Arial', 'Helvetica', sans-serif;
            color: #000000 !important;
            line-height: 1.3; /* CHANGED: reduced from 1.4 */
            box-sizing: border-box;
        }
        
        /* Prevent page breaks */
        .receipt-invoice-wrapper,
        .invoice-title-wrapper,
        .invoice-number-section,
        .client-info-box,
        .invoice-table,
        .amount-in-words,
        .signature-section,
        .company-info {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        /* Header with logo and title - centered layout */
        .invoice-title-wrapper {
            text-align: center;
            margin-bottom: 10px; /* CHANGED: reduced from 15px */
        }
        
        .invoice-logo {
            text-align: center;
            margin-bottom: 5px; /* CHANGED: reduced from 8px */
        }
        
        .invoice-logo img {
            max-height: 50px; /* CHANGED: reduced from 55px */
            width: auto;
            display: inline-block;
        }
        
        .invoice-title {
            text-align: center;
            font-size: 20px; /* CHANGED: reduced from 22px */
            margin: 5px 0 3px 0; /* CHANGED: reduced margins */
            color: #000000 !important;
            font-weight: 900;
            letter-spacing: 1px;
        }
        
        .invoice-subtitle {
            text-align: center;
            font-size: 10px; /* CHANGED: reduced from 11px */
            color: #000000 !important;
            letter-spacing: 2px;
            font-weight: 600;
        }
        
        /* ============================================
        NUMÉRO DE FACTURE
        ============================================ */
        .invoice-number-section {
            background: #f7fbff;
            border: 1px solid #333;
            border-left: 3px solid #000000 !important;
            border-radius: 6px;
            padding: 8px 12px; /* CHANGED: added padding */
            margin: 10px 0; /* CHANGED: reduced margin */
        }
        .invoice-number-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .invoice-number-label {
            font-weight: 700;
            font-size: 12px; /* CHANGED: reduced from 13px */
        }
        .invoice-number-value {
            font-weight: 800;
            font-size: 13px; /* CHANGED: reduced from 16px */
        }

        /* ============================================
        INFORMATIONS CLIENT
        ============================================ */
        .client-info-box {
            background: #f7fbff;
            padding: 8px 12px; /* CHANGED: reduced padding from 12px */
            border: 1px solid #333;
            border-left: 3px solid #000000 !important;
            border-radius: 6px;
            margin: 10px 0; /* CHANGED: reduced margin from 12px */
        }
        .client-info-box strong {
            font-weight: 700;
        }
        .client-info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px; /* CHANGED: reduced from 8px */
            flex-wrap: wrap;
            gap: 10px;
        }
        .client-info-row div {
            flex: 1;
            min-width: 200px;
        }

        
        /* Invoice details */
        .invoice-details {
            border: 1px solid #333;
            padding: 8px 12px; /* CHANGED: reduced padding */
            margin: 10px 0; /* CHANGED: reduced margin */
            background: #f9f9f9;
        }
        
        .details-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px; /* CHANGED: reduced from 6px */
        }
        
       /* ============================================
        TABLEAU DES PRODUITS
        ============================================ */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0; /* CHANGED: reduced from 18px */
            border: 1px solid #333;
            border-radius: 6px;
            overflow: hidden;
            background: white;
        }
        .invoice-table th {
            background: #f2f4f7 !important;
            padding: 6px 8px; /* CHANGED: reduced from 10px */
            text-align: left;
            border: 1px solid #333;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px; /* CHANGED: reduced from 12px */
            letter-spacing: 0.4px;
        }
        .invoice-table td {
            padding: 6px 8px; /* CHANGED: reduced from 10px */
            border: 1px solid #333;
            vertical-align: top;
            background: white;
            font-size: 11px; /* CHANGED: added font size */
        }
        .invoice-table tbody tr:hover {
            background: #f6f8fb;
        }
        .invoice-total {
            background: #e3f2fd;
            font-weight: 800;
            font-size: 13px; /* CHANGED: reduced from 15px */
        }
        .invoice-total td {
            background: #e3f2fd !important;
            border-color: #333 !important;
        }

        /* ============================================
        MONTANT EN LETTRES
        ============================================ */
        .amount-in-words {
            background: #f7fbff;
            padding: 8px 12px; /* CHANGED: reduced padding */
            border: 1px solid #333;
            border-left: 3px solid #000000 !important;
            border-radius: 6px;
            margin: 10px 0; /* CHANGED: reduced margin */
            font-style: normal;
            font-size: 11px; /* CHANGED: added font size */
        }
        .amount-in-words strong {
            font-weight: 700;
        }
        
        /* Signature section - left and right boxes */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin: 15px 0 15px 0; /* CHANGED: reduced from 25px 0 20px */
            gap: 40px;
        }
        
        .signature-box {
            flex: 1;
            border: 1px solid #333;
            padding: 8px 12px; /* CHANGED: reduced padding */
            background: #f7fbff;
            border-radius: 6px;
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            width: 100%;
            margin-top: 30px;
            margin-bottom: 5px; /* CHANGED: reduced from 8px */
            min-height: 40px; /* CHANGED: reduced from 50px */
        }
        
        .signature-box p {
            margin-top: 5px; /* CHANGED: reduced from 8px */
            font-size: 10px;
            font-weight: 700;
        }
        
        /* ============================================
        INFORMATIONS SOCIÉTÉ
        ============================================ */
        .company-info {
            text-align: center;
            margin-top: 15px; /* CHANGED: reduced from 24px */
            padding: 8px 12px; /* CHANGED: reduced padding */
            border-top: 1px solid #333;
            background: #f7fbff;
            border-radius: 6px;
            font-size: 10px; /* CHANGED: reduced from 12px */
        }
        .company-info h4 {
            font-weight: 800;
            font-size: 12px; /* CHANGED: reduced from 16px */
            margin-bottom: 4px; /* CHANGED: reduced from 6px */
            text-transform: uppercase;
        }
        .company-info p {
            margin: 2px 0; /* CHANGED: reduced from 5px */
            padding-bottom: 5px; /* CHANGED: added padding */
        }
        .company-info p:last-child {
            font-size: 8px; /* CHANGED: reduced from 10px */
            font-style: italic;
        }
        
        /* ============================================
        STYLES POUR LE MODE PDF (html2pdf)
        ============================================ */
        .pdf-mode .receipt-invoice-wrapper {
            padding: 5mm 10mm; /* CHANGED: reduced padding */
            width: 194mm;
            max-width: 194mm;
            margin: 0 !important;
            min-height: auto;
            box-sizing: border-box;
            background: white !important;
            page-break-inside: avoid !important;
            position: static !important;
            overflow: visible !important;
        }
        .pdf-mode header,
        .pdf-mode .sidebar,
        .pdf-mode .page-header,
        .pdf-mode .main-wrapper > header,
        .pdf-mode .main-wrapper > .sidebar {
            display: none !important;
        }
        .pdf-mode .main-wrapper,
        .pdf-mode .page-wrapper,
        .pdf-mode .content,
        .pdf-mode .card,
        .pdf-mode .card-body {
            padding: 0 !important;
            margin: 0 !important;
            position: static !important;
            overflow: visible !important;
            border: none !important;
            box-shadow: none !important;
        }
        .pdf-mode .signature-box {
            min-height: 80px !important; /* CHANGED: reduced from 220px */
            border: 1px solid #000000 !important;
            background: white !important;
        }
        .pdf-mode .signature-line {
            height: 30px !important; /* CHANGED: reduced from 70px */
            border-bottom: 1px solid #000000 !important;
        }
        /* --- MODIFICATION : Forcer l'en-tête en grille 3 colonnes --- */
        .pdf-mode .invoice-head-3col {
            display: grid !important;
            grid-template-columns: 1fr auto 1fr !important;
            gap: 14px !important;
            align-items: center !important;
            margin-bottom: 12px !important;
        }
        .pdf-mode .invoice-head-left,
        .pdf-mode .invoice-head-center,
        .pdf-mode .invoice-head-right {
            display: block !important;
            width: auto !important;
            text-align: inherit !important;
        }
        .pdf-mode .invoice-head-center {
            text-align: center !important;
        }
        .pdf-mode .invoice-head-right {
            text-align: right !important;
        }
        .pdf-mode .invoice-head-brand {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
        }
        .pdf-mode .client-info-row {
            display: table;
            width: 100%;
        }
        .pdf-mode .client-info-row > div {
            display: table-cell;
            width: 50%;
        }
        .pdf-mode .invoice-number-row {
            display: table;
            width: 100%;
        }
        .pdf-mode .invoice-number-row > div {
            display: table-cell;
            width: 50%;
        }
        .pdf-mode .invoice-products-table {
            page-break-inside: auto;
        }
        .pdf-mode .invoice-products-table tr {
            page-break-inside: avoid;
        }
        .pdf-mode .invoice-products-table thead {
            display: table-header-group;
        }
        .pdf-mode .invoice-products-table tfoot {
            display: none;
        }
        
        /* Print styles - single page only */
        @media print {
            .header,
            .sidebar,
            .page-header,
            .no-print {
                display: none !important;
            }
            
            body {
                margin: 0;
                padding: 0;
                background: white;
            }
            
            .receipt-invoice-wrapper {
                padding: 3mm 5mm; /* CHANGED: reduced padding for print */
                max-width: 100%;
            }
            
            @page {
                margin: 0; /* CHANGED: reduced from 5mm to 0 */
                size: A4 portrait;
            }
            
            .signature-line {
                border-bottom: 1px solid #000;
            }
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        @include('layouts.header')
        @include('layouts.sidebar')

        <div class="page-wrapper">
            <div class="content">
                <div class="page-header no-print">
                    <div class="page-title">
                        <h4>Reçu de Paiement</h4>
                        <h6>{{ $payment->receipt_number ?? 'N/A' }}</h6>
                    </div>
                    <div class="page-btn" style="display: flex; gap: 10px;">
                        <button id="downloadPdf" class="btn btn-added" title="Télécharger en PDF">
                            <i class="fas fa-file-pdf me-2"></i> Télécharger PDF
                        </button>
                        <button id="printInvoice" class="btn btn-added" title="Imprimer">
                            <i class="fas fa-print me-2"></i> Imprimer
                        </button>
                        <a href="{{ route('payments.index') }}" class="btn btn-cancel">
                            <i class="fas fa-arrow-left me-2"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="receipt-invoice-wrapper" id="receiptContent">
                            <!-- Logo and Title - Centered -->
                            <div class="invoice-title-wrapper">
                                <div class="invoice-logo">
                                    <img src="{{ asset('assets/img/logo.png') }}" alt="{{ $company?->name ?? 'Logo' }}">
                                </div>
                                <h1 class="invoice-title">REÇU DE PAIEMENT</h1>
                                <div class="invoice-subtitle">ORIGINAL</div>
                            </div>
                            
                            <!-- Receipt Number and Date -->
                            <div class="invoice-number-section">
                                <div class="invoice-number-row">
                                    <div>
                                        <span class="invoice-number-label">Reçu N°:</span>
                                        <span class="invoice-number-value">#{{ $payment->receipt_number ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="invoice-number-label">Date:</span>
                                        <span class="invoice-number-value">{{ \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Client Information -->
                            <div class="client-info-box">
                                <div class="client-info-row">
                                    <div>
                                        <strong>Client:</strong> {{ $customer?->customerName ?? 'N/A' }}
                                    </div>
                                    <div>
                                        <strong>Téléphone:</strong> {{ $customer?->phone ?? 'N/A' }}
                                    </div>
                                </div>
                                <div class="client-info-row">
                                    <div>
                                        <strong>Adresse:</strong> {{ $customer?->address ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Invoice Details -->
                            @if($facture)
                            <div class="invoice-details">
                                <div class="details-row">
                                    <span>Facture N°:</span>
                                    <span><strong>#{{ $facture->numero_facture }}</strong></span>
                                </div>
                                <div class="details-row">
                                    <span>Date de la facture:</span>
                                    <span>{{ \Carbon\Carbon::parse($facture->created_at)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            @endif

                            <!-- Payment Details Table -->
                            <table class="invoice-table">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>DÉSIGNATION</th>
                                        <th>MODE DE PAIEMENT</th>
                                        <th>MONTANT (GNF)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Paiement de la facture {{ $facture?->numero_facture ?? 'N/A' }}</td>
                                        <td>{{ $payment->paid_by ?? 'cash' }}</td>
                                        <td>{{ number_format($payment->versement, 0, '.', ' ') }} FG</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="invoice-total">
                                        <td colspan="3"><strong>TOTAL</strong></td>
                                        <td><strong>{{ number_format($payment->versement, 0, '.', ' ') }} FG</strong></td>
                                    </tr>
                                </tfoot>
                            </table>

                            @if($facture)
                                <!-- Invoice Summary -->
                                <div class="invoice-details">
                                    <div class="details-row">
                                        <span>Montant total de la facture:</span>
                                        <span>{{ number_format($facture->montant_total, 0, '.', ' ') }} FG</span>
                                    </div>
                                    <div class="details-row">
                                        <span>Montant payé:</span>
                                        <span>{{ number_format($payment->versement, 0, '.', ' ') }} FG</span>
                                    </div>
                                    <div class="details-row">
                                        <span>Reste à payer:</span>
                                        <span><strong>{{ number_format($payment->reste ?? $facture->reste, 0, '.', ' ') }} FG</strong></span>
                                    </div>
                                </div>
                            @endif

                            <!-- Amount in Words -->
                            <div class="amount-in-words">
                                <strong>Montant en lettres:</strong><br>
                                {{ ucfirst(numberToWords($payment->versement)) }} Francs Guinéens
                            </div>

                            <!-- Signatures - Left and Right Boxes -->
                            <div class="signature-section">
                                <div class="signature-box">
                                    <div class="signature-line"></div>
                                    <p><strong>SIGNATURE DU CLIENT</strong></p>
                                </div>
                                
                                <div class="signature-box">
                                    <div class="signature-line"></div>
                                    <p><strong>POUR {{ strtoupper($company?->name ?? 'GLOBAL AQUATRIX') }}</strong></p>
                                </div>
                            </div>

                            <!-- Company Footer Information -->
                            <div class="company-info">
                                <h4>{{ $company?->name ?? 'GLOBAL AQUATRIX' }}</h4>
                                <p>{{ $company?->address ?? 'Guinée Conakry, FASSYA' }}</p>
                                <p>Tél: {{ $company?->phone ?? '+224 626344643/ 623739973' }} | Email: {{ $company?->email ?? 'amadouourydiallo625292136@gmail.com' }}</p>
                                <p>Merci pour votre confiance et à bientôt !</p>
                                <p>Reçu généré le {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const downloadBtn = document.getElementById('downloadPdf');
            const printBtn = document.getElementById('printInvoice');
            const element = document.getElementById('receiptContent');
            
            if (printBtn) {
                printBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.print();
                });
            }
            
            if (downloadBtn && element) {
                downloadBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const filename = 'Recu_Paiement_{{ $payment->receipt_number ?? 'recu' }}.pdf';
                    
                    const opt = {
                        margin: [3, 3, 3, 3], /* CHANGED: reduced margins from 5 to 3 */
                        filename: filename,
                        image: { type: 'jpeg', quality: 0.98 },
                        html2canvas: { 
                            scale: 2,
                            useCORS: true,
                            logging: false,
                            backgroundColor: '#ffffff'
                        },
                        jsPDF: { 
                            unit: 'mm', 
                            format: 'a4',
                            orientation: 'portrait'
                        }
                    };
                    
                    const btn = downloadBtn;
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Génération...';
                    btn.disabled = true;
                    
                    html2pdf().set(opt).from(element).save().then(function() {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }).catch(function(error) {
                        console.error('PDF error:', error);
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        alert('Erreur lors de la génération du PDF');
                    });
                });
            }
        });
    </script>
</body>
</html>