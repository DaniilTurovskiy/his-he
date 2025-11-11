<?php

if (function_exists('lazyblocks')) :


    $host = DB_HOST;
    $database = 'medien.his-he.de';
    $user = DB_USER;
    $password = DB_PASSWORD;


    $typo3db = new PDO('mysql:host=' . $host . ';charset=utf8; dbname=' . $database, $user, $password);


    $sql = "SELECT emp.uid, emp.lastname, emp.firstname, emp.sex, emp.title, emp.email, emp.phone, emp.fax FROM tx_hishe_domain_model_employee AS emp WHERE emp.hidden = 0 && emp.deleted = 0";
    foreach ($typo3db->query($sql) as $item => $row) {
        $choices[$item]['value'] = $row['uid'];
        $choices[$item]['label'] = $row['firstname'] . ' ' . $row['lastname'];

    }


    lazyblocks()->add_block(array(
        'title' => 'Mitarbeiter Einzelansicht',
        'icon' => 'dashicons dashicons-admin-users',
        'keywords' => array(
            0 => 'hishe',
            1 => 'his-he',
        ),
        'slug' => 'lazyblock/employee-show',
        'description' => 'Einbindung der HIS-HE Mitarbeiter',
        'category' => 'text',
        'category_label' => 'text',
        'supports' => array(
            'customClassName' => true,
            'anchor' => false,
            'align' => array(
                0 => 'wide',
                1 => 'full',
            ),
            'html' => false,
            'multiple' => true,
            'inserter' => true,
        ),
        'controls' => array(
            'control_be08f4493c' => array(
                'sort' => '1',
                'child_of' => '',
                'label' => 'Mitarbeiter',
                'name' => 'employee',
                'type' => 'select',
                'choices' => $choices,
                'default' => 'info',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_d5c8144523' => array(
                'sort' => '2',
                'child_of' => '',
                'label' => 'Bild links',
                'name' => 'image-left',
                'type' => 'image',
                'default' => '',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_d5c8144525' => array(
                'sort' => '3',
                'child_of' => '',
                'label' => 'Bild mitte',
                'name' => 'image-center',
                'type' => 'image',
                'default' => '',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_d5c8144524' => array(
                'sort' => '4',
                'child_of' => '',
                'label' => 'Bild rechts',
                'name' => 'image-right',
                'type' => 'image',
                'default' => '',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_d5c81445c4' => array(
                'sort' => '5',
                'child_of' => '',
                'label' => 'Position',
                'name' => 'position',
                'type' => 'text',
                'default' => '',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_d5c81445c5' => array(
                'sort' => '6',
                'child_of' => '',
                'label' => 'Mein Arbeitsmotto',
                'name' => 'quote',
                'type' => 'textarea',
                'default' => '',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_be08f44934' => array(
                'sort' => '7',
                'child_of' => '',
                'label' => 'Anzeige dritte Kachel',
                'name' => 'option_column_right',
                'type' => 'select',
                'choices' => array(
                    array(
                        'value' => 1,
                        'label' => 'Nur Projekte und Publikationen anzeigen',
                    ),
                    array(
                        'value' => 2,
                        'label' => 'Nur Text in Schwerpunkte anzeigen',
                    ),
                    array(
                        'value' => 3,
                        'label' => 'Schwerpunkte & Projekte/Publikationen anzeigen',
                    ),
                ),
                'default' => '1',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),

            'control_d5c81445c6' => array(
                'sort' => '8',
                'child_of' => '',
                'label' => 'Schwerpunkte',
                'name' => 'focus',
                'type' => 'classic_editor',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),

        ),
        'code' => array(
            'output_method' => 'template',
            'show_preview' => 'always'
        ),
        'condition' => array(),
    ));


endif;


