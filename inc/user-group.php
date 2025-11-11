<?php





function user_admin__update_custom_roles() {
    if ( get_option( 'custom_roles_version' ) < 1 ) {
        add_role(
            'user_admin',
            ( 'Redakteur + User-Admin'  ), // Display name of the role.
            array(
                'delete_others_pages'  => true,
                'delete_others_posts'  => true,
                'delete_pages' => true,
                'delete_posts' => true,
                'delete_private_pages' => true,
                'delete_private_posts'   => true,
                'delete_published_pages' => true,
                'edit_others_posts'  => true,
                'edit_pages'  => true,
                'edit_posts'  => true,
                'edit_private_pages'  => true,
                'edit_private_posts'  => true,
                'edit_published_pages'  => true,
                'edit_published_posts'  => true,
                'manage_categories'  => true,
                'manage_links'  => true,
                'moderate_comments'  => true,
                'publish_pages'  =>  true,
                'publish_posts'  => true,
                'read' => true,
                'read_private_pages' => true,
                'read_private_posts' => true,
                'list_users' => true,
                'edit_users' => true,
                'create_users' => true,
                'promote_users' => true
            )
        );
        update_option( 'custom_roles_version', 1 );
    }
}
add_action( 'init', 'user_admin__update_custom_roles' );