<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tpmtours3_add_meta_boxes() {
    add_meta_box( 'tpmtours3_details', __( 'Tour Details & Booking', 'tpm-tours' ), 'tpmtours3_render_details', 'mde_tour', 'normal', 'high' );
}
add_action( 'add_meta_boxes_mde_tour', 'tpmtours3_add_meta_boxes' );

function tpmtours3_field_value( $post_id, $key ) { return get_post_meta( $post_id, '_mde_' . $key, true ); }

function tpmtours3_render_details( $post ) {
    wp_nonce_field( 'tpmtours3_save_tour', 'tpmtours3_nonce' );
    $fields = array(
        'price' => array( __( 'Adult price', 'tpm-tours' ), 'text', '195' ),
        'child_price' => array( __( 'Child price', 'tpm-tours' ), 'text', '140' ),
        'infant_price' => array( __( 'Infant price', 'tpm-tours' ), 'text', '0' ),
        'currency' => array( __( 'Currency', 'tpm-tours' ), 'text', 'EUR' ),
        'old_price' => array( __( 'Old / compare-at price', 'tpm-tours' ), 'text', '225' ),
        'duration' => array( __( 'Duration', 'tpm-tours' ), 'text', '3 Days / 2 Nights' ),
        'location' => array( __( 'Route / destination', 'tpm-tours' ), 'text', 'Marrakech → Merzouga' ),
        'private_shared' => array( __( 'Travel style', 'tpm-tours' ), 'text', 'Private' ),
        'badge' => array( __( 'Card badge', 'tpm-tours' ), 'text', 'Best Seller' ),
        'group_size' => array( __( 'Group size', 'tpm-tours' ), 'text', 'Up to 12 guests' ),
        'transport' => array( __( 'Transport', 'tpm-tours' ), 'text', 'Air-conditioned vehicle' ),
        'languages' => array( __( 'Languages', 'tpm-tours' ), 'text', 'English, French, Arabic' ),
        'start_time' => array( __( 'Typical start time', 'tpm-tours' ), 'text', '07:30' ),
        'meeting_point' => array( __( 'Meeting point / pickup zone', 'tpm-tours' ), 'text', 'Marrakech accommodation / agreed pickup point' ),
        'cancellation' => array( __( 'Cancellation summary', 'tpm-tours' ), 'text', 'Free cancellation up to 24 hours before departure' ),
        'capacity' => array( __( 'Daily capacity', 'tpm-tours' ), 'number', '12' ),
        'booking_url' => array( __( 'Custom booking URL (optional)', 'tpm-tours' ), 'url', '' ),
        'product_id' => array( __( 'WooCommerce product ID (optional)', 'tpm-tours' ), 'number', '' ),
        'featured' => array( __( 'Feature on homepage', 'tpm-tours' ), 'checkbox', '' ),
        'instant_confirmation' => array( __( 'Instant confirmation message', 'tpm-tours' ), 'checkbox', '' ),
        'likely_sellout' => array( __( 'Show “Likely to sell out” badge', 'tpm-tours' ), 'checkbox', '' ),
        'reserve_pay_later' => array( __( 'Show flexible payment message', 'tpm-tours' ), 'checkbox', '' ),
    );
    echo '<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px 18px">';
    foreach ( $fields as $key => $field ) {
        $value = tpmtours3_field_value( $post->ID, $key );
        echo '<p style="margin:0"><label style="display:block;font-weight:600;margin-bottom:6px">' . esc_html( $field[0] ) . '</label>';
        if ( 'checkbox' === $field[1] ) {
            echo '<label><input type="checkbox" name="tpmtours3_' . esc_attr( $key ) . '" value="1" ' . checked( $value, '1', false ) . '> ' . esc_html__( 'Yes', 'tpm-tours' ) . '</label>';
        } else {
            echo '<input class="widefat" type="' . esc_attr( $field[1] ) . '" name="tpmtours3_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $field[2] ) . '">';
        }
        echo '</p>';
    }
    echo '</div>';

    $areas = array(
        'highlights' => __( 'Highlights — one item per line', 'tpm-tours' ),
        'itinerary' => __( 'Itinerary — Title | Description | Note, one day per line', 'tpm-tours' ),
        'included' => __( 'Included — one item per line', 'tpm-tours' ),
        'excluded' => __( 'Not included — one item per line', 'tpm-tours' ),
        'important_info' => __( 'Important information / what to bring — one item per line', 'tpm-tours' ),
        'not_suitable' => __( 'Not suitable for — one item per line', 'tpm-tours' ),
        'faq' => __( 'Tour FAQ — Question | Answer, one question per line', 'tpm-tours' ),
        'blocked_dates' => __( 'Blocked dates — YYYY-MM-DD or YYYY-MM-DD..YYYY-MM-DD, one per line', 'tpm-tours' ),
        'gallery_ids' => __( 'Gallery attachment IDs — comma separated (optional)', 'tpm-tours' ),
    );
    foreach ( $areas as $key => $label ) {
        $value = tpmtours3_field_value( $post->ID, $key );
        echo '<p><label style="display:block;font-weight:600;margin-bottom:6px">' . esc_html( $label ) . '</label><textarea class="widefat" rows="4" name="tpmtours3_' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea></p>';
    }
    echo '<p><em>' . esc_html__( 'This plugin stores data and booking logic only. Public HTML/CSS remains controlled by the theme, preventing layout collisions.', 'tpm-tours' ) . '</em></p>';
}

function tpmtours3_price_number( $value ) {
    $value = preg_replace( '/[^0-9,\.]/', '', (string) $value );
    if ( false !== strpos( $value, ',' ) && false === strpos( $value, '.' ) ) { $value = str_replace( ',', '.', $value ); }
    return max( 0, (float) $value );
}

function tpmtours3_save_tour( $post_id ) {
    if ( ! isset( $_POST['tpmtours3_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tpmtours3_nonce'] ) ), 'tpmtours3_save_tour' ) ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }

    $text_keys = array( 'price','child_price','infant_price','currency','old_price','duration','location','private_shared','badge','group_size','transport','languages','start_time','meeting_point','cancellation','capacity','booking_url','product_id' );
    foreach ( $text_keys as $key ) {
        if ( isset( $_POST['tpmtours3_' . $key] ) ) {
            $value = sanitize_text_field( wp_unslash( $_POST['tpmtours3_' . $key] ) );
            if ( 'booking_url' === $key ) { $value = esc_url_raw( $value ); }
            if ( 'product_id' === $key ) { $value = (string) absint( $value ); }
            update_post_meta( $post_id, '_mde_' . $key, $value );
            if ( 'price' === $key ) { update_post_meta( $post_id, '_mde_price_num', tpmtours3_price_number( $value ) ); }
        }
    }
    foreach ( array( 'highlights','itinerary','included','excluded','important_info','not_suitable','faq','blocked_dates','gallery_ids' ) as $key ) {
        if ( isset( $_POST['tpmtours3_' . $key] ) ) {
            update_post_meta( $post_id, '_mde_' . $key, sanitize_textarea_field( wp_unslash( $_POST['tpmtours3_' . $key] ) ) );
        }
    }
    foreach ( array( 'featured','instant_confirmation','likely_sellout','reserve_pay_later' ) as $key ) {
        update_post_meta( $post_id, '_mde_' . $key, isset( $_POST['tpmtours3_' . $key] ) ? '1' : '0' );
    }
}
add_action( 'save_post_mde_tour', 'tpmtours3_save_tour' );
