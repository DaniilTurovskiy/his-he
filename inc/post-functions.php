<?php
function wpdocs_excerpt_more($more)
{
    return '...';
}

add_filter('excerpt_more', 'wpdocs_excerpt_more');

add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_author()) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif (is_tax()) { //for custom post types
        $title = sprintf(__('%1$s'), single_term_title('', false));
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    }
    return $title;
});

add_filter('get_avatar_url', 'wpua_get_avatar_url', 50, 3);
function wpua_get_avatar_url($url, $id_or_email, $args)
{
    if (class_exists('WP_User_Avatar_Functions') && $id_or_email != 'unknown@gravatar.com') {
        global $wpua_functions;
        $url = $wpua_functions->get_wp_user_avatar_src($id_or_email, $args['size']);
    }
    return $url;
}


function get_hishe_author($id)
{

    $author_displayname = get_the_author_meta('display_name', $id);
    $author_nickname = get_the_author_meta('nickname', $id);
    $author_fullname = ('' != get_the_author_meta('first_name', $id) && '' != get_the_author_meta('last_name', $id)) ? get_the_author_meta('first_name', $id) . ' ' . get_the_author_meta('last_name', $id) : '';
    $author_email = get_the_author_meta('email', $id);
    $author_description = get_the_author_meta('description', $id);
//    $author_name = ('' != trim($author_nickname)) ? $author_nickname : (trim($author_displayname) != '') ? $author_displayname : $author_fullname;
//    $show_author_email = get_theme_mod('post_author_email', false);
//    $show_project_author_email = get_theme_mod('project_author_email', false);





    ?>

    <div class="author-bio mt-3">
        <div class="row">
            <div class="avatar">


                <?php echo get_avatar(get_the_author_meta('user_email', $id), 320, null, false, array('scheme' => 'https', 'class' => 'rounded-circle')); ?>
            </div>


            <span class="vcard author">
                    <b class="fn"><?php echo esc_html($author_fullname); ?></b>
                    <ul class="list-inline list-unstyled social-list author-social ">


                    <li>
                        <a href="mailto:<?php echo get_the_author_meta('user_email', $id) ?>">
                                E-Mail
                        </a>
                    </li>
                    <?php
                    $twitter_profile = get_the_author_meta('twitter', $id);
                    if ($twitter_profile && '' != $twitter_profile) {
                        ?>
                        <li>
                            <a href="<?php echo esc_url($twitter_profile); ?>">
                                <i class="fa fa-twitter"></i>
                            </a>
                        </li>
                        <?php
                    }

                    $fb_profile = get_the_author_meta('facebook', $id);
                    if ($fb_profile && '' != $fb_profile) {
                        ?>
                        <li>
                            <a href="<?php echo esc_url($fb_profile); ?>">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                        <?php
                    }

                    ?>
                    </ul>
                </span>
                <?php
                if ('' != trim($author_description)) {
                    echo  "<div>".wp_kses_post($author_description)."</div>";
                }
                ?>
            <?php

            if (get_the_author_meta('website', $id) != "") {
                ?>
                <div class="linkToHisHe mb-5">
                    <a href="<?php echo get_the_author_meta('website', $id); ?>" class="btn"><button>HIS-HE Profilseite</button></a>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="borderBottom"></div>
    </div>
    <!--end of author-bio-->
    <?php
}


?>


