# Actividad de práctica: catálogo de películas

Construye por tu cuenta un CRUD de películas en XML, siguiendo la estructura general del catálogo de libros. No copies los cuatro archivos cambiando únicamente los nombres: escribe primero la lectura y añade cada operación cuando la anterior funcione.

Crea `peliculas.xml` con al menos tres películas. Cada película tendrá un atributo `codigo` y los elementos `titulo`, `director` y `anio`.

```xml
<?xml version="1.0" encoding="UTF-8"?>
<videoteca>
  <pelicula codigo="P01">
    <titulo>La película de ejemplo</titulo>
    <director>Nombre del director</director>
    <anio>2020</anio>
  </pelicula>
</videoteca>
```

## Tareas

1. Crea `catalogo_peliculas.php`. Muestra una tabla con código, título, director y año, además del número total de películas.
2. Crea `nueva_pelicula.php`. Recoge los cuatro datos mediante un formulario, rechaza campos vacíos y códigos duplicados, y guarda la película en el XML.
3. Crea `editar_pelicula.php`. Permite cambiar título, director y año de una película seleccionada desde la tabla.
4. Crea `borrar_pelicula.php`. Muestra qué película se va a borrar y pide confirmación antes de guardar el XML modificado.
5. Muestra los datos XML en HTML con `htmlspecialchars()`. Comprueba que el año sea un número entero válido antes de guardarlo.

## Pruebas que debes realizar

- Añade una película con un código nuevo.
- Intenta repetir ese código.
- Modifica un director y comprueba el cambio en el XML.
- Cancela un borrado y confirma después el borrado de una película de prueba.
- Comprueba que el total de la tabla coincide siempre con los elementos `<pelicula>` del fichero.

## Entrega

- El fichero `peliculas.xml` y los cuatro archivos PHP.
- Una breve explicación de qué ocurre si intentas borrar una película cuyo código ya no existe.