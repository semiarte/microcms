<?php

require __DIR__ . '/../init.php';

if ( ! is_logged_in() ) {
	redirect_to( 'login.php' );
}

$action = isset( $_GET['action'] ) ? $_GET['action'] : '';

switch ( $action ) {
	case 'list-posts': {
		if ( isset( $_GET['delete-post'] ) ) {
			$id = $_GET['delete-post'];
			// if ( ! check_hash( 'delete-post-' . $id, $_GET['hash'] ) ) {
			// 	die( 'Hackeando, no?' );
			// }

			delete_post( $id );
			redirect_to( 'admin/index.php?action=list-posts' );
			die();
		}

		$all_posts = get_all_posts();
		require 'templates/list-posts.php';
		break;
	}
	case 'new-post': {
		$error = false;
		$title = '';
		$excerpt = '';
		$content = '';

		if ( isset( $_POST['submit-new-post'] ) ) {

			// Se ha enviado el formulario
			// collect and sanitize form data
			$title = trim( $_POST['title'] ?? '' );
			$excerpt = trim( $_POST['excerpt'] ?? '' );
			$content = trim( $_POST['content'] ?? '' );

			// remove all HTML tags to prevent XSS        
			$title = strip_tags( $title );
			$excerpt = strip_tags( $excerpt );
			$content = strip_tags( $content, '<p><a><strong><em><ul><ol><li><br>' );

			if ( empty( $title ) || empty( $content ) ) {
				$error = true;
			}
			else {
				insert_post( $title, $excerpt, $content );
				// Redirigir al blog
				redirect_to( 'admin/index.php/?action=list-posts&success=true' );
			}
		}

		require 'templates/new-post.php';
		break;
	}
	default: {
		require 'templates/admin.php';
	}
}
