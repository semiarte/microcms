<?php
function get_all_posts() {
    global $app_db;
    $result = mysqli_query( $app_db, 'SELECT * FROM posts ORDER BY published_on DESC' );
    if ( ! $result ) {
        die( mysqli_error( $app_db ) );
    }
    
    return mysqli_fetch_all( $result, MYSQLI_ASSOC );
}

function insert_post( $title, $excerpt, $content ) {
    global $app_db;

    $published_on = date( 'Y-m-d H:i:s' );

    $title = mysqli_real_escape_string( $app_db, $title );
    $excerpt = mysqli_real_escape_string( $app_db, $excerpt );
    $content = mysqli_real_escape_string( $app_db, $content );
    
    $query = "INSERT INTO posts 
        (title, excerpt, content, published_on) 
        VALUES ('$title', '$excerpt', '$content', '$published_on')";
    $result = mysqli_query( $app_db, $query );
    if ( ! $result ) {
        die( mysqli_error( $app_db ) );
    }
}

/**
 * Obtener un post por su ID
 * @param int $post_id El ID del post a obtener
 * @return array|null El post encontrado o null si no se encuentra
 */
function get_post( $post_id ) {
    global $app_db;
    $post_id = intval( $post_id ); // Asegurarse de que el ID es un entero para evitar inyección SQL
    $query = "SELECT * FROM posts WHERE id = $post_id";
    $result = mysqli_query( $app_db, $query );
    if ( ! $result ) {
        die( mysqli_error( $app_db ) );
    }
    $post_found = mysqli_fetch_assoc( $result );
    return $post_found;
}

/**
 * Eliminar un post por su ID
 * @param int $id El ID del post a eliminar
 */
function delete_post( $id ) {
    global $app_db;
    $id = intval( $id ); // Asegurarse de que el ID es un entero para evitar inyección SQL
    $query = "DELETE FROM posts WHERE id = $id";
    $result = mysqli_query( $app_db, $query );
    if ( ! $result ) {
        die( mysqli_error( $app_db ) );
    }
}