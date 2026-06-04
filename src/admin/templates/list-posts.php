<?php require __DIR__ . '/../../templates/header.php'; ?>
<div class="py-6 p max-w-lg mx-auto">
<?php if ( isset( $_GET['success'] ) ): ?>
	<div class="bg-lime-300 p-6 rounded font-medium text-center">
		El post ha sido creado
	</div>
<?php endif; ?>

<table class="w-full">
	<?php foreach ( $all_posts as $post ): ?>
		<tr class="leading-8 border-b border-gray-200">
			<td><?php echo $post['title']; ?></td>
			<td><a href="<?php echo SITE_URL . '/admin/index.php?action=list-posts&delete-post=' . $post['id'] ?>&hash=<?php echo generate_hash( 'delete-post-' . $post['id'] ); ?>">Delete</a></td>
		</tr>
	<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../templates/footer.php'; ?>
</div>