<!DOCTYPE html>
<html lang="en">
@include('layouts.head')
<head>
    <link rel="stylesheet" href="{{ asset('assets/css/invoice-details.css') }}">
   
    <style>
        #invoiceContent {
            position: relative;
            overflow: visible;
            color: #000000 !important;
            font-family: 'Arial', sans-serif;
            background: white;
            padding: 8px;
            font-size: 12px;
            page-break-after: avoid;
            page-break-inside: avoid;
        }
        
        #invoiceContent * {
            color: #000000 !important;
        }
        
        /* Boutons d'impression */
        .page-btn {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }
        
        .btn i {
            margin-right: 5px;
        }
        
        .btn-added {
            background-color: #ff9f43;
            color: white;
        }
        
        .btn-added:hover {
            background-color: #ff820e;
        }
        
        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background-color: #5a6268;
        }
        
        /* ========== EN-TÊTE SANS BOITES ========== */
        .invoice-title-wrapper {
            margin-bottom: 20px;
        }
        
        .invoice-head-3col {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .invoice-head-left {
            flex: 1;
        }
        
        .invoice-head-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .invoice-head-logo {
            max-height: 60px;
            width: auto;
            object-fit: contain;
        }
        
        .invoice-head-brandtext {
            line-height: 1.3;
        }
        
        .invoice-head-company {
            font-size: 18px;
            font-weight: bold;
            color: #000000 !important;
        }
        
        .invoice-head-sub {
            font-size: 11px;
            color: #666666 !important;
        }
        
        .invoice-head-center {
            text-align: center;
            flex: 1;
        }
        
        .invoice-head-title {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #000000 !important;
        }
        
        .invoice-head-original {
            font-size: 12px;
            color: #666666 !important;
            margin-top: 5px;
        }
        
        .invoice-head-right {
            flex: 1;
            text-align: right;
        }
        
        .invoice-head-clientname {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #000000 !important;
        }
        
        .invoice-head-clientline {
            font-size: 12px;
            color: #666666 !important;
            margin-top: 3px;
        }
        
        /* Numéro de facture et date - SANS BOITE */
        .invoice-number-section {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .invoice-number-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .invoice-number-label {
            font-weight: 600;
            margin-right: 8px;
        }
        
        .invoice-number-value {
            font-weight: bold;
        }
        
        /* Informations client - SANS BOITE */
        .client-info-box {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .client-info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #e0e0e0;
        }
        
        .client-info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .client-info-row strong {
            font-weight: 600;
            min-width: 120px;
            display: inline-block;
        }
        
        /* Tableau des produits */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .invoice-products-table th {
            background: #f2f4f7 !important;
            color: #000000 !important;
            border: 1px solid #0d0d0d;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
        }
        
        .invoice-products-table td {
            border: 1px solid #121212;
            padding: 8px;
            vertical-align: top;
        }
        
        .invoice-products-table tfoot td {
            background: #f8f9fa;
            font-weight: bold;
        }
        
        .invoice-total td {
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Montant en lettres - SANS BOITE */
        .amount-in-words {
            margin: 20px 0;
            padding: 12px 0;
            font-style: italic;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }
        
        .amount-in-words strong {
            display: block;
            margin-bottom: 8px;
            font-style: normal;
        }

        .amount-in-words strong, em{
            padding-left:10px;
        }
        
        .bon-footer {
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            gap: 20px;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            position: relative;
        }
        .bon-signature {
            flex: 1;
            text-align: center;
        }
        .bon-signature-line {
            border-top: 1px solid #333;
            margin-top: 25px;
            padding-top: 5px;
            font-size: 9px;
        }
        .bon-signature-line small {
            font-size: 8px;            /* augmenté de 7px à 8px */
        }
        
        /* Pied de page compact */
        .bon-footer-text {
            margin-top: 10px;
            text-align: center;
            font-size: 9px;          /* augmenté de 6.5px à 7.5px */
            border-top: 1px solid #eee;
            padding-top: 5px;
            color: #999 !important;
        }
        
        /* Filigrane */
        .invoice-watermark {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }
        
        .invoice-watermark .watermark-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 280px;
            max-width: 70%;
            height: auto;
            opacity: 0.08;
        }
        
        /* ========== STYLES POUR L'IMPRESSION ========== */
        @media print {
            #global-loader,
            .header,
            .sidebar,
            .page-header,
            .no-print {
                display: none !important;
            }
            
            body,
            .main-wrapper,
            .page-wrapper,
            .content,
            .card,
            .card-body,
            #invoiceContent {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                width: 100%;
            }
            
            #invoiceContent {
                padding: 10px !important;
            }
            
            .invoice-products-table {
                width: 100%;
                border-collapse: collapse;
            }
            
            .invoice-products-table thead {
                display: table-header-group;
            }
            
            .invoice-products-table tr {
                page-break-inside: avoid;
            }
            
            .bon-footer,
            .bon-signature,
            .bon-conditions {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            
        }
        /* QR Code between signatures */
        .bon-qrcode {
            text-align: center;
            padding: 0 15px;
            flex-shrink: 0;
        }

        .bon-qrcode .qr-code-image {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border: 1px solid #ddd;
            padding: 5px;
            background: white;
            border-radius: 6px;
        }

        .bon-qrcode .qr-code-text {
            font-size: 8px;
            margin-top: 5px;
            color: #666 !important;
        }

        /* Make sure the footer layout handles the QR code well */
        .bon-footer {
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            gap: 20px;
        }

        .bon-signature {
            flex: 1;
            text-align: center;
        }

        .bon-signature-line {
            border-top: 1px solid #333;
            margin-top: 25px;
            padding-top: 5px;
            font-size: 9px;
        }

        /* Responsive: on small screens, stack vertically */
        @media (max-width: 600px) {
            .bon-footer {
                flex-direction: column;
                gap: 15px;
            }
            
            .bon-qrcode {
                order: -1;
                margin: 10px 0;
            }
        }

        /* Print styles */
        @media print {
            .bon-qrcode .qr-code-image {
                border: 1px solid #000;
            }
        }
        
        /* Styles pour la génération PDF */
        .pdf-mode body,
        .pdf-mode .main-wrapper,
        .pdf-mode .page-wrapper,
        .pdf-mode .content,
        .pdf-mode .card,
        .pdf-mode .card-body,
        .pdf-mode #invoiceContent {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
        
        .pdf-mode #invoiceContent {
            padding: 10px !important;
        }
        
        .pdf-mode .signature-line {
            border-bottom: 1px solid #000000 !important;
        }
    </style>
