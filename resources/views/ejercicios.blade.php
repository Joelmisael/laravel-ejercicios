<!DOCTYPE html>
<html>

<head>
    <title>Ejercicios Laravel</title>
</head>

<body>

<h2>Menu</h2>

<form method="POST" action="/ejercicios">

@csrf

<select name="opcion">
<option value="1">Mayor de tres numeros</option>
<option value="2">Numero primo</option>
<option value="3">Entrada y salida</option>
</select>

<br><br>

<h3>Mayor de tres numeros</h3>
<input type="number" name="a" placeholder="Numero 1">
<input type="number" name="b" placeholder="Numero 2">
<input type="number" name="c" placeholder="Numero 3">

<h3>Numero primo</h3>
<input type="number" name="n" placeholder="Numero">

<h3>Entrada y salida</h3>
<input type="text" name="nombre" placeholder="Nombre">
<input type="number" name="edad" placeholder="Edad">

<br><br>

<button type="submit">Calcular</button>

</form>

@if(isset($resultado))
<h3>{{ $resultado }}</h3>
@endif

</body>

</html>