<?php

if ( function_exists( 'lazyblocks' ) ) :


    $host       = DB_HOST;
    $database   = 'medien.his-he.de';
    $user       = DB_USER;
    $password   = DB_PASSWORD;


    $typo3db = new PDO('mysql:host='.$host.';charset=utf8; dbname='.$database, $user, $password);


    $sql = "SELECT emp.uid, emp.lastname, emp.firstname, emp.sex, emp.title, emp.email, emp.phone, emp.fax FROM tx_hishe_domain_model_employee AS emp WHERE emp.hidden = 0 && emp.deleted = 0";
    foreach($typo3db->query($sql) as $item => $row){
        $choices[$item]['value'] = $row['uid'];
        $choices[$item]['label'] = $row['firstname'].' '.$row['lastname'];
    }





    lazyblocks()->add_block( array(
        'title' => 'Mitarbeiter Kachel',
        'icon' => 'dashicons dashicons-admin-users',
        'keywords' => array(
            0 => 'hishe',
            1 => 'his-he',
        ),
        'slug' => 'lazyblock/employee',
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
                'label' => 'Bild',
                'name' => 'image',
                'type' => 'image',
                'default' => '',
                'checked' => 'false',
                'placement' => 'inspector',
                'save_in_meta' => 'false',
                'save_in_meta_name' => '',
            ),
            'control_d5c81445c4' => array(
                'sort' => '3',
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
                'sort' => '4',
                'child_of' => '',
                'label' => 'Verlinkung',
                'name' => 'link',
                'type' => 'url',
                'default' => '',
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
        'condition' => array(
        ),
    ) );



endif;


