<?php

return [
    // ==================== VALIDATION CATÉGORIES ====================
    'category_validation' => [
        'slug_required'          => 'Le champ slug est obligatoire.',
        'slug_unique'            => 'Cette entrée existe déjà, veuillez changer de slug.',
        'slug_max'               => 'Le slug ne doit pas dépasser 255 caractères.',
        'category_name_required' => 'Le champ nom de la catégorie est obligatoire.',
        'category_name_max'      => 'Le nom de la catégorie ne doit pas dépasser 255 caractères.',
    ],

    // ==================== MESSAGES FLASH CATÉGORIES ====================
    'category_store_success'   => 'Catégorie de dépense créée avec succès.',
    'category_store_error'     => 'Erreur lors de la création de la catégorie de dépense : ',
    'category_update_success'  => 'Catégorie de dépense mise à jour avec succès.',
    'category_update_error'    => 'Erreur lors de la mise à jour de la catégorie de dépense : ',
    'category_destroy_success' => 'Catégorie de dépense supprimée avec succès.',

    // ==================== VUES CATÉGORIES ====================
    'category_index_title'          => 'Liste des catégories de dépenses',
    'category_index_subtitle'       => 'Gérer vos catégories de dépense',
    'category_add_button'           => 'Ajouter une catégorie de dépense',
    'category_table_header_slug'    => 'Identifiant',
    'category_table_header_name'    => 'Nom de la catégorie',
    'category_form_title'           => 'Gestion des catégories de dépenses',
    'category_form_subtitle'        => 'Ajouter / Modifier une catégorie de dépense',
    'category_slug_label'           => 'Identifiant (slug)',
    'category_name_label'           => 'Nom de la catégorie',
    'category_submit_button'        => 'Soumettre',
    'category_update_button'        => 'Modifier',
    'category_cancel_button'        => 'Annuler',

    // ==================== VALIDATION DÉPENSES ====================
    'expense_validation' => [
        'reference_required'        => 'Le champ référence est obligatoire.',
        'reference_string'          => 'La référence doit être une chaîne de caractères.',
        'reference_max'             => 'La référence ne doit pas dépasser 255 caractères.',
        'reference_unique'          => 'La référence doit être unique, veuillez la modifier.',
        'category_id_required'      => 'Le champ catégorie est obligatoire.',
        'category_id_exists'        => 'La catégorie sélectionnée est invalide.',
        'amount_required'           => 'Le champ montant est obligatoire.',
        'amount_numeric'            => 'Le montant doit être un nombre.',
        'status_required'           => 'Le champ statut est obligatoire.',
        'status_string'             => 'Le statut doit être une chaîne de caractères.',
        'description_string'        => 'La description doit être une chaîne de caractères.',
        'store_id_exists'           => 'Le magasin sélectionné est invalide.',
    ],

    // ==================== MESSAGES FLASH DÉPENSES ====================
    'expense_store_success'   => 'Dépense créée avec succès.',
    'expense_store_error'     => 'Erreur lors de la création de la dépense : ',
    'expense_update_success'  => 'Dépense mise à jour avec succès.',
    'expense_update_error'    => 'Erreur lors de la mise à jour de la dépense : ',
    'expense_destroy_success' => 'Dépense supprimée avec succès.',
    'expense_destroy_error'   => 'La dépense n’a pas pu être supprimée : ',

    // ==================== VUE INDEX DES DÉPENSES ====================
    'index_title'                => 'Liste des dépenses',
    'index_subtitle'             => 'Gérer vos dépenses',
    'add_button'                 => 'Ajouter une dépense',
    'filter_reference'           => 'Référence',
    'filter_category'            => 'Sélectionner une catégorie',
    'filter_status'              => 'Statut',
    'filter_amount'              => 'Montant',
    'reset_button'               => 'Réinitialiser',
    'table_header_reference'     => 'Référence',
    'table_header_category'      => 'Catégorie',
    'table_header_amount'        => 'Montant',
    'table_header_status'        => 'Statut',
    'table_header_description'   => 'Description',
    'table_header_created_at'    => 'Date de création',
    'table_header_action'        => 'Action',

    // ==================== VUE CRÉATION/ÉDITION DÉPENSE ====================
    'create_title'              => 'Ajouter une dépense',
    'create_subtitle'           => 'Ajouter une nouvelle dépense',
    'edit_title'                => 'Modifier une dépense',
    'edit_subtitle'             => 'Modifier une dépense existante',
    'reference_label'           => 'Référence',
    'category_label'            => 'Catégorie',
    'select_category_option'    => 'Sélectionner la catégorie',
    'amount_label'              => 'Montant',
    'status_label'              => 'Statut',
    'select_status_option'      => 'Sélectionner le statut',
    'status_pending'            => 'En attente',
    'status_completed'          => 'Terminé',
    'description_label'         => 'Description',
    'submit_button'             => 'Soumettre',
    'cancel_button'             => 'Annuler',

    // ==================== MODAL DE SUPPRESSION ====================
    'delete_modal_title'        => 'Confirmation de suppression',
    'delete_modal_body'         => 'Voulez-vous vraiment supprimer cette dépense',
    'delete_cancel_button'      => 'Annuler',
    'delete_confirm_button'     => 'Supprimer',
];