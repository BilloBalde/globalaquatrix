<?php

return [
    // Messages de validation
    'validation' => [
        'paid_by_required'   => 'Veuillez sélectionner le moyen de paiement.',
        'versement_required' => 'Veuillez entrer un montant (0 si aucun).',
    ],

    // Messages de création
    'store_fully_paid'      => 'Facture :invoice mise à jour. Montant total payé par :customer.',
    'store_partial'         => 'Le montant de :amount a été versé pour la facture :invoice.',
    'store_amount_exceed'   => 'Le montant ne peut pas être négatif ou supérieur au montant total.',
    'store_error'           => 'Erreur lors de l\'ajout du paiement : ',

    // Messages de mise à jour
    'update_no_payments'        => 'Aucun paiement trouvé pour cette facture.',
    'update_cumulative_exceeds' => 'Le total cumulé des versements dépasse le montant de la facture.',
    'update_negative_reste'     => 'Calcul du reste impossible (valeur négative).',
    'update_fully_paid'         => 'Facture :invoice mise à jour. Montant total payé par :customer.',
    'update_partial'            => 'Paiement modifié avec succès. Reste à payer : :remaining FG',
    'update_not_found'          => 'Paiement ou facture non trouvé.',
    'update_error'              => 'Une erreur est survenue lors de la mise à jour : ',
    'first_payment_note'        => 'Un premier versement de :amount effectué lors de l\'émission de la facture comme avance.',
    'default_customer'          => 'Client',

    // Messages de suppression
    'destroy_reset'       => 'Paiement supprimé. La facture a été réinitialisée.',
    'destroy_success'     => 'Paiement supprimé et totaux mis à jour avec succès.',
    'destroy_not_found'   => 'Paiement ou facture introuvable.',
    'destroy_error'       => 'Une erreur est survenue : ',

    // Vue index
    'index_title'                     => 'Liste des paiements',
    'index_subtitle'                  => 'Gérer vos paiements',
    'filter_invoice_placeholder'      => 'Sélectionner une facture',
    'filter_payment_method_placeholder' => 'Sélectionner le moyen de paiement',
    'filter_date_placeholder'         => 'Date de création',
    'reset_button'                    => 'Réinitialiser',
    'table_header_invoice'            => 'Facture',
    'table_header_amount'             => 'Versement',
    'table_header_total_paid'         => 'Total payé',
    'table_header_remaining'          => 'Reste à payer',
    'table_header_paid_by'            => 'Payé par',
    'table_header_note'               => 'Note',
    'table_header_date'               => 'Date paiement',
    'table_header_admin'              => 'Admin',
    'no_action'                       => 'Aucune action',

    // Vue édition
    'edit_title'                 => 'Modifier paiement - :number',
    'amount_to_pay_label'        => 'Montant à payer',
    'received_amount_label'      => 'Montant reçu',
    'payment_type_label'         => 'Type de paiement',
    'select_payment_option'      => 'Sélectionner le mode de paiement',
    'payment_cash'               => 'Espèces',
    'payment_check'              => 'Chèque',
    'payment_orange_money'       => 'Orange Money',
    'note_label'                 => 'Note',
    'save_button'                => 'Enregistrer',
    'close_button'               => 'Fermer',
    'payment_history_title'      => 'Historique des paiements',

    // Messages JavaScript
    'js_amount_too_high_title'   => 'Montant trop élevé',
    'js_amount_too_high_text'    => 'Le montant total payé (:newTotal) ne peut pas dépasser le total de la facture (:total).',
    'js_validation_failed_title' => 'Validation échouée',
    'js_validation_failed_text'  => 'Le montant total payé (:newTotal) dépasse le montant de la facture (:total).',
];