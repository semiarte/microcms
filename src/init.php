<?php
if  (! file_exists( __DIR__ . '/config.php' ) ) {
    die( 'Archivo de configuración no encontrado. Asegúrate de que config.php existe en el directorio raíz.' );
}

session_start();

require( __DIR__ . '/config.php' );
$app_db = mysqli_connect( DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT );
if ( ! $app_db ) {
    die( 'Error al conectar a la base de datos: ' . mysqli_connect_error() );
}

require( __DIR__ . '/inc/class-db.php' );
require( __DIR__ . '/inc/post.php' );
require( __DIR__ . '/inc/helpers.php' );

if ( isset( $_GET['logout'] ) ) {
	logout();
}