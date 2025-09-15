<?php
/**
 * Plugin Name: User Profile
 * Description: Adds a safe custom field to user profile admin.
 * Version: 1.0
 * Author: Masunulla
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* Show field on profile pages */
function uef_show_extra_profile_field( $user ) {
    // nonce for security
    wp_nonce_field( 'uef_save_extra_profile', 'uef_extra_profile_nonce' );
    $value = get_user_meta( $user->ID, 'uef_extra_phone', true );
    ?>
    <h2>Extra Info</h2>
    <table class="form-table">
        <tr>
            <th><label for="uef_extra_phone">Phone (extra)</label></th>
            <td>
                <input type="text" name="uef_extra_phone" id="uef_extra_phone" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
                <p class="description">Add an extra phone number or note.</p>
            </td>
        </tr>
    </table>
    <?php
}
add_action( 'show_user_profile', 'uef_show_extra_profile_field' );
add_action( 'edit_user_profile', 'uef_show_extra_profile_field' );

/* Save field safely */
function uef_save_extra_profile_field( $user_id ) {
    // capability check
    if ( ! current_user_can( 'edit_user', $user_id ) ) {
        return false;
    }

    // check nonce
    if ( ! isset( $_POST['uef_extra_profile_nonce'] ) || ! wp_verify_nonce( $_POST['uef_extra_profile_nonce'], 'uef_save_extra_profile' ) ) {
        return false;
    }

    if ( isset( $_POST['uef_extra_phone'] ) ) {
        $phone = sanitize_text_field( wp_unslash( $_POST['uef_extra_phone'] ) );
        update_user_meta( $user_id, 'uef_extra_phone', $phone );
    } else {
        // optionally delete meta if empty
        delete_user_meta( $user_id, 'uef_extra_phone' );
    }
}
add_action( 'personal_options_update', 'uef_save_extra_profile_field' );
add_action( 'edit_user_profile_update', 'uef_save_extra_profile_field' );
