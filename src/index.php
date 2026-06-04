<?php require( __DIR__ . '/init.php' ); ?>
<?php 
	if ( isset( $_GET['delete-post'] ) ) {
		$id = $_GET['delete-post'];
		if ( check_hash( 'delete-post-' . $id, $_GET['hash'] ) ) {
			die( 'Hash no válido. Operación no autorizada.' );
		}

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
	<?php require( __DIR__ . '/templates/header.php' ); ?>
	<div class="grid gap-8 lg:grid-cols-2 px-8 my-12">
		<?php foreach ( $all_posts as $post ): ?>
			<article class="p-6 bg-white rounded-lg border border-gray-200 shadow-md">
				<header>
					<h2 class="text-lg font-medium">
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
					<p class="text-sm mb-8">
						<strong>Publicada en:</strong>
						<?php echo date( 'd M Y', strtotime( $post['published_on'] ) );	?>
					</p>			
				</footer>
			</article>
		<?php endforeach; ?>
	</div>
<?php require( __DIR__ . '/templates/footer.php' ); ?>
</body>
</html>
