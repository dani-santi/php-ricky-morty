

<?php
//conectar con api-cliente
require __DIR__ . "/api-cliente.php";
//$producto = null;
//$error = "";

//filtros Busqueda
$nombreBusqueda = $_GET["nombre"] ?? ""; //Busqueda por  Nombre
$estadoFiltro = $_GET["estado"] ?? ""; //Filtro por Estado
$especieFiltro = $_GET["especie"] ?? ""; //filtro por Especie
$generoFiltro = $_GET["genero"] ?? "";  //Filtro Por Género

$datos = apiGet("https://rickandmortyapi.com/api/character");

$personajes = $datos["results"];

//Estado, Especies, Generos
$estados = array_unique(array_column($personajes, "status"));
$especies = array_unique(array_column($personajes, "species"));
$generos = array_unique(array_column($personajes, "gender"));

//filtros 
if (trim($nombreBusqueda) !== "") {
    $personajes = array_filter($personajes, fn($personaje) => strpos($personaje["name"], $nombreBusqueda) !== false);
    }

if ($estadoFiltro !== "") {
    $personajes = array_filter($personajes, fn($personaje) => $personaje["status"] === $estadoFiltro);
    }

if ($especieFiltro !== "") {
    $personajes = array_filter($personajes, fn($personaje) => $personaje["species"] === $especieFiltro);
    }

if ($generoFiltro !== "") {
    $personajes = array_filter($personajes, fn($personaje) => $personaje["gender"] === $generoFiltro);
    }

?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rick & Morty Explorer</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <!-- CABECERA -->

    <header class="cabecera">

        <a href="inicio.php" class="logo">
            Rick &amp; Morty Explorer
        </a>

        <nav>
            <a href="inicio.php">Inicio</a>
            <a href="inicio.php">Personajes</a>
        </nav>

    </header>

    <!-- PORTADA -->

    <section class="hero">

        <span>EXPLORA EL MULTIVERSO</span>
        <h1>Un universo de personajes</h1>
        <p>
            Descubre los habitantes de todas las dimensiones
            de Rick y Morty.
        </p>

    </section>

    <main>

        <!-- FORMULARIO DE BÚSQUEDA -->

        <form class="filtros" method="GET" action="inicio.php">

            <input type="text"
                   name="nombre"
                   placeholder="Buscar personaje..."
                   value= "<?php echo $nombreBusqueda ?>">

            <select name="estado">
                <option value="">Todos los estados</option>
                <?php foreach($estados as $estado){ ?>                
                    <option value="<?php  echo $estado; ?>"
                    <?php echo $estadoFiltro === $estado ? "selected" : "";?>
                    ><?php echo $estado; ?></option>
                <?php } ?>
            </select>

            <select name="especie">
                <option value="">Todas las especies</option>
                <?php foreach($especies as $especie){ ?>                
                    <option value="<?php  echo $especie; ?>"
                    <?php echo $especieFiltro === $especie ? "selected" : "";?>
                    ><?php echo $especie; ?></option>
                <?php } ?>
            </select>

            <select name="genero">
                <option value="">Todas los géneros</option>
                <?php foreach($generos as $genero) { ?>
                    <option value="<?php echo $genero; ?>"
                    <?php echo $generoFiltro === $genero ? "selected" : "";?>
                    ><?php echo $genero; ?></option>
                <?php } ?>
            </select>

            <button type="submit">Buscar</button>

            <a href="inicio.php" class="limpiar">
                Limpiar
            </a>

        </form>

        <!-- RESULTADOS -->

        <div class="encabezado-resultados">

            <h2>Personajes del multiverso</h2>
            <span>20 personajes encontrados</span>

        </div>

        <!-- CONTENEDOR DE PERSONAJES -->

        <div class="contenedor">

            <!-- INICIO DE LA TARJETA -->

            <?php 
            foreach ($personajes as $personaje) { ?>

            <article class="tarjeta">

                <img class="imagen-personaje"
                     src="<?php echo $personaje["image"]; ?>"
                     alt="<?php echo $personaje["name"]; ?>"">

                <div class="contenido">

                    <h2>"<?php echo $personaje["name"] ?>"</h2>
                    <div class="estado vivo">

                        <span class="indicador"></span>
                        Status: <?php echo $personaje["status"];?> 
                        - Species: <?php echo $personaje ["species"];?>
                    </div>

                    <div class="dato">
                        <span>Género</span>
                        <p><?php echo $personaje ["gender"]; ?></p>

                    </div>

                    <div class="dato">

                        <span>Origen</span>
                        <p><?php echo $personaje ["origin"]["name"]; ?></p>                        

                    </div>

                    <div class="dato">

                        <span>Última localización</span>
                        <p><?php echo $personaje ["location"]["name"]; ?></p>

                    </div>

                    <a href="detalle.php?id=<?php echo $personaje ["id"]; ?>" class="boton">
                        Ver personaje
                    </a>

                </div>

            </article>
            <?php } ?>

            <!-- FIN DE LA TARJETA -->

            <!-- Aquí se generarán las demás tarjetas -->

        </div>

        <!-- PAGINACIÓN -->

        <div class="paginacion">

            <a href="inicio.php?page=1">&laquo;</a>

            <a href="inicio.php?page=1" class="activa">1</a>

            <a href="inicio.php?page=2">2</a>

            <a href="inicio.php?page=3">3</a>

            <a href="inicio.php?page=4">4</a>

            <a href="inicio.php?page=2">&raquo;</a>

        </div>

    </main>

    <!-- PIE DE PÁGINA -->

    <footer>

        <p>
            Rick &amp; Morty Explorer |
            Aventuras interdimensionales
        </p>

    </footer>

</body>
</html>