</head>
<body>
    <div id="global-loader">
        <div class="whirly-loader"></div>
    </div>

    <div class="main-wrapper">
        @include('layouts.header')
        @include('layouts.sidebar')

        <div class="page-wrapper">
            <div class="content">
                <div class="page-header no-print">
                    <div class="page-title">
                        <h4>Détails de Vente</h4>
                        <h6>Voir les détails de vente</h6>
                    </div>
                    <div class="page-btn">
                        <button id="printInvoice" class="btn btn-added" title="Imprimer">
                            <i class="fas fa-print me-2"></i> Imprimer
                        </button>
                        <button id="downloadPdf" class="btn btn-added" title="Télécharger en PDF">
                            <i class="fas fa-file-pdf me-2"></i> Télécharger PDF
                        </button>
                        <a href="{{ route('factures.index') }}" class="btn btn-cancel">
                            <i class="fas fa-arrow-left me-2"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        @php
                            $company = \App\Models\Company::latest()->first();
                        @endphp

                        <div id="invoiceContent">
                            <!-- Filigrane -->
                            <div class="invoice-watermark" aria-hidden="true">
                                <img class="watermark-logo" src="{{ asset('assets/img/logo.png') }}" alt="">
                            </div>

                            <!-- EN-TÊTE AVEC LOGO -->
                            <div class="invoice-title-wrapper">
                                <div class="invoice-head-3col">
                                    <div class="invoice-head-left">
                                        <div class="invoice-head-brand">
                                            <img src="{{ asset('assets/img/logo.png') }}" alt="{{ $company?->name ?? 'Logo' }}" class="invoice-head-logo">
                                            <div class="invoice-head-brandtext">
                                                <div class="invoice-head-company">{{ $company?->name ?? 'GLOBAL AQUATRIX' }}</div>
                                                @if(!empty($company?->address))
                                                    <div class="invoice-head-sub">{{ $company->address }}</div>
                                                @endif
                                                @if(!empty($company?->phone))
                                                    <div class="invoice-head-sub">Tel: {{ $company->phone }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="invoice-head-center">
                                        <div class="invoice-head-title">FACTURE D'ACHAT</div>
                                        <div class="invoice-head-original">Original</div>
                                    </div>

                                    <div class="invoice-head-right">
                                        <div class="invoice-head-clientname">{{ $customer->customerName ?? 'Client' }}</div>
                                        @if(!empty($customer->tel))
                                            <div class="invoice-head-clientline">{{ $customer->tel }}</div>
                                        @endif
                                        @if(!empty($customer->address))
                                            <div class="invoice-head-clientline">{{ $customer->address }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- NUMÉRO DE FACTURE ET DATE - SANS BOITE -->
                            <div class="invoice-number-section">
                                <div class="invoice-number-row">
                                    <div>
                                        <span class="invoice-number-label">Facture N°:</span>
                                        <span class="invoice-number-value">#{{ $facture }}</span>
                                    </div>
                                    <div>
                                        <span class="invoice-number-label">Date:</span>
                                        <span class="invoice-number-value">{{ \Carbon\Carbon::parse($laFacture->created_at)->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- INFORMATIONS CLIENT - SANS BOITE -->
                            <div class="client-info-box">
                                <div class="client-info-row">
                                    <div><strong>Boutique:</strong> {{ $laFacture->store?->description ?? $laFacture->store?->store_name ?? 'N/A' }}</div>
                                    <div><strong>Gérant:</strong> {{ auth()->user()->name }}</div>
                                </div>
                                <div class="client-info-row">
                                    <div><strong>Client:</strong> {{ $customer->customerName ?? 'N/A' }}</div>
                                    <div><strong>Téléphone:</strong> {{ $customer->tel ?? 'N/A' }}</div>
                                </div>
                                <div class="client-info-row">
                                    <div><strong>Adresse:</strong> {{ $customer->address ?? 'N/A' }}</div>
                                    <div>
                                        <strong>Statut:</strong>
                                        {{ $laFacture->statut ?? 'N/A' }}
                                        &nbsp;|&nbsp;
                                        <strong>Livraison:</strong>
                                        {{ $laFacture->livraison == 'livré' ? 'Livré' : 'Non livré' }}
                                    </div>
                                </div>
                            </div>

                            <!-- TABLEAU DES PRODUITS -->
                            <table class="invoice-table invoice-products-table">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Produit</th>
                                        <th>Qté</th>
                                        <th>Prix Unitaire</th>
                                        <th>Montant Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice as $item)
                                    <tr>
                                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                                        <td>{{ $item->produit }}</td>
                                        <td style="text-align: center;">{{ $item->quantity }}</td>
                                        <td style="text-align: right;">{{ numberDelimiter($item->prix) }} FG</td>
                                        <td style="text-align: right;">{{ numberDelimiter($item->prixTotal) }} FG</td>
                                    </tr>
                                    @endforeach
                                    <!-- Total as a regular row in tbody -->
                                    <tr class="invoice-total-row">
                                        <td colspan="4" style="text-align: right; font-weight: bold; background: #bfd5ea;">
                                            <strong>GRAND TOTAL</strong>
                                        </td>
                                        <td style="text-align: right; font-weight: bold; background: #bfd5ea;">
                                            <strong>{{ numberDelimiter($laFacture->montant_total) }} FG</strong>
                                        </td>
                                    </tr>
                                </tbody>
                                {{-- <tfoot>
                                    <tr class="invoice-total">
                                        <td colspan="4" style="text-align: right;"><strong>GRAND TOTAL</strong></td>
                                        <td style="text-align: right;"><strong>{{ numberDelimiter($laFacture->montant_total) }} FG</strong></td>
                                    </tr>
                                </tfoot> --}}
                            </table>

                            <!-- MONTANT EN LETTRES - SANS BOITE -->
                            <div class="amount-in-words">
                                <strong>MONTANT EN LETTRES</strong><br>
                                <em>
                                    Arrêtée à la somme de :
                                    {{ ucfirst(numberToWords($laFacture->montant_total)) }} Francs Guinéens GNF
                                </em>
                            </div>

                            <!-- Signatures -->
                            <div class="bon-footer">
                                <div class="bon-signature">
                                    <div class="bon-signature-line">
                                        <strong>Signature du Client</strong><br>
                                    </div>
                                </div>
                                @if($laFacture->qrcode && file_exists(public_path($laFacture->qrcode)))
                                <div class="bon-qrcode">
                                    <img src="{{ asset($laFacture->qrcode) }}" alt="QR Code" class="qr-code-image">
                                    <p class="qr-code-text">Scannez pour vérifier</p>
                                </div>
                                @endif
                                <div class="bon-signature">
                                    <div class="bon-signature-line">
                                        <strong>{{ $company?->name ?? 'GLOBAL AQUATRIX' }}</strong><br>
                                        <small>{{ auth()->user()->name }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Pied de page -->
                            <div class="bon-footer-text">
                                <h4>{{ $company?->name ?? 'GLOBAL AQUATRIX' }}</h4>
                                <p>Document généré le {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }} - {{ $company?->address ?? '' }} - Tél: {{ $company?->phone ?? '+224 626344643/ 623739973' }} | Email: {{ $company?->email ?? 'amadouourydiallo625292136@gmail.com' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const downloadBtn = document.getElementById('downloadPdf');
            const printBtn = document.getElementById('printInvoice');
            const element = document.getElementById('invoiceContent');

            if (!downloadBtn || !element || !printBtn) return;

            printBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.print();
            });

            downloadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                document.body.classList.add('pdf-mode');
                
                const btn = downloadBtn;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Génération...';
                btn.disabled = true;

                const opt = {
                    margin: [8, 8, 8, 8],
                    filename: 'Facture_{{ $facture }}.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { 
                        scale: 2, 
                        useCORS: true, 
                        backgroundColor: '#ffffff',
                        logging: false
                    },
                    jsPDF: { 
                        unit: 'mm', 
                        format: 'a4', 
                        orientation: 'portrait',
                        compress: true
                    },
                    pagebreak: { 
                        mode: ['css', 'legacy']
                    }
                };

                html2pdf()
                    .set(opt)
                    .from(element)
                    .save()
                    .then(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        document.body.classList.remove('pdf-mode');
                    })
                    .catch((error) => {
                        console.error('PDF generation error:', error);
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        document.body.classList.remove('pdf-mode');
                        alert('Une erreur est survenue lors de la génération du PDF.');
                    });
            });
        });
    </script>
</body>
</html>