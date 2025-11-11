<?php
add_action('show_user_profile', 'extra_user_profile_fields');
add_action('edit_user_profile', 'extra_user_profile_fields');

function extra_user_profile_fields($user)
{ ?>
    <h3><?php _e("Zusätzliche Informationen", "blank"); ?></h3>

    <table class="form-table">
        <tr>
            <th><label for="website"><?php _e("HIS-HE Profilseite"); ?></label></th>
            <td>
                <input type="text" name="website" id="website"
                       value="<?php echo esc_attr(get_the_author_meta('website', $user->ID)); ?>" class="regular-text"/><br/>
                <span class="description"><?php _e("Bitte geben Sie den Link zu Ihrer HIS-HE Profilseite an."); ?></span>
            </td>
        </tr>
        <tr>
            <th><label for="facebook"><?php _e("Facebook Link"); ?></label></th>
            <td>
                <input type="text" name="facebook" id="facebook"
                       value="<?php echo esc_attr(get_the_author_meta('facebook', $user->ID)); ?>"
                       class="regular-text"/><br/>
                <span class="description"><?php _e("Bitte geben Sie den Link zu Ihrer Facebook Profilseite an."); ?></span>
            </td>
        </tr>
        <tr>
            <th><label for="twitter"><?php _e("twitter Link"); ?></label></th>
            <td>
                <input type="text" name="twitter" id="twitter"
                       value="<?php echo esc_attr(get_the_author_meta('twitter', $user->ID)); ?>" class="regular-text"/><br/>
                <span class="description"><?php _e("Bitte geben Sie den Link zu Ihrer Twitter Profilseite an."); ?></span>
            </td>
        </tr>
    </table>


<?php }


add_action('personal_options_update', 'save_extra_user_profile_fields');
add_action('edit_user_profile_update', 'save_extra_user_profile_fields');

function save_extra_user_profile_fields($user_id)
{
    if (empty($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'update-user_' . $user_id)) {
        return;
    }

    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }
    update_user_meta($user_id, 'website', $_POST['website']);
    update_user_meta($user_id, 'twitter', $_POST['twitter']);
    update_user_meta($user_id, 'facebook', $_POST['facebook']);

}


