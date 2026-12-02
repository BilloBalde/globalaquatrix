<?php

return [
    // ==================== VALIDATION ====================
    'validation' => [
        'montantfg_required' => 'Le montant FG est obligatoire.',
        'montantfg_numeric'  => 'Le montant FG doit être numérique.',
        'amountusd_required' => 'Le montant USD est obligatoire.',
        'amountusd_numeric'  => 'Le montant USD doit être numérique.',
        'frais_numeric'      => 'Les frais doivent être numériques.',
        'tauxrmb_required'   => 'Le taux de change RMB est obligatoire.',
        'tauxrmb_numeric'    => 'Le taux de change RMB doit être numérique.',
    ],

    // ==================== MESSAGES FLASH ====================
    'store_success'          => 'Virement enregistré avec succès.',
    'store_error'            => 'Erreur lors de l\'enregistrement du virement : ',
    'update_success'         => 'Virement modifié avec succès.',
    'update_error'           => 'Erreur lors de la modification du virement : ',
    'destroy_success'        => 'Virement supprimé avec succès.',
    'destroy_error'          => 'Erreur lors de la suppression du virement : ',
    'already_received_error' => 'Ce virement est déjà marqué comme reçu.',
    'mark_received_success'  => 'Le statut du virement a été mis à jour avec succès vers "reçu".',
    'mark_received_error'    => 'Erreur lors de la mise à jour du statut du virement : ',

    // ==================== VUES CRÉATION / ÉDITION ====================
    'create_title'      => 'Ajouter un virement',
    'create_subtitle'   => 'Créer un nouveau virement',
    'edit_title'        => 'Modifier un virement',
    'edit_subtitle'     => 'Mettre à jour le virement',
    'montantfg_label'   => 'Montant FG',
    'amountusd_label'   => 'Montant USD',
    'frais_label'       => 'Frais',
    'submit_button'     => 'Enregistrer',
    'update_button'     => 'Modifier',
    'cancel_button'     => 'Annuler',

    // ==================== VUE INDEX ====================
    'index_title'              => 'Liste des virements',
    'index_subtitle'           => 'Gérer vos virements',
    'add_button'               => 'Ajouter un virement',
    'table_header_id'          => 'ID',
    'table_header_montantfg'   => 'Montant FG',
    'table_header_amountusd'   => 'Montant USD',
    'table_header_frais'       => 'Frais',
    'table_header_tauxrmb'     => 'Taux RMB',
    'table_header_amountrmb'   => 'Montant RMB',
    'table_header_status'      => 'Statut',
    'table_header_action'      => 'Action',
    'status_confirmed'         => 'Confirmé',
    'status_received'          => 'Reçu',
    'mark_received_button'     => 'Marquer reçu',
    'delete_confirm_message'   => 'Supprimer ce virement ?',
    'delete_button'            => 'Supprimer',
    'subtotal_label'           => 'Sous-total',
    'currency_fg'              => 'FG',

    // ==================== VUE "MARQUER COMME REÇU" ====================
    'received_title'              => 'Marquer comme reçu',
    'received_subtitle'           => 'Entrer le taux de change RMB',
    'tauxrmb_label'               => 'Taux RMB',
    'calculated_amountrmb_label'  => 'Montant RMB calculé',
];