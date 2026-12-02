<?php

return [
    // ==================== VALIDATION ====================
    'validation' => [
        'store_name_required'  => 'Le nom du magasin est obligatoire.',
        'store_name_string'    => 'Le nom du magasin doit être une chaîne de caractères.',
        'store_name_max'       => 'Le nom du magasin ne doit pas dépasser 255 caractères.',
        'place_id_required'    => 'Le champ lieu est obligatoire.',
        'place_id_integer'     => 'Le lieu doit être un identifiant valide.',
        'user_id_required'     => 'Le champ gérant est obligatoire.',
        'user_id_integer'      => 'Le gérant doit être un identifiant valide.',
        'status_required'      => 'Le champ statut est obligatoire.',
        'status_integer'       => 'Le statut doit être un nombre entier.',
        'status_string'        => 'Le statut doit être une chaîne de caractères.',
        'store_picture_image'  => 'Le fichier doit être une image.',
        'store_picture_mimes'  => 'L\'image doit être de type : jpeg, png, jpg.',
        'store_picture_max'    => 'L\'image ne doit pas dépasser 2 Mo.',
        'description_required' => 'La description est obligatoire.',
        'description_string'   => 'La description doit être une chaîne de caractères.',
        'description_max'      => 'La description ne doit pas dépasser 255 caractères.',
    ],

    // ==================== MESSAGES FLASH ====================
    'store_success'   => 'Magasin créé avec succès.',
    'store_error'     => 'Erreur lors de la création du magasin : ',
    'update_success'  => 'Magasin :name modifié avec succès.',
    'update_error'    => 'Erreur lors de la modification du magasin : ',
    'destroy_success' => 'Magasin supprimé avec succès.',
    'destroy_error'   => 'Erreur lors de la suppression du magasin : ',
    'destroy_first_forbidden' => 'Impossible de supprimer ce magasin car c\'est le seul.',

    // ==================== VUE INDEX ====================
    'index_title'             => 'Liste des magasins',
    'index_subtitle'          => 'Gérer vos magasins',
    'add_button'              => 'Ajouter un magasin',
    'table_header_name'       => 'Nom du magasin',
    'table_header_place'      => 'Lieu',
    'table_header_manager'    => 'Gérant',
    'table_header_picture'    => 'Image',
    'table_header_status'     => 'Statut',
    'table_header_description'=> 'Description',
    'table_header_date'       => 'Date',
    'table_header_action'     => 'Action',
    'status_active'           => 'Actif',
    'status_inactive'         => 'Inactif',
    'picture_alt'             => 'Image du magasin',
    'toggle_label'            => 'checkbox',
    'edit_icon_alt'           => 'Modifier',
    'delete_icon_alt'         => 'Supprimer',

    // ==================== VUE CRÉATION / ÉDITION ====================
    'form_title'            => 'Gestion des magasins',
    'form_subtitle'         => 'Ajouter / Modifier un magasin',
    'store_name_label'      => 'Nom du magasin',
    'place_label'           => 'Lieu',
    'select_place'          => 'Sélectionner un lieu',
    'manager_label'         => 'Gérant',
    'select_manager'        => 'Sélectionner un gérant',
    'status_label'          => 'Statut',
    'select_status_option'  => 'Sélectionner le statut',
    'status_active_option'  => 'Actif',
    'status_inactive_option'=> 'Inactif',
    'description_label'     => 'Description',
    'picture_label'         => 'Image du magasin',
    'drag_drop_text'        => 'Glissez-déposez un fichier à télécharger',
    'submit_button'         => 'Valider',
    'update_button'         => 'Modifier',
    'cancel_button'         => 'Annuler',
    'add_place_option'      => 'Ajouter un lieu',
    'add_manager_option'    => 'Ajouter un gérant',

    // ==================== VUE ÉDITION ====================
    'edit_title'        => 'Modifier un magasin',
    'edit_subtitle'     => 'Mettre à jour les informations du magasin',

    // ==================== MODAL DE SUPPRESSION ====================
    'delete_modal_title'        => 'Confirmation de suppression',
    'delete_modal_body'         => 'Voulez-vous vraiment supprimer ce magasin ?',
    'delete_modal_item_label'   => 'ID du magasin',
    'delete_cancel_button'      => 'Annuler',
    'delete_confirm_button'     => 'Supprimer',
];