<?php

return [
    // ==================== GÉNÉRAL ====================
    'na'    => 'N/A',
    'units' => 'unités',

    // ==================== MESSAGES DU CONTRÔLEUR ====================
    'insufficient_stock'          => 'Stock insuffisant dans le magasin source.',
    'store_success'               => 'Le transfert de stock a été effectué avec succès.',
    'store_error'                 => 'Erreur lors du transfert : ',
    'update_success'              => 'Le transfert a été mis à jour avec succès.',
    'update_error'                => 'Erreur lors de la mise à jour du transfert : ',
    'delete_success'              => 'Le transfert a été supprimé avec succès.',
    'delete_error'                => 'Erreur lors de la suppression du transfert : ',
    'cannot_reverse_destination'  => 'Stock insuffisant dans le magasin destination pour annuler le transfert.',

    // ==================== VUE INDEX ====================
    'index_title'                 => 'Liste des transferts',
    'index_subtitle'              => 'Gérer vos transferts de stock',
    'add_transfer_button'         => 'Transférer du stock',
    'filter_product_placeholder'  => 'Sélectionner un produit',
    'filter_source_placeholder'   => 'Sélectionner la source',
    'filter_destination_placeholder' => 'Sélectionner la destination',
    'filter_date_placeholder'     => 'Date de création',
    'reset_filter_button'         => 'Annuler la recherche',
    'table_header_date'           => 'Date',
    'table_header_product'        => 'Produit',
    'table_header_source'         => 'Source',
    'table_header_destination'    => 'Destination',
    'table_header_quantity'       => 'Quantité',
    'table_header_amount'         => 'Montant',
    'table_header_action'         => 'Action',

    // ==================== VUES CRÉATION / ÉDITION ====================
    'edit_title'                  => 'Gestion des transferts',
    'edit_subtitle'               => 'Modifier le transfert',
    'select_product'              => 'Sélectionner le produit',
    'update_button'               => 'Mettre à jour',
    'cancel_button'               => 'Annuler',

    // ==================== MODAL AJOUT TRANSFERT ====================
    'modal_title'                 => 'Infos du transfert',
    'product_label'               => 'Produit',
    'product_placeholder'         => 'Rechercher un produit...',
    'source_label'                => 'Magasin source',
    'destination_label'           => 'Magasin destination',
    'select_store'                => 'Choisir un magasin',
    'quantity_label'              => 'Quantité',
    'confirm_button'              => 'Confirmer',

    // ==================== MODAL SUPPRESSION ====================
    'modal_delete_title'          => 'Confirmation',
    'modal_delete_message'        => 'Voulez-vous vraiment supprimer ce transfert ?',
    'modal_delete_item_label'     => 'Identifiant du transfert',
    'modal_delete_confirm_button' => 'Supprimer',
    'modal_delete_cancel_button'  => 'Annuler',

    // ==================== VUE REÇU ====================
    'receipt_title'               => 'Reçu de transfert de stock',
    'receipt_company_section'     => 'Entreprise',
    'receipt_receipt_section'     => 'Reçu',
    'receipt_number_label'        => 'Numéro',
    'receipt_date_label'          => 'Date',
    'receipt_user_label'          => 'Utilisateur',
    'receipt_product_section'     => 'Produit',
    'receipt_product_name_label'  => 'Libellé',
    'receipt_sku_label'           => 'SKU',
    'receipt_quantity_label'      => 'Quantité',
    'receipt_amount_label'        => 'Montant',
    'receipt_source_label'        => 'Source',
    'receipt_destination_label'   => 'Destination',
    'receipt_confirmed_badge'     => 'Transfert confirmé.',

    // ==================== MODAL DÉTAILS PRODUIT (index) ====================
    'product_modal_title'         => 'Détails du produit',
    'product_image_alt'           => 'Image du produit',
    'product_sku_label'           => 'SKU',
    'product_categories_label'    => 'Catégories',

    // ==================== MODAL DE SORTIE ====================
    'exit_modal_title'            => 'Confirmation de sortie',
    'exit_modal_message'          => 'Êtes-vous sûr de vouloir quitter la page ?',
    'exit_cancel_button'          => 'Annuler',
    'exit_confirm_button'         => 'Quitter',

    // ==================== ALERTES JAVASCRIPT / MESSAGES ====================
    'js_select_product'           => 'Veuillez sélectionner un produit !',
    'js_select_source'            => 'Veuillez sélectionner le magasin source !',
    'js_select_destination'       => 'Veuillez sélectionner le magasin de destination !',
    'js_same_store'               => 'Le magasin source et destination ne peuvent pas être identiques !',
    'js_valid_quantity'           => 'Veuillez saisir une quantité valide !',
    'js_stock_exceeded'           => 'La quantité ne peut pas dépasser le stock disponible ({max}) !',
    'js_product_not_found'        => 'Aucun produit trouvé',
    'js_stock_info'               => 'Stock disponible',
    'js_out_of_stock'             => 'Stock épuisé !',
    'js_max_label'                => 'Max',
];