<?php require( 'init.php' ); ?>
<?php require( 'templates/header.php' ); ?>
<?php 
    $error = false;
    if ( isset( $_POST['submit-new-post'] ) ) {
        $title = $_POST['title'];
        $excerpt = $_POST['excerpt'];
        $content = $_POST['content'];

        if ( empty( $title ) || empty( $excerpt ) || empty( $content ) ) {
            $error = true;
        }
        else {
            $new_post = [
            'id' => time(),
            'title' => $title,
            'excerpt' => $excerpt,
            'content' => $content,
            'published_on' => date( 'Y-m-d H:i:s' ),
        ];
            var_dump( $new_post );
            echo '<p class="success">Post creado correctamente</p>';
        }
    }
?>
<div id="content" >
    <?php if( $error ): ?>
        <div class="error">Todos los campos son requeridos</div>
    <?php endif; ?>
        <h1>Crear nuevo post</h1>
        <form action="" method="post">
            <p>
                <label for="title">Título (requerido)</label>
                <input type="text" name="title" id="title" value="<?php echo isset( $_POST['title'] ) ? $_POST['title'] : ''; ?>">
            </p>
            
            <p>
                <label for="excerpt">Extracto (requerido)</label>
                <input type="text" name="excerpt" id="excerpt" value="<?php echo isset( $_POST['excerpt'] ) ? $_POST['excerpt'] : ''; ?>">
            </p>
            
            <p>
                <label for="content">Contenido (requerido)</label>
                <textarea name="content" id="content" cols="30" rows="10"><?php echo isset( $_POST['content'] ) ? $_POST['content'] : ''; ?></textarea>
            </p>
            
            <p>
                <input type="submit" name="submit-new-post" value="Publicar">
            </p>
        </form>
<?php require( 'templates/footer.php' ); ?>
</body>
</html>
