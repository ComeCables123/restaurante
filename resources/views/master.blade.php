<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @yield('pestaña')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
  rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <nav style="background-color:lightcoral;">
		<ul class="text-center">
			<li><a href="{{ url('/botanico-caracteristicas') }}">Página principal</a></li>
			<li><a href="{{ url('/botanico-historia') }}">Hacer pedido</a></li>
			<li><a href="{{ url('/botanico-ubicacion') }}">Administrar pedido</a></li>
			<li><a href="{{ url('/botanico-formulario') }}">No se</a></li>
			<li><a href="{{ url('/registrar') }}">No se</a></li>
		</ul>
	</nav>
      </div>
    </div>
<nav>

<div class=container mt-4>
  @yield('titulo')
  @yield('contenido')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
