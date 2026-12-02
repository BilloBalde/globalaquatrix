<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Facture #{{ $facture }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        /* Header */
        .invoice-head-3col {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .invoice-head-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .invoice-head-logo {
            max-height: 60px;
            width: auto;
        }
        
        .invoice-head-company {
            font-size: 18px;
            font-weight: bold;
        }
        
        .invoice-head-sub {
            font-size: 11px;
            color: #666;
        }
        
        .invoice-head-title {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .invoice-head-original {
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        
        .invoice-head-clientname {
            font-size: 14px;
            font-weight: bold;
        }
        
        .invoice-head-clientline {
            font-size: 12px;
            color: #666;
        }
        
        /* QR Code */
        .invoice-qrcode {
            display: flex;
            justify-content: flex-end;
            margin-top: -50px;
            margin-bottom: 10px;
        }
        
        .invoice-qrcode img {
            width: 80px;
            height: 80px;
        }
        
        /* Invoice details */
        .invoice-number-section {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .invoice-number-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        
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
        }
        
        /* Table */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .invoice-products-table th {
            background: #f2f4f7;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-weight: 600;
        }
        
        .invoice-products-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        
        .invoice-total td {
            font-weight: bold;
            background: #f8f9fa;
        }
        
        /* Amount in words */
        .amount-in-words {
            margin: 20px 0;
            padding: 12px 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        
        /* Signatures */
        .bon-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .bon-signature {
            width: 200px;
            text-align: center;
        }
        
        .bon-signature-line {
            border-top: 1px solid #333;
            margin-top: 30px;
            padding-top: 5px;
        }
        
        .bon-footer-text {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #999;
        }
        
        /* Print styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        
        /* Mobile responsive */
        @media (max-width: 600px) {
            .invoice-container {
                padding: 15px;
            }
            .invoice-head-3col {
                flex-direction: column;
                text-align: center;
            }
            .invoice-head-right {
                text-align: center;
            }
            .invoice-qrcode {
                justify-content: center;
                margin-top: 0;
            }
            .client-info-row {
                flex-direction: column;
                gap: 5px;
            }
            .bon-footer {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- EN-TÊTE AVEC LOGO ET QR CODE -->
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
        </div>

        <!-- QR Code -->
        {{-- @if($laFacture->qrcode && file_exists(public_path($laFacture->qrcode)))
        <div style="position: absolute; right: 0; top: 0; text-align: center;">
            <img src="{{ asset($laFacture->qrcode) }}" alt="QR Code" style="width: 80px; height: 80px;">
            <p style="font-size: 8px;">Scannez pour vérifier</p>
        </div>
        @endif --}}

        <!-- NUMÉRO DE FACTURE ET DATE -->
        <div class="invoice-number-section">
            <div class="invoice-number-row">
                <div>
                    <strong>Facture N°:</strong> #{{ $facture }}
                </div>
                <div>
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($laFacture->created_at)->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>

        <!-- INFORMATIONS CLIENT -->
        <div class="client-info-box">
            <div class="client-info-row">
                <div><strong>Boutique:</strong> {{ $laFacture->store?->description ?? $laFacture->store?->store_name ?? 'N/A' }}</div>
                <div><strong>Statut:</strong> {{ $laFacture->statut ?? 'N/A' }} | <strong>Livraison:</strong> {{ $laFacture->livraison == 'livré' ? 'Livré' : 'Non livré' }}</div>
            </div>
            <div class="client-info-row">
                <div><strong>Client:</strong> {{ $customer->customerName ?? 'N/A' }}</div>
                <div><strong>Téléphone:</strong> {{ $customer->tel ?? 'N/A' }}</div>
            </div>
            <div class="client-info-row">
                <div><strong>Adresse:</strong> {{ $customer->address ?? 'N/A' }}</div>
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
                    <td style="text-align: center;">{{ $item->quantity }} PCS</td>
                    <td style="text-align: right;">{{ number_format($item->prix, 0, ',', ' ') }} FG</td>
                    <td style="text-align: right;">{{ number_format($item->prixTotal, 0, ',', ' ') }} FG</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="invoice-total">
                    <td colspan="4" style="text-align: right;"><strong>GRAND TOTAL</strong></td>
                    <td style="text-align: right;"><strong>{{ number_format($laFacture->montant_total, 0, ',', ' ') }} FG</strong></td>
                </tr>
            </tfoot>
        </table>

        <!-- MONTANT EN LETTRES -->
        <div class="amount-in-words">
            <strong>MONTANT EN LETTRES</strong><br>
            Arrêtée à la somme de : {{ ucfirst(numberToWords($laFacture->montant_total)) }} Francs Guinéens GNF
        </div>

        <!-- Pied de page -->
        <div class="bon-footer-text">
            <p>Document authentique généré par {{ $company?->name ?? 'GLOBAL AQUATRIX' }}</p>
            <p>{{ $company?->address ?? '' }} - Tél: {{ $company?->phone ?? '+224 626344643/ 623739973' }}</p>
            <p>Facture vérifiable par QR code</p>
        </div>
    </div>
</body>
</html>