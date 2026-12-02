<?php

return [
    // Page title & header
    'title'          => 'Tous les mouvements',
    'subtitle'       => 'Ventes, achats, dépenses – consolidés',
    'total_badge'    => ':count mouvement(s)',

    // Summary cards
    'card_sales'     => 'Ventes',
    'card_purchases' => 'Achats',
    'card_expenses'  => 'Dépenses',
    'card_balance'   => 'Solde',

    // Filters (index view)
    'filter_type'                  => 'Type',
    'filter_type_all'              => 'Tous',
    'type_sale'                    => 'Ventes',
    'type_purchase'                => 'Achats',
    'type_expense'                 => 'Dépenses',
    'filter_store'                 => 'Magasin',
    'filter_store_all'             => 'Tous les magasins',
    'filter_date_start'            => 'Date début',
    'filter_date_end'              => 'Date fin',
    'filter_reference'             => 'Référence',
    'filter_reference_placeholder' => 'Référence',
    'filter_button'                => 'Filtrer',
    'reset_button'                 => 'Réinitialiser',
    'quick_period_label'           => 'Période rapide :',
    'quick_today'                  => 'Aujourd\'hui',
    'quick_week'                   => 'Cette semaine',
    'quick_month'                  => 'Ce mois',
    'quick_year'                   => 'Cette année',

    // Table headers (index & PDF)
    'table_date'      => 'Date',
    'table_reference' => 'Référence',
    'table_type'      => 'Type',
    'table_product'   => 'Produit',
    'table_quantity'  => 'Qté',
    'table_amount'    => 'Montant',
    'table_details'   => 'Détails',
    'table_store'     => 'Magasin',

    // Empty state
    'no_data'         => 'Aucun mouvement trouvé.',

    // Totals & pagination (index)
    'totals_label'    => 'TOTAUX :',
    'pagination_info' => 'Affichage de :first à :last sur :total résultats',

    // PDF report specific
    'pdf_title'                    => 'Rapport des mouvements - :company',
    'pdf_address_default'          => 'Adresse non renseignée',
    'pdf_phone_label'              => 'Tél :',
    'pdf_email_label'              => 'Email :',
    'pdf_report_number'            => 'RAPPORT N°',
    'pdf_issued_on'                => 'Émis le',
    'pdf_by'                       => 'Par',
    'pdf_system'                   => 'Système',
    'pdf_admin_badge'              => 'Administrateur',
    'pdf_main_title'               => 'Rapport des mouvements financiers',
    'pdf_period_label'             => 'Période :',
    'pdf_period_single'            => 'le :date',
    'pdf_period_range'             => 'du :start au :end',
    'pdf_period_from'              => 'à partir du :date',
    'pdf_period_until'             => 'jusqu\'au :date',
    'pdf_all_dates'                => 'Toutes les dates',
    'pdf_type_label'               => 'Type :',
    'pdf_all_types'                => 'Tous',
    'type_sale_short'              => 'Vente',
    'type_purchase_short'          => 'Achat',
    'type_expense_short'           => 'Dépense',
    'pdf_grand_total'              => 'TOTAL GÉNÉRAL',
    'pdf_footer_thanks'            => 'Merci pour votre confiance et à bientôt !',
    'pdf_footer_date'              => 'Rapport généré le :date',
];