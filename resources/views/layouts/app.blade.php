<!DOCTYPE html> 
<html lang="en">
	<head>     
		<meta charset="UTF-8">     
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>@yield('title', 'Mi Aplicación')</title>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" crossorigin="anonymous">
	</head>
	<body>     
		<header>         
			<h1>Mi Aplicación</h1>         
			<nav>             
				<a href="/clientes">Clientes</a>
				<a href="/creditos">Créditos</a>
			</nav>     
		</header>      
		<main>        
			@yield('content')     
		</main>      
		<footer>         
			<p>&copy; 2025 Casa Mazatlán</p>     
		</footer> 
	</body> 
</html>

@yield('Styles')