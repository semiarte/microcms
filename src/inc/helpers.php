<?php

/**
 * Redirige a una URL
 *
 * @param $path
 */
function redirect_to( $path ) {
    header( 'Location: ' . SITE_URL . '/' . $path );
    exit();
}

function generate_hash( $action ) {
    return md5( $action );
}

function check_hash( $action, $hash ) {
    if ( generate_hash( $action ) !== $hash ) {
        return true; // Hash no válido
    }
    return false; // Hash válido
}

function is_logged_in() {
	$is_user_logged_in = isset( $_SESSION['user'] ) && $_SESSION['user'] === ADMIN_USER;
	return $is_user_logged_in;
}

function login( $username, $password ) {
	if ( $username === ADMIN_USER && $password === ADMIN_PASS ) {
		$_SESSION['user'] = ADMIN_USER;
		return true;
	}

	return false;
}

function logout() {
	unset( $_SESSION['user'] );
	redirect_to( 'index.php' );
	session_destroy();
}