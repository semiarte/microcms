<?php require( 'init.php' ); ?>
<?php 
    
    $error = false;
    if ( isset( $_POST['submit-new-post'] ) ) {
        // collect and sanitize form data
        $title = trim( $_POST['title'] ?? '' );
        $excerpt = trim( $_POST['excerpt'] ?? '' );
        $content = trim( $_POST['content'] ?? '' );

        // remove all HTML tags to prevent XSS        
        $title = strip_tags( $title );
        $excerpt = strip_tags( $excerpt );
        $content = strip_tags( $content, '<p><a><strong><em><ul><ol><li><br>' );

        if ( empty( $title ) || empty( $excerpt ) || empty( $content ) ) {
            $error = true;
        }
        else {
            insert_post( $title, $excerpt, $content );
            // redireccionar a la página de inicio
            redirect_to( 'index.php?succes=true' );
        }
    }
?>
<?php require( 'templates/header.php' ); ?>
    <div class="py-6 px-8">
    <?php if( $error ): ?>
        <div class="bg-red-300 mb-8 p-6 rounded font-medium text-center">Todos los campos son requeridos</div>
    <?php endif; ?>
        <h3 class="mb-6 text-2xl tracking-tight font-extrabold text-gray-900">Crear nuevo post</h3>
        <form action="" method="post">
            <div class="mb-5">
                <label for="title" class="block mb-2.5 text-sm font-medium text-heading">Título (requerido)</label>
                <input type="text" name="title" id="title" class="border border-gray-200 text-heading text-sm rounded focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" value="<?php echo isset( $_POST['title'] ) ? 
                    htmlspecialchars( $_POST['title'], ENT_QUOTES ) : ''; ?>">
            </div>
            
            <div class="mb-5">
                <label for="excerpt" class="block mb-2.5 text-sm font-medium text-heading">Extracto (requerido)</label>
                <input type="text" name="excerpt" id="excerpt" class="border border-gray-200 text-heading text-sm rounded focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" value="<?php echo isset( $_POST['excerpt'] ) ? 
                    htmlspecialchars( $_POST['excerpt'], ENT_QUOTES ) : ''; ?>">
            </div>
            
            <div class="mb-5">
                <label for="content" class="block mb-2.5 text-sm font-medium text-heading">Contenido (requerido)</label>
                <textarea name="content" id="content" class="border border-gray-200 text-heading text-sm rounded focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" cols="30" rows="10"><?php echo isset( $_POST['content'] ) ? 
                    htmlspecialchars( $_POST['content'], ENT_QUOTES ) : ''; ?></textarea>
            </div>
            
            <input class="text-white bg-blue-600 box-border border border-transparent cursor-pointer shadow-xs font-medium leading-5 rounded text-sm px-4 py-2.5 focus:outline-none" type="submit" name="submit-new-post" value="Publicar">
        </form>
    </div>
<?php require( 'templates/footer.php' ); ?>
</body>
</html>
