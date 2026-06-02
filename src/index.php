<?php require( 'init.php' ); ?>
<?php 

	if ( isset( $_GET['delete-post'] ) ) {
		$id = $_GET['delete-post'];
		delete_post( $id );
		redirect_to( 'index.php' ); 
		exit();
	}

	$all_posts = get_all_posts();

	$post_found = false;
	if ( isset( $_GET['view'] ) ) {
		$post_found = get_post( $_GET['view'] );
		if ( $post_found ) {
			$all_posts = [ $post_found ];
		}
}
?>
	<?php require( 'templates/header.php' ); ?>
	<?php if ( isset( $_GET['succes'] ) && $_GET['succes'] === 'true' ): ?>
		<div class="success">Post publicado correctamente</div>
	<?php endif; ?>
	<div class="posts">
		<?php foreach ( $all_posts as $post ): ?>
			<article class="post">
				<header>
					<h2 class="post-title">
						<a href="?view=<?php echo $post['id']; ?>"><?php echo $post['title']; ?></a>
					</h2>
				</header>
				<div class="post-content">
					<?php if ( $post_found ): ?>
						<?php echo $post['content']; ?>
					<?php else: ?>
						<?php echo $post['excerpt']; ?>
					<?php endif; ?>
				</div>
				<footer>
					<span class="post-date">
						Publicada en:
						<?php echo date( 'd M Y', strtotime( $post['published_on'] ) );	?>
						<div class="delete-post">
							<a href="?delete-post=<?php echo $post['id']; ?>">Eliminar post</a>
						</div>
					</span>
				</footer>
			</article>
		<?php endforeach; ?>
	</div>
<?php require( 'templates/footer.php' ); ?>
</body>
</html>
