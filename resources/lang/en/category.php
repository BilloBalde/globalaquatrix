<?php

return [
    // Page d’index
    'index_title'       => 'Liste des catégories',
    'index_subtitle'    => 'Gérer vos catégories',
    'add_button'        => 'Ajouter une catégorie',
    'table_slug'        => 'Identifiant',
    'table_description' => 'Description',
    'table_action'      => 'Action',

    // Page de création / édition
    'page_title'        => 'Gestion de Catégorie',
    'page_subtitle'     => 'Ajouter / Modifier Catégorie Emballage',
    'slug_label'        => 'Identifiant',
    'description_label' => 'Description',
    'submit_button'     => 'Enregistrer',
    'update_button'     => 'Modifier',
    'cancel_button'     => 'Annuler',

    // Modal de suppression
    'modal_title'             => 'Confirmation',
    'modal_confirm_message'   => 'Voulez-vous vraiment supprimer cette catégorie ?',
    'modal_item_label'        => 'Identifiant de la catégorie',
    'modal_delete_button'     => 'Supprimer',
    'modal_cancel_button'     => 'Annuler',

    // Messages de validation
    'validation' => [
        'slug_required'       => 'L\'identifiant est requis.',
        'slug_unique'         => 'L\'identifiant doit être unique, il existe déjà.',
        'description_required'=> 'La description de la catégorie est requise.',
        'description_string'  => 'La description doit être une chaîne de caractères.',
    ],

    // Messages flash du contrôleur
    'store_success'    => 'Catégorie créée avec succès.',
    'store_error'      => 'Erreur lors de la création de la catégorie : ',
    'update_success'   => 'Catégorie modifiée avec succès.',
    'update_error'     => 'Erreur lors de la modification de la catégorie : ',
    'delete_success'   => 'Catégorie supprimée avec succès.',
    'delete_error'     => 'Impossible de supprimer cette catégorie : ',
    'delete_first_forbidden' => 'Impossible de supprimer cette catégorie, car elle est la seule.',
];