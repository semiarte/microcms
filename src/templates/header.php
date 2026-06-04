<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Micro CMS</title>
	<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
	<div class="mx-auto max-w-screen-xl pt-6">
		<nav id="site-navigation" role="navigation" class="mb-2">
			<div class="text-center">
				<h2 class="mb-6 text-4xl tracking-tight font-extrabold text-gray-900">Micro CMS</h2>
			</div>
			<ul class="flex space-x-4 justify-center bg-gray-100 py-4 border border-gray-200 gap-4">
				<li><a href="<?php echo SITE_URL; ?>/index.php">Blog</a></li>
				<?php if ( is_logged_in() ): ?>
				<li><a href="<?php echo SITE_URL; ?>/?logout=true">Logout</a></li>
				<li><a href="<?php echo SITE_URL; ?>/admin/index.php">Administración</a></li>
			<?php else: ?>
				<li><a href="<?php echo SITE_URL; ?>/login.php">Login</a></li>
			<?php endif; ?>
			</ul>
		</nav>

	<div id="content">