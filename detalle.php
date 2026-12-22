detalle.php

<?php
require __DIR__ . "/api-cliente.php";

$id = $_GET["id"];

$personaje = apiGet("https://rickandmortyapi.com/api/character/" . $id);
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del personaje</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header class="cabecera">

        <a href="inicio.php" class="logo">
            Rick &amp; Morty Explorer
        </a>

        <nav>
            <a href="inicio.php">Inicio</a>
            <a href="inicio.php">Personajes</a>
        </nav>

    </header>

    <main class="pagina-detalle">

        <a href="inicio.php" class="volver">
            ← Volver a los personajes
        </a>

        <!-- INFORMACIÓN PRINCIPAL -->

        <section class="ficha-personaje">

            <img class="foto-detalle"
                 src="<?php echo $personaje ["image"]; ?>"
                 alt="<?php echo $personaje ["name"]; ?>">

            <div class="informacion-personaje">

                <span class="identificador">
                    PERSONAJE #<?php echo $personaje["id"]; ?>
                </span>

                <h1><?php echo $personaje["name"]; ?></h1>

                <div class="estado vivo">

                    <span class="indicador"></span>
                    <?php echo $personaje["status"];?> - <?php echo $personaje["species"];?>

                </div>

                <div class="caracteristicas">

                    <div class="caracteristica">
                        <span>Especie</span>
                        <strong><?php echo $personaje["species"]; ?></strong>
                    </div>

                    <div class="caracteristica">
                        <span>Género</span>
                        <strong><? php echo $personaje["gender"]; ?></strong>
                    </div>

                    <div class="caracteristica">
                        <span>Tipo</span>
                        <strong><?php echo $personaje["type"]; ?></strong>
                    </div>

                    <div class="caracteristica">
                        <span>Número de episodios</span>
                        <strong><?php echo count($personaje["episode"]); ?></strong>
                    </div>

                </div>

            </div>

        </section>

        <!-- ORIGEN Y LOCALIZACIÓN -->

        <section class="localizaciones">

            <article class="localizacion">

                <div class="icono">🌍</div>

                <span>PLANETA DE ORIGEN</span>

                <h2><?php echo $personaje["origin"]["name"]; ?></h2>

            </article>

            <article class="localizacion">

                <div class="icono">📍</div>

                <span>ÚLTIMA LOCALIZACIÓN</span>

                <h2><?php echo $personaje["location"]["name"]; ?></h2>

            </article>

        </section>

        <!-- EPISODIOS -->

        <section class="seccion-episodios">

            <h2>Episodios en los que aparece</h2>

            <div class="contenedor-episodios">
                <?php
                $episodios = $personaje["episode"];
                foreach($episodios as $episodio) {
                    $datosEpisodio = apiGet($episodio);
                    $nombreEpisodio = $datosEpisodio["name"];
                    $fechaEpisodio = $datosEpisodio["air_date"];
                    $numeroEpisodio = $datosEpisodio["episode"];
                ?>
                <article class="episodio">

                    <span><?php echo $numeroEpisodio; ?></span>

                    <h3><?php echo $nombreEpisodio; ?></h3>

                    <p><?php echo $fechaEpisodio; ?></p>

                </article>
                <?php } ?>

            </div>

        </section>

    </main>

    <footer>

        <p>
            Rick &amp; Morty Explorer |
            Aventuras interdimensionales
        </p>

    </footer>

</body>
</html>