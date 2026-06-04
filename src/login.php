<?php require( __DIR__ . '/init.php' ) ?>
<?php
$error = false;

if ( isset( $_POST['submit-login'] ) ) {
	if ( check_hash( 'login', $_POST['hash'] ) ) {
		die( 'Hackeando, no?' );
	}

	if ( ! login( $_POST['username'], $_POST['password'] ) ) {
		$error = true;
	}
}

if ( is_logged_in() ) {
	redirect_to( 'index.php' );
}

?>

<?php require( __DIR__ . '/templates/header.php' ); ?>

<div class="py-6 px-8">
<?php if ( $error ): ?>
	<div class="bg-red-300 mb-8 p-6 rounded font-medium text-center"><?php echo "Error de usuario o contraseña." ?></div>
<?php endif; ?>
<h3 class="mb-6 text-2xl tracking-tight font-extrabold text-gray-900">Login</h3>
<form action="" method="post">
	<div class="mb-5">
		<label for="username" class="block mb-2.5 text-sm font-medium text-heading">Usuario</label>
		<input type="text" name="username" id="username" class="border border-gray-200 text-heading text-sm rounded focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs">
	</div>

	<div class="mb-5">
		<label for="password" class="block mb-2.5 text-sm font-medium text-heading">Contraseña</label>
		<input type="password" name="password" id="password" class="border border-gray-200 text-heading text-sm rounded focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs">
	</div>

	<input  type="hidden" name="hash" value="<?php echo htmlspecialchars( generate_hash( 'login' ), ENT_QUOTES ); ?>">

	<input class="text-white bg-blue-600 box-border border border-transparent cursor-pointer shadow-xs font-medium leading-5 rounded text-sm px-4 py-2.5 focus:outline-none" type="submit" name="submit-login" value="Login">
	
</form>
</div>

<?php require( __DIR__ . '/templates/footer.php' ); ?>
