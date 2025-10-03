<?php

$usuario = "admin2"; 

?>

<?php
$nota=10;
if ($nota>=10){
    echo "Sobresaliente";
}elseif($nota>=8){
    echo "Notable";
}elseif($nota>=6){
    echo "Bien";
}else{
    echo "Suspenso";
}



$dia="viernes";
switch($dia){
    case "viernes";
    $diadelasemana="Hoy es san viernes";
    default:
    $diadelasemana="No es viernes";


}

$frutas=["naranja", "pera", "sandia"];

foreach ($frutas as $fruta){
    echo $fruta;
}

foreach($oProducto as $p){
    echo $p;
}

?>
<?php
$oProducto=["nombre"=>"cuaderno", "precio"=>3.50,"url"=>"https://m.media-amazon.com/images/I/71bcaObUThL.jpg",  "stock"=>10, "descripcion"=>"El mejor cuaderno"];
$oProducto2=["nombre"=>"cuadern", "precio"=>3.50,"url"=>"https://m.media-amazon.com/images/I/71bcaObUThL.jpg",  "stock"=>10, "descripcion"=>"El mejor cuaderno"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $producto['nombre']; ?> - Detalles</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
</head>
<body>

    <div class="container my-5">
        <h1 class="mb-4">Detalle del Producto</h1>

        <div class="card" style="width: 18rem;">
            
            <img src="<?php echo $oProducto['url']; ?>" class="card-img-top" alt="<?php echo $oProducto['nombre']; ?>">
            
            <div class="card-body">
                
                <h5 class="card-title"><?php echo $oProducto['nombre']; ?></h5>
                <h6> class="card-title"><?php echo $oProducto['precio']; ?></h6>
                <p class="card-text"><?php echo $oProducto['descripcion']; ?></p>
                
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item">
                        <strong>Precio:</strong> <span class="text-success fw-bold"><?php echo $precio; ?></span>
                    </li>
                    <li class="list-group-item">
                        <strong>Stock:</strong> 
                        <?php 
                            if ($oProducto['stock'] > 0) {
                                echo '<span class="badge text-bg-success">' . $oProducto['stock'] . ' unidades</span>';
                            } else {
                                echo '<span class="badge text-bg-danger">Agotado</span>';
                            }
                        ?>
                    </li>
                </ul>

                <a href="#" class="btn btn-primary">Añadir al Carrito</a>
            </div>
        </div>
        </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous">
    </script>
    
</body>
</html>








<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página con Navbar y PHP</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid container"> 
            <a class="navbar-brand" href="#">Mi Sitio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Productos</a>
                    </li>
                    
                    <?php if ($usuario == "admin"): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="#">Panel de Admin</a>
                        </li>
                    <?php endif; ?>
                    
                </ul>
                
                <span class="navbar-text">
                    Bienvenido, **
                    <?php 
                        // Corregimos la sintaxis para mostrar el valor de la variable
                        echo ($usuario == "admin") ? "administrador" : "usuario";
                    ?>
                    **
                </span>

            </div>
        </div>
    </nav>
    <div class="container mt-4"> 
        <h1>¡Hola, Mundo con Bootstrap!</h1>
        <p>Esta es una plantilla base con el sistema de cuadrícula (grid) de Bootstrap listo para usar.</p>
        
        <button type="button" class="btn btn-primary">Botón Primario</button>
        
        <?php if ($usuario == "admin"): ?> 
            <p class="mt-3">Bienvenido, administrador</p>
        <?php else: ?>
            <p class="mt-3">Bienvenido, usuario</p>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous">
    </script>
    
</body>
</html>

