<?php

return [
    // Messages de validation
    'validation' => [
        'place_name_required'   => 'Le champ nom du lieu doit être rempli.',
        'place_name_max'        => 'Le champ nom du lieu ne doit pas dépasser 25 caractères.',
        'place_name_string'     => 'Le champ nom du lieu doit être une chaîne de caractères.',
        'country_name_required' => 'Veuillez sélectionner le pays.',
        'description_required'  => 'Le champ description doit être rempli.',
    ],

    // Messages flash
    'store_success'   => 'Nouvelle localité ajoutée avec succès.',
    'update_success'  => 'Localité :id modifiée avec succès.',
    'error'           => 'Erreur : ',

    // Vue création
    'create_title'            => 'Gestion des localités',
    'create_subtitle'         => 'Ajouter / Modifier une localité',
    'place_name_label'        => 'Nom de la localité',
    'country_name_label'      => 'Pays',
    'select_country_option'   => 'Sélectionner le pays',
    'description_label'       => 'Description',
    'submit_button'           => 'Valider',
    'cancel_button'           => 'Annuler',

    // Vue édition
    'edit_title'        => 'Gestion des localités',
    'edit_subtitle'     => 'Modifier la localité :id',

    // Vue index
    'index_title'               => 'Liste des localités',
    'index_subtitle'            => 'Gérer vos localités',
    'add_button'                => 'Ajouter une localité',
    'table_header_place_name'   => 'Nom de la localité',
    'table_header_country'      => 'Pays',
    'table_header_description'  => 'Description',
    'table_header_action'       => 'Action',

    // Modal de suppression
    'delete_modal_title'        => 'Confirmation de suppression',
    'delete_modal_body'         => 'Voulez-vous vraiment supprimer la localité :id ?',
    'delete_cancel_button'      => 'Annuler',
    'delete_confirm_button'     => 'Supprimer',
];