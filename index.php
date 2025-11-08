<?php
session_start();
$rol = $_SESSION['rol'] ?? 'usuario';
$usuario = $_SESSION['usuario'] ?? null;

include("conexion.php");


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['email'], $_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario'] = $usuario['email'];
            $_SESSION['rol'] = $usuario['rol'];
            header("Location: index.php");
            exit();
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }
} else {
    echo "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rivas Glam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700" />
    
</head>
<body>
    <header></header>

    <nav class="navbar navbar-expand-lg ">
        <div class="container-fluid align-items-center">
        <a class="navbar-brand order-1" href="#" onclick="mostrarSeccion('nosotras')">Rivas Glam</a>
        <img src="./img/logo.jpeg" alt="Logo" class="order-2 order-lg-3 navbar__logo">
            <button class="navbar-toggler order-3 order-lg-2 ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
         </button>
        <div class="collapse navbar-collapse order-4 order-lg-2 navbar__menu" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="logologin">
                 <a href="#" onclick="mostrarSeccion('login'); return false;">
                <img src="./img/logologin.png" alt="Login">
             </a>
        </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle nav-link--white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="mostrarSeccion('nosotras')">
                    NOSOTRAS
                </a>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#producciones">Producciones</a></li>
                <li><a class="dropdown-item" href="#historia">Nuestra historia</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="mostrarSeccion('servicios')" >
                        SERVICIOS
                    </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#color">Color</a></li>
                    <li><a class="dropdown-item" href="#tratamientos">Tratamientos</a></li>
                    <li><a class="dropdown-item" href="#uñas">uñas</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown ">
                <a class="nav-link dropdown-toggle nav-link--white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="mostrarSeccion('turnos')">
                TURNOS
                </a>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Terminos y condiciones</a></li>
                <li><a class="dropdown-item" href="#">Reservas</a></li>
                
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"  onclick="mostrarSeccion('contacto')">
                CONTACTO
                </a>
            </li>
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] !== 'usuario'): ?>
            <li class="nav-item dropdown">
                <a href="logout.php" class="nav-link dropdown-toggle nav-link--white" role="button" >CERRAR SESION</a>
            </li>
            <?php endif; ?>
            </ul>
        </div>
        </div>
    </nav>

    <main>
        <section class="nosotras" id="nosotras">
            
            <article class="novedades">
                <div id="carouselExample" class="carousel slide carouselNOV">
                    <div class="contenedor-logos">
                        <img src="./img/nosotras/logo campana.png" class="logo" alt="">
                        <div class="dropdown dropdown-modal">
                        <?php if ($rol === 'administrador'): ?>
                            <button class="btn-logo dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                <img src="./img/nosotras/logo edit.png" class="logo" alt="">
                            </button>
                         <?php endif; ?>
                            <div class="dropdown-menu" >
                                <ul class="nav nav-tabs custom-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Agregar</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Modificar</button>
                                    </li>
                                </ul>
                                
                                <div class="tab-content p-3" id="myTabContent">
                                    <!-- seccion agregar -->
                                    <div class="tab-pane fade show active p-3" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                                        <label for="tituloagrnovedad" class="label-modal">Titulo</label>
                                        <input type="text" class="form-control mb-2" placeholder="Título" id="tituloagrnovedad">
                                        <label for="descpagrnovedad" class="label-modal">Descripción</label>
                                        <textarea class="form-control" rows="3" placeholder="Descripción" id="descpagrnovedad"></textarea>
                                        <label for="tipo" class="form-label label-modal">Tipo:</label>
                                        <select id="tipo" class="form-select mb-2">
                                            <option value="promocion">Promoción</option>
                                            <option value="evento">Evento</option>
                                            <option value="novedad">Novedad</option>
                                        </select>
                                        <button class="btn btn-primary mt-2" id="btnGuardarNovedad" >Guardar Novedad</button>
                                    </div>
                                    <!-- seccion modificar -->
                                    <div class="tab-pane fade modificar-novedades" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                        <ul class="list-unstyled">
                                            <!-- ITEM 1 -->
                                            <li>
                                                <h2 class="d-flex justify-content-between align-items-center">
                                                    ¡ESTRENAMOS ZONA DE MANICURA!🌸
                                                    <span class="material-symbols-outlined" 
                                                        data-bs-toggle="collapse" 
                                                        data-bs-target="#collapseManicura" 
                                                        aria-expanded="false" 
                                                        aria-controls="collapseManicura"
                                                        style="cursor: pointer;">
                                                        arrow_forward_ios
                                                    </span>
                                                </h2>
                                                <div class="collapse mt-2" id="collapseManicura">
                                                    <form>
                                                        <input type="text" class="form-control" value="¡ESTRENAMOS ZONA DE MANICURA!🌸">
                                                        <label class="form-label">Descripción</label>
                                                        <textarea class="form-control" rows="3">En nuestra peluquería ahora no solo cuidamos tu cabello, ¡también mimamos tus uñas! Descubrí nuestro nuevo rincón de belleza donde podrás disfrutar de esmaltes vibrantes , diseños únicos y tratamientos para que tus manos luzcan suaves y perfectas .</textarea>
                                                        <button type="button" class="btn btn-primary mt-3" >Guardar cambios</button>
                                                    </form>
                                                </div>
                                            </li>
                                            <!-- ITEM 2 -->
                                            <li>
                                                <h2 class="d-flex justify-content-between align-items-center">
                                                    Un gesto, un descuento 💇‍♀️💅
                                                    <span class="material-symbols-outlined"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapsePromo"
                                                        aria-expanded="false"
                                                        aria-controls="collapsePromo"
                                                        style="cursor: pointer;">
                                                        arrow_forward_ios
                                                    </span>
                                                </h2>
                                                <div class="collapse mt-2" id="collapsePromo">
                                                    <div class="d-flex justify-content-end">
                                                    <span class="material-symbols-outlined" style="cursor:pointer;">delete</span>
                                                    </div>
                                                    <form>
                                                    <input type="text" class="form-control" value="Un gesto, un descuento 💇‍♀️💅">
                                                    <label for="selecttipo" class="m-2">tipo</label>
                                                    <select name="selecttipo" id="">
                                                        <option value="promocion">Promoción</option>
                                                        <option value="evento">Evento</option>
                                                        <option value="novedad">Novedad</option>
                                                    </select><br>
                                                    <label class="form-label mt-2">Descripción</label>
                                                    <textarea class="form-control" rows="3">Compartí este reel en tus historias, etiquetanos… y listo! 🔥 Tenés un 10% OFF en todos los servicios del salón y manicura 💖</textarea>
                                                    <button type="button" class="btn btn-primary mt-3">Guardar cambios</button>
                                                    </form>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        </div>
                        <div class="carousel-item">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </article>
            <article>
                <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-9 mb-3">
                    <div id="carouselExampleIndicators" class="carousel slide">
                        <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="./img/nosotras/salon por dentro.jpeg" class="d-block w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="./img/nosotras/salon por fuera.jpeg" class="d-block w-100">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    </div>

                    <div class="col-11 col-lg-3 horario">
                        <h3>HORARIO</h3>
                        <h4>horario --------------</h4>
                        <p><strong>PELUQUERIA</strong></p>
                        <p>Martes a sábados: 10:00 a 20:00hs</p>

                        <p><strong>MANICURIA</strong></p>
                        <ul class="list-unstyled">
                            <li><p>Sábados: 10:00 a 20:00hs</p></li>
                            <li><p>Martes: 15:30 a 20:00hs</p></li>
                            <li><p>Miércoles: 14:00 a 20:00hs</p></li>
                            <li><p>Jueves: 16:30 a 20:00hs</p></li>
                            <li><p>Viernes: 14:00 a 20:00hs</p></li>
                        </ul>
                        <h4>Días no laborables ---</h4>
                        <p>Lunes: día no laboral</p>
                    </div>
                </div>
                </div>
            </article>
            <article class="Producciones" id="producciones">
                <div class="container d-none d-md-block">
                    <h2 class="text-center mb-4">PRODUCCIONES</h2>

                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            
                            <div class="row g-2 mb-3">
                                <div class="col-md-8">
                                    <img src="./img/nosotras/Producciones/Grupo 1/Pelo ondulado rojo cereza.jpg" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;" alt="1">
                                </div>
                                <div class="col-md-4 d-flex flex-column justify-content-between">
                                    <img src="./img/nosotras/Producciones/Grupo 1/Peinado ondas de novia rubias.jpg" class="img-fluid mb-2 rounded" alt="2">
                                    <img src="./img/nosotras/Producciones/Grupo 1/Mezclando pintura.png" class="img-fluid rounded" alt="3">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            
                            <div class="row g-2 mb-3">
                                <div class="col-md-8">
                                    <img src="./img/nosotras/Producciones/Grupo 2/Rubio barbie.jpg" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;" alt="4">
                                </div>
                                <div class="col-md-4 d-flex flex-column justify-content-between order-md-1">
                                    <img src="./img/nosotras/Producciones/Grupo 2/manos.png" class="img-fluid mb-2 rounded" alt="5">
                                    <img src="./img/nosotras/Producciones/Grupo 2/marron corto liso estilo mafalda.png" class="img-fluid rounded" alt="6">
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="row">
                        <div class="col-md-6">
    
                            <div class="row g-2 mb-3">
                                <div class="col-md-8 order-md-2">
                                    <img src="./img/nosotras/Producciones/Grupo 3/marron chocolate.png" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;" alt="7">
                                </div>
                                <div class="col-md-4 d-flex flex-column justify-content-between">
                                    <img src="./img/nosotras/Producciones/Grupo 3/pintura.png" class="img-fluid mb-2 rounded" alt="8">
                                    <img src="./img/nosotras/Producciones/Grupo 3/Pelo corto ondas.jpg" class="img-fluid rounded" alt="9">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            
                            <div class="row g-2">
                                <div class="col-md-8 order-md-2">
                                    <img src="./img/nosotras/Producciones/grupo 4/Rojo intenso.png" class="img-fluid w-100 h-100 rounded" style="object-fit: cover;" alt="10">
                                </div>
                                <div class="col-md-4 d-flex flex-column justify-content-between order-md-1">
                                    <img src="./img/nosotras/Producciones/grupo 4/Rulos duros.png" class="img-fluid mb-2 rounded" alt="11">
                                    <img src="./img/nosotras/Producciones/grupo 4/Secando pelo y estilizandolo.png" class="img-fluid rounded" alt="12">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="produccionesCarousel" class="carousel slide d-block d-md-none carousel-producciones" data-bs-ride="carousel">
                    <h2 class="text-center mb-4">PRODUCCIONES</h2>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="row g-2">
                                <div class="col-6">
                                    <img src="./img/nosotras/Producciones/Grupo 1/Pelo ondulado rojo cereza.jpg" class="img-fluid rounded h-100 w-100" style="object-fit: cover;" alt="1">
                                </div>
                                <div class="col-6 d-flex flex-column gap-2">
                                    <img src="./img/nosotras/Producciones/Grupo 1/Peinado ondas de novia rubias.jpg" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="2">
                                    <img src="./img/nosotras/Producciones/Grupo 1/Mezclando pintura.png" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="3">
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="row g-2">
                                <div class="col-6">
                                    <img src="./img/nosotras/Producciones/Grupo 2/Rubio barbie.jpg" class="img-fluid rounded h-100 w-100" style="object-fit: cover;" alt="1">
                                </div>
                                <div class="col-6 d-flex flex-column gap-2">
                                    <img src="./img/nosotras/Producciones/Grupo 2/manos.png" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="2">
                                    <img src="./img/nosotras/Producciones/Grupo 2/marron corto liso estilo mafalda.png" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="3">
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="row g-2">
                                <div class="col-6">
                                    <img src="./img/nosotras/Producciones/Grupo 3/marron chocolate.png" class="img-fluid rounded h-100 w-100 " style="object-fit: cover;" alt="1">
                                </div>
                                <div class="col-6 d-flex flex-column gap-2">
                                    <img src="./img/nosotras/Producciones/Grupo 3/pintura.png" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="2">
                                    <img src="./img/nosotras/Producciones/Grupo 3/Pelo corto ondas.jpg" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="3">
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="row g-2">
                                <div class="col-6">
                                    <img src="./img/nosotras/Producciones/Grupo 4/Rojo intenso.png" class="img-fluid rounded h-100 w-100" style="object-fit: cover;" alt="1">
                                </div>
                                <div class="col-6 d-flex flex-column gap-2">
                                    <img src="./img/nosotras/Producciones/Grupo 4/Rulos duros.png" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="2">
                                    <img src="./img/nosotras/Producciones/Grupo 4/Secando pelo y estilizandolo.png" class="img-fluid rounded flex-fill" style="object-fit: cover;" alt="3">
                                </div>
                            </div>
                        </div>

                </div>

                
                <button class="carousel-control-prev" type="button" data-bs-target="#produccionesCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#produccionesCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
                </div>
            </article>
            <article class="Nuestra-historia" id="historia">
                <h2>Nuetra historia</h2>
                <div class="Historia">
                    <div>
                        <p>Mi historia con la peluquería empezó en el colegio, cortándole el pelo a mis amigas sin saber mucho. Mi mamá también era peluquera. Lo llevo en la sangre. Y aunque al principio pensé que de esto no se podía vivir, un día me di cuenta: sí se puede. Y se vive bien, con amor, con entrega.</p>
                        <p>Durante años trabajé entre mi casa y distintas peluquerías. Siempre con una idea fija:tener mi propio local. Cada vez que pagaba el alquiler de mi departamento, le decía a los dueños:</p>
                        <p>´Avísenme cuando se les desocupe algún local, que me quiero poner una peluquría´. Esto no estaba funcionando cómo un local, acá vivía un señor que hacía trabajos de tapicería.</p>
                        <p>Y un día, pasó. Me avisaron. Vengo a verlo, me gusta el local y ese mismo día lo señé con lo que tenía. Literalmente: revolví bolsillos, cajones, todo... No quería perder la oportunidad.</p>
                        <p>Tenía menos de un mes para abrir. Me entregaron la llave el 1º de noviembre, y yo quería abrir el 11/11. Me gustaba esa fecha. En diez días hicimos de todo: pintamos, tiramos paredes, limpiamos, armamos todo desde cero. Mi familia, especialmente mi mamá, me ayudó muchísimo.</p>
                        <p>Desde el primer momento quise que fuera un espacio cálido y cómodo. Nada de luces frías ni ambiente tenso. Quería que mis clientas se sintieran como en casa. Y lo logré. Hoy, la pelu no solo es linda: tiene alma. Hay risas, buena onda, y mucha pasión.Hoy, cuando entro a mi local, todavía me emociono. Porque fue rápido, intenso, difícil... pero mío.Y no lo cambio por nada.</p>
                        
                    </div>
                    <img src="./img/nosotras/nuestrahistoriaimg.jpeg" alt="12">
                </div>
            
            </article>
        </section>  

    <section id="login" class="login" style="display:none;">
        <div class="d-flex flex-column align-items-center">
            <article class="formulario1">
                <ul class="nav nav-tabs navcusmon" role="tablist">
                    <li class="nav-item ms-4">
                        <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#LoginAdmin" type="button" role="tab">Administrador</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"  data-bs-toggle="tab" data-bs-target="#LoginEmp" type="button" role="tab">Empleado</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="LoginAdmin" role="tabpanel">
                        <div class="container py-5">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-md-3 text-center">
                                    <img src="./img/icon login AD.png" alt="" class="login-icon">
                                </div>
                                <form action="login.php" method="POST" class="m-4 login-custom col-md-7" autocomplete="off">
                                    <input type="email" name="email" required placeholder="mail..." class="form-control custom-input">
                                    <input type="password" name="password" required placeholder="Password..." class="form-control mt-3 custom-input">  
                                    <input type="submit" value="enviar" class="sumit-custom">
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade show" id="LoginEmp" role="tabpanel">
                        <div class="container py-5">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-md-3 text-center">
                                    <img src="./img/icon login EM.png" alt="" class="login-icon">
                                </div>
                                <form action="login.php" method="POST" class="m-4 login-custom col-md-7" autocomplete="off">
                                    <input type="email" name="email" required placeholder="mail..." class="form-control custom-input">
                                    <input type="password" name="password" required placeholder="Password..." class="form-control mt-3 custom-input">  
                                    <input type="submit" value="enviar" class="sumit-custom">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
        

        <section class="servicios" id="servicios">
            <h2 id="color">Color</h2>
            <div class="servicio" id="contenedor-productos">
            </div> 
            <h2 id="tratamientos" >Tratamientos</h2>
            <div class="servicio" id="contenedor-tratamientos">
            </div>
            <h2 id="uñas">Uñas</h2>
            <h3>Consultas adicionales en el salon</h3>
            <div class="servicio" id="contenedor-uñas">
            </div>
        </section>
        <section class="turnos" id="turnos">
            <div class="NuestrosTurnos text-center">
                <h2 style="font-family: 'Times New Roman', Times, serif; margin-left: 2rem;"><i>Nuestros Turnos</i></h2>
                <h3>Turnos disponibles</h3>
                <h3 class="NoDisp">Turnos no disponibles</h3>
            </div>

            <div class="container-fluid mt-4">
                <div class="row">
                    <div class="col-md-1 order-md-2">
                
                    <article>
                        <div class="editar_turnos">
                            <h2>EDITAR TURNOS</h2>
                            <div class="icon_editturnos p-3">
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined" style="background-color: rgba(235, 222, 210, 1);"  type="button" data-bs-toggle="modal" data-bs-target="#exampleModaldelete">delete</span>
                                    <p>Cancelar</p>
                                    <div class="modal fade" id="exampleModaldelete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">cancelar turno</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h3>MARTES</h3>
                                                    <ul>
                                                        <li>
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            10:00- Benjamin Yarussi
                                                        </li>
                                                        <li>
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            19:00- Benjamin Yarussi
                                                        </li>
                                                    </ul>
                                                    <h3>MIERCOLES</h3>
                                                    <ul>
                                                        <li>
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            10:00- Benjamin Yarussi
                                                        </li>
                                                        <li>
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            19:00- Benjamin Yarussi
                                                        </li>
                                                    </ul>
                                                    
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#exampleModal">Guardar cambios</button>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="modal fade confirm-modal" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title fs-5" id="exampleModalLabel">Confirmar accion</h2>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>¿Seguro que quieres eliminar este turno?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">canselar</button>
                                                <button type="button" class="btn btn-danger">Eliminar</button>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined" type="button" data-bs-toggle="modal" data-bs-target="#Modalreagendar">autorenew</span>
                                    <p>Reagendar</p>
                                    <div class="modal fade" id="Modalreagendar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">reagendar turno</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h3>MARTES</h3>
                                                    <ul>
                                                        <li>
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            10:00- Benjamin Yarussi
                                                        </li>
                                                        <li class="selecturnos2">
                                                            <span class="material-symbols-outlined">check_box</span>
                                                            19:00- Benjamin Yarussi
                                                        </li>
                                                    </ul>
                                                    <h3>MIERCOLES</h3>
                                                    <ul>
                                                        <li>
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            10:00- Benjamin Yarussi
                                                        </li>
                                                        <li >
                                                            <span class="material-symbols-outlined">check_box_outline_blank</span>
                                                            19:00- Benjamin Yarussi
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">canselar</button>
                                                    <button type="button" class="btn btn-secondary" type="button" data-bs-toggle="modal" data-bs-target="#Modalreagendar2">Reagendar</button>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="modal fade" id="Modalreagendar2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">reagendar turno</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h3>Selecciona el nuevo horario para el turno de:</h3>
                                                    <h3><i>Benjamín Yarussi (actual: martes 10:00)</i></h3>
                                                    <div class="selectgesturnos">
                                                        <div>
                                                            <h4>Dia:</h4>
                                                            <select id="dia">
                                                                <option value="">Martes</option>
                                                                <option value="">Miercoles</option>
                                                                <option value="">Jueves</option>
                                                                <option value="">Viernes</option>
                                                                <option value="">Sabado</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <h4>Horario</h4>
                                                            <select id="horario">
                                                                <option value="">10:00</option>
                                                                <option value="">13:00</option>
                                                                <option value="">14:30</option>
                                                                <option value="">16:00</option>
                                                                <option value="">17:30</option>
                                                                <option value="">19:00</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary">Guardar cambios</button>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined" style="background-color: rgba(190, 180, 170, 1);" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalagendar">add</span>
                                    <p>Agendar</p>
                                    <div class="modal fade" id="exampleModalagendar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">Agendar</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form>
                                                        <div class="mb-3">
                                                            <label for="exampleInputName1" class="labelcool">Nombre:</label>
                                                            <input class="form-control labelcool" id="exampleInputName1" type="text">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleInputapelldio1" class="labelcool">Apellido:</label>
                                                            <input type="text" class="form-control" id="exampleInputapelldio1" >
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleInputtel1" class="labelcool">Telefono:</label>
                                                            <input type="tel" class="form-control" id="exampleInputtel1" >
                                                        </div>
                                                        <div class="d-flex justify-content-around">
                                                            <div class="mb-3">
                                                                <label for="exampleInputdate1" class="labelcool">Dia:</label>
                                                                <input type="date" class="form-control" id="exampleInputdate1">
                                                            </div>
                                                            <div>
                                                                <label for="exampleInputtime1" class="labelcool">Hora:</label>
                                                                <input type="time" class="form-control" id="exampleInputtime1">
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">agendar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined" style="background-color: rgba(235, 222, 210, 1);" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalvisualizar">search</span>
                                    <p style="margin: 0px;">visualizar</p>
                                    <p>turnos</p>
                                    <div class="modal fade" id="exampleModalvisualizar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">visualizar</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h3>MARTES</h3>
                                                    <ul>
                                                        <li>
                                                            10:00- Benjamin Yarussi
                                                        </li>
                                                        <li>
                                                            19:00- Benjamin Yarussi
                                                        </li>
                                                    </ul>
                                                    <h3>MIERCOLES</h3>
                                                    <ul>
                                                        <li>
                                                            10:00- Benjamin Yarussi
                                                        </li>
                                                        <li>
                                                            19:00- Benjamin Yarussi
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    <?php if ($rol !== 'usuario'): ?>
                        <div class="editar_turnos">
                            <h2>GESTIONAR HORARIOS</h2>
                            <div class="icon_editturnos p-3">
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined" style="background-color: rgba(190, 180, 170, 1);" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalcrear">add</span>
                                    <p>crear</p>
                                     <div class="modal fade" id="exampleModalcrear" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">Crear horario</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                   <div class="dia-bloque mb-3">
                                                    <div class="d-flex align-items-center">
                                                        <h3 class="m-0">Martes</h3>
                                                        <label  for="toggle-martes" class="boton-desplegar">+</label>
                                                        

                                                    </div>

                                                   </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes1" value="10:00">
                                                        <label class="form-check-label" for="martes1">10:00</label>

                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes2" value="11:30">
                                                        <label class="form-check-label" for="martes2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes3" value="13:00">
                                                        <label class="form-check-label" for="martes3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes4" value="14:30">
                                                        <label class="form-check-label" for="martes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes5" value="16:00">
                                                        <label class="form-check-label" for="martes5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes6" value="17:30">
                                                        <label class="form-check-label" for="martes6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes7" value="19:00">
                                                        <label class="form-check-label" for="martes7">19:00</label>
                                                    </div>
                                                    <input type="checkbox" id="toggle-martes" class="toggle-form">
                                                    <div class="formulario-insertar">
                                                        <p class="mb-1 fw-semibold">Agregar nuevo horario:</p>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="time" class="form-control form-control-sm" style="max-width: 150px;">
                                                            <button type="button" class="btn btn-danger btn-sm">Insertar</button>
                                                            <button type="button" class="btn btn-secondary btn-sm">Cancelar</button>

                                                        </div>
                                                    </div>
                                                    <div class="dia-bloque mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <h3 class="m-0">Miercoles</h3>
                                                            <label  for="toggle-miercoles" class="boton-desplegar">+</label>
                                                            

                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles1" value="10:00">
                                                        <label class="form-check-label" for="miercoles1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles2" value="11:30">
                                                        <label class="form-check-label" for="miercoles2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoless3" value="13:00">
                                                        <label class="form-check-label" for="miercoles3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles4" value="14:30">
                                                        <label class="form-check-label" for="miercoles4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles5" value="16:00">
                                                        <label class="form-check-label" for="miercoles5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoless6" value="17:30">
                                                        <label class="form-check-label" for="miercoles6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes7" value="19:00">
                                                        <label class="form-check-label" for="miercoles7">19:00</label>
                                                    </div>
                                                    <input type="checkbox" id="toggle-miercoles" class="toggle-form">
                                                    <div class="formulario-insertar">
                                                        <p class="mb-1 fw-semibold">Agregar nuevo horario:</p>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="time" class="form-control form-control-sm" style="max-width: 150px;">
                                                            <button type="button" class="btn btn-danger btn-sm">Insertar</button>
                                                            <button type="button" class="btn btn-secondary btn-sm">Cancelar</button>

                                                        </div>
                                                    </div>
                                                    <div class="dia-bloque mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <h3 class="m-0">jueves</h3>
                                                            <label  for="toggle-jueves" class="boton-desplegar">+</label>
                                                        </div>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves1" value="10:00">
                                                        <label class="form-check-label" for="Jueves1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves2" value="11:30">
                                                        <label class="form-check-label" for="Jueves2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves3" value="13:00">
                                                        <label class="form-check-label" for="Jueves3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes4" value="14:30">
                                                        <label class="form-check-label" for="martes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves5" value="16:00">
                                                        <label class="form-check-label" for="Jueves5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves6" value="17:30">
                                                        <label class="form-check-label" for="Jueves6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves7" value="19:00">
                                                        <label class="form-check-label" for="Jueves7">19:00</label>
                                                    </div>
                                                    <input type="checkbox" id="toggle-jueves" class="toggle-form">
                                                    <div class="formulario-insertar">
                                                        <p class="mb-1 fw-semibold">Agregar nuevo horario:</p>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="time" class="form-control form-control-sm" style="max-width: 150px;">
                                                            <button type="button" class="btn btn-danger btn-sm">Insertar</button>
                                                            <button type="button" class="btn btn-secondary btn-sm">Cancelar</button>

                                                        </div>
                                                    </div>
                                                    <div class="dia-bloque mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <h3 class="m-0">viernes</h3>
                                                            <label  for="toggle-viernes" class="boton-desplegar">+</label>
                                                        </div>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes1" value="10:00">
                                                        <label class="form-check-label" for="viernes1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes2" value="11:30">
                                                        <label class="form-check-label" for="viernes2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes3" value="13:00">
                                                        <label class="form-check-label" for="viernes3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes4" value="14:30">
                                                        <label class="form-check-label" for="viernes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes5" value="16:00">
                                                        <label class="form-check-label" for="viernes5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes6" value="17:30">
                                                        <label class="form-check-label" for="viernes6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes7" value="19:00">
                                                        <label class="form-check-label" for="viernes7">19:00</label>
                                                    </div>
                                                    <input type="checkbox" id="toggle-viernes" class="toggle-form">
                                                    <div class="formulario-insertar">
                                                        <p class="mb-1 fw-semibold">Agregar nuevo horario:</p>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="time" class="form-control form-control-sm" style="max-width: 150px;">
                                                            <button type="button" class="btn btn-danger btn-sm">Insertar</button>
                                                            <button type="button" class="btn btn-secondary btn-sm">Cancelar</button>

                                                        </div>
                                                    </div>
                                                    <div class="dia-bloque mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <h3 class="m-0">Sabado</h3>
                                                            <label  for="toggle-sabado" class="boton-desplegar">+</label>
                                                            

                                                        </div>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado1" value="10:00">
                                                        <label class="form-check-label" for="Sabado1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado2" value="11:30">
                                                        <label class="form-check-label" for="Sabado2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado3" value="13:00">
                                                        <label class="form-check-label" for="Sabado3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado4" value="14:30">
                                                        <label class="form-check-label" for="Sabado4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado5" value="16:00">
                                                        <label class="form-check-label" for="Sabado5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado6" value="17:30">
                                                        <label class="form-check-label" for="Sabado6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado7" value="19:00">
                                                        <label class="form-check-label" for="Sabado7">19:00</label>
                                                    </div>
                                                     <input type="checkbox" id="toggle-sabado" class="toggle-form">
                                                    <div class="formulario-insertar">
                                                        <p class="mb-1 fw-semibold">Agregar nuevo horario:</p>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="time" class="form-control form-control-sm" style="max-width: 150px;">
                                                            <button type="button" class="btn btn-danger btn-sm">Insertar</button>
                                                            <button type="button" class="btn btn-secondary btn-sm">Cancelar</button>

                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="button" class="btn btn-danger">Guardar cambios</button>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined"  style="background-color: rgba(146, 123, 103, 1);" type="button" data-bs-toggle="modal" data-bs-target="#exampleModaledit">edit</span>
                                    <p>editar</p>
                                    <div class="modal fade" id="exampleModaledit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">Editar horario</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h3>Martes</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes1" value="10:00">
                                                        <label class="form-check-label" for="martes1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes2" value="11:30">
                                                        <label class="form-check-label" for="martes2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes3" value="13:00">
                                                        <label class="form-check-label" for="martes3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes4" value="14:30">
                                                        <label class="form-check-label" for="martes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes5" value="16:00">
                                                        <label class="form-check-label" for="martes5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes6" value="17:30">
                                                        <label class="form-check-label" for="martes6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes7" value="19:00">
                                                        <label class="form-check-label" for="martes7">19:00</label>
                                                    </div>
                                                     <h3>Miercoles</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles1" value="10:00">
                                                        <label class="form-check-label" for="miercoles1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles2" value="11:30">
                                                        <label class="form-check-label" for="miercoles2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoless3" value="13:00">
                                                        <label class="form-check-label" for="miercoles3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles4" value="14:30">
                                                        <label class="form-check-label" for="miercoles4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles5" value="16:00">
                                                        <label class="form-check-label" for="miercoles5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoless6" value="17:30">
                                                        <label class="form-check-label" for="miercoles6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes7" value="19:00">
                                                        <label class="form-check-label" for="miercoles7">19:00</label>
                                                    </div>
                                                     <h3>Jueves</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves1" value="10:00">
                                                        <label class="form-check-label" for="Jueves1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves2" value="11:30">
                                                        <label class="form-check-label" for="Jueves2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves3" value="13:00">
                                                        <label class="form-check-label" for="Jueves3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves4" value="14:30">
                                                        <label class="form-check-label" for="martes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves5" value="16:00">
                                                        <label class="form-check-label" for="Jueves5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves6" value="17:30">
                                                        <label class="form-check-label" for="Jueves6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves7" value="19:00">
                                                        <label class="form-check-label" for="Jueves7">19:00</label>
                                                    </div>
                                                     <h3>Viernes</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes1" value="10:00">
                                                        <label class="form-check-label" for="viernes1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes2" value="11:30">
                                                        <label class="form-check-label" for="viernes2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes3" value="13:00">
                                                        <label class="form-check-label" for="viernes3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes4" value="14:30">
                                                        <label class="form-check-label" for="viernes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes5" value="16:00">
                                                        <label class="form-check-label" for="viernes5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes6" value="17:30">
                                                        <label class="form-check-label" for="viernes6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes7" value="19:00">
                                                        <label class="form-check-label" for="viernes7">19:00</label>
                                                    </div>
                                                     <h3>Sabado</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado1" value="10:00">
                                                        <label class="form-check-label" for="Sabado1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado2" value="11:30">
                                                        <label class="form-check-label" for="Sabado2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado3" value="13:00">
                                                        <label class="form-check-label" for="Sabado3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado4" value="14:30">
                                                        <label class="form-check-label" for="Sabado4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado5" value="16:00">
                                                        <label class="form-check-label" for="Sabado5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado6" value="17:30">
                                                        <label class="form-check-label" for="Sabado6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado7" value="19:00">
                                                        <label class="form-check-label" for="Sabado7">19:00</label>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="button" class="btn btn-danger" data-bs-target= "#modaleditar2" data-bs-toggle="modal"data-bs-dismiss="modal">  Editar </button>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="modal fade" id="modaleditar2" tabindex="-1">
                                 <div class="modal-dialog">
                                    <div class="modal-content">
                                     <div class="modal-header">
                                         <h5 class="modal-title">Editar horario</h5>
                                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                     </div>
                                     <div class="modal-body">
                                            <div class="d-flex justify-content-around">
                                                    <div class="mb-3">
                                                        <label for="exampleInputtime1" class="labelcool">Horario actual</label>
                                                        <input type="time" class="form-control" id="exampleInputtime1">
                                                    </div>
                                                    <div>
                                                        <label for="exampleInputtime1" class="labelcool">Nuevo horario</label>
                                                        <input type="time" class="form-control" id="exampleInputtime1">
                                                    </div>
                                                    
                                            
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                 <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                                       
                                            </div>
                                       </div>
                                   </div>
                                </div>
                                    
    
                                <div class="editar_turnos-div">
                                    <span class="material-symbols-outlined" style="background-color: rgba(235, 222, 210, 1);" type="button" data-bs-toggle="modal" data-bs-target="#exampleModaleliminar">delete</span>
                                    <p>eliminar</p>
                                    <div class="modal fade" id="exampleModaleliminar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p class="modal-title fs-5" id="exampleModalLabel">Eliminar horario</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h3>Martes</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes1" value="10:00">
                                                        <label class="form-check-label" for="martes1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes2" value="11:30">
                                                        <label class="form-check-label" for="martes2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes3" value="13:00">
                                                        <label class="form-check-label" for="martes3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes4" value="14:30">
                                                        <label class="form-check-label" for="martes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes5" value="16:00">
                                                        <label class="form-check-label" for="martes5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes6" value="17:30">
                                                        <label class="form-check-label" for="martes6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes7" value="19:00">
                                                        <label class="form-check-label" for="martes7">19:00</label>
                                                    </div>
                                                     <h3>Miercoles</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles1" value="10:00">
                                                        <label class="form-check-label" for="miercoles1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles2" value="11:30">
                                                        <label class="form-check-label" for="miercoles2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoless3" value="13:00">
                                                        <label class="form-check-label" for="miercoles3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles4" value="14:30">
                                                        <label class="form-check-label" for="miercoles4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoles5" value="16:00">
                                                        <label class="form-check-label" for="miercoles5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="miercoless6" value="17:30">
                                                        <label class="form-check-label" for="miercoles6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes7" value="19:00">
                                                        <label class="form-check-label" for="miercoles7">19:00</label>
                                                    </div>
                                                     <h3>Jueves</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves1" value="10:00">
                                                        <label class="form-check-label" for="Jueves1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves2" value="11:30">
                                                        <label class="form-check-label" for="Jueves2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves3" value="13:00">
                                                        <label class="form-check-label" for="Jueves3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="martes4" value="14:30">
                                                        <label class="form-check-label" for="martes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves5" value="16:00">
                                                        <label class="form-check-label" for="Jueves5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves6" value="17:30">
                                                        <label class="form-check-label" for="Jueves6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Jueves7" value="19:00">
                                                        <label class="form-check-label" for="Jueves7">19:00</label>
                                                    </div>
                                                     <h3>Viernes</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes1" value="10:00">
                                                        <label class="form-check-label" for="viernes1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes2" value="11:30">
                                                        <label class="form-check-label" for="viernes2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes3" value="13:00">
                                                        <label class="form-check-label" for="viernes3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes4" value="14:30">
                                                        <label class="form-check-label" for="viernes4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes5" value="16:00">
                                                        <label class="form-check-label" for="viernes5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes6" value="17:30">
                                                        <label class="form-check-label" for="viernes6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="viernes7" value="19:00">
                                                        <label class="form-check-label" for="viernes7">19:00</label>
                                                    </div>
                                                     <h3>Sabado</h3>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado1" value="10:00">
                                                        <label class="form-check-label" for="Sabado1">10:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado2" value="11:30">
                                                        <label class="form-check-label" for="Sabado2">11:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado3" value="13:00">
                                                        <label class="form-check-label" for="Sabado3">13:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado4" value="14:30">
                                                        <label class="form-check-label" for="Sabado4">14:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado5" value="16:00">
                                                        <label class="form-check-label" for="Sabado5">16:00</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado6" value="17:30">
                                                        <label class="form-check-label" for="Sabado6">17:30</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check" type="checkbox" id="Sabado7" value="19:00">
                                                        <label class="form-check-label" for="Sabado7">19:00</label>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="button" class="btn btn-danger" data-bs-target= "#modalConfirmacion" data-bs-toggle="modal"data-bs-dismiss="modal">  Eliminar </button>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="modalConfirmacion" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                             <div class="modal-header">
                                              <h5 class="modal-title">Confirmar acción</h5>
                                             <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                           </div>
                                           <div class="modal-body">
                                             <p>¿Seguro que querés eliminar este horario?</p>
                                             <p>Martes - 10:00</p>
                                          </div>
                                          <div class="modal-footer">
                                           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                           <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Eliminar</button>
                                     </div>
    


                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </article>
                    <?php endif; ?>
                </div>
                <!-- Columna izquierda: tarjetas -->
                 
               <div class="modal fade" id="exampleModalHora1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-horizontal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <p class="modal-title fs-5" id="exampleModalLabel">Formulario</p>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                         <div class="modal-body">
                            <section class="d-flex justify-content-center">
                                 <form id="form" class="recuadro">
                                    <input type="hidden" name="turno" id="turno">
                                    <input type="hidden" name="dia" id="dia">
                                    <div class="mb-3">
                                        <label class="form-label fst-italic">Turno seleccionado:</label>
                                        <p id="turnoSeleccionado" class="fw-bold text-dark"></p>
                                    </div>
                                    <label for="nomAp" class="form-label fst-italic">Nombre completo</label>
                                                <div class="input-group">
                                                <span class="input-group-text">Nombre y Apellido</span>
                                                <input type="text" name="nombre" aria-label="Nombre" class="form-control" required>
                                                <input type="text" name="apellido" aria-label="Apellido" class="form-control" required>
                                            </div>
                                            <div class="mb-3 field">
                                                <label for="telefono" class="form-label fst-italic">Teléfono de contacto</label>
                                                <input type="number" name="telefono" class="form-control" id="tel" placeholder="Ingrese telefono de contacto..." required>
                                            </div>
                                                <label for="selectformlogin">Tipo de servicio</label>
                                                    <select name="tipo_servicio" class="btn btn-secondary" id="selectformlogin">
                                                    <option value="Color">Color</option>
                                                    <option value="Tratamientos">Tratamientos</option>
                                                    <option value="Uñas">Uñas</option>
                                             </select>
                                                <div class="Obs">
                                                    <label for="observaciones" class="form-label fst-italic">Observaciones o preferencias especiales</label>
                                              </div>
                                        <div class="textarea-container field">
                                            <textarea name="observaciones" id="observaciones" maxlength="100" oninput="updateCount()"></textarea>
                                         <div class="char-count" id="charCount">0/100</div>
                                     </div>

                                     <div class="SendE">
                                         <input type="submit" id="button" value="Enviar" class="btn btn-light border border-black">
                                </div>
                               </form>
                     </section>
                </div>
         </div>
       </div>
    </div>
                <div class="col-md-9 order-md-1 ">
                    <div class="tarjetas">
                        <div class="card" data-dia="Martes">
                    <h2 class="dia">Martes</h2>
                    <div class="horarios">
                         <span class="hora NoDisp">10:00</span>
                         <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">11:30</span>
                         <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">13:00</span>
                         <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">14:30</span>
                         <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">16:00</span>
                         <span class="hora NoDisp">17:30</span>
                         <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">19:00</span>
                    </div>
               </div>
<div class="card" data-dia="Miercoles">
  <h2 class="dia">Miercoles</h2>
  <div class="horarios">
    <span class="hora NoDisp">10:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">11:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">13:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">14:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">16:00</span>
    <span class="hora NoDisp">17:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">19:00</span>
  </div>
</div>
<div class="modal fade" id="exampleModalHora1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-horizontal">
    <div class="modal-content">
      <div class="modal-header">
        <p class="modal-title fs-5" id="exampleModalLabel">Formulario</p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <section class="d-flex justify-content-center">
          <form id="form" class="recuadro">
            <input type="hidden" name="turno" id="turno">
            <input type="hidden" name="dia" id="dia">

            <div class="mb-3">
              <label class="form-label fst-italic">Turno seleccionado:</label>
              <p id="turnoSeleccionado" class="fw-bold text-dark"></p>
            </div>

            <label for="nomAp" class="form-label fst-italic">Nombre completo</label>
            <div class="input-group">
              <span class="input-group-text">Nombre y Apellido</span>
              <input type="text" name="nombre" aria-label="Nombre" class="form-control" required>
              <input type="text" name="apellido" aria-label="Apellido" class="form-control" required>
            </div>

            <div class="mb-3 field">
              <label for="telefono" class="form-label fst-italic">Teléfono de contacto</label>
              <input type="number" name="telefono" class="form-control" id="tel" placeholder="Ingrese telefono de contacto..." required>
            </div>

            <label for="selectformlogin">Tipo de servicio</label>
            <select name="tipo_servicio" class="btn btn-secondary" id="selectformlogin">
              <option value="Color">Color</option>
              <option value="Tratamientos">Tratamientos</option>
              <option value="Uñas">Uñas</option>
            </select>

            <div class="Obs">
              <label for="observaciones" class="form-label fst-italic">Observaciones o preferencias especiales</label>
            </div>
            <div class="textarea-container field">
              <textarea name="observaciones" id="observaciones" maxlength="100" oninput="updateCount()"></textarea>
              <div class="char-count" id="charCount">0/100</div>
            </div>

            <div class="SendE">
              <input type="submit" id="button" value="Enviar" class="btn btn-light border border-black">
            </div>

            <script>
              function updateCount() {
                const textarea = document.getElementById('observaciones');
                const count = textarea.value.length;
                document.getElementById('charCount').textContent = `${count}/100`;
              }

              document.querySelectorAll('.hora:not(.NoDisp)').forEach(hora => {
                hora.addEventListener('click', () => {
                  const horaSeleccionada = hora.textContent.trim();
                  const card = hora.closest('.card');
                  const diaSeleccionado = card.getAttribute('data-dia');

                  document.getElementById('turno').value = horaSeleccionada;
                  document.getElementById('dia').value = diaSeleccionado;
                  document.getElementById('turnoSeleccionado').textContent = `${diaSeleccionado} a las ${horaSeleccionada}`;
                });
              });
            </script>
          </form>
        </section>
      </div>
    </div>
  </div>
</div>
<div class="card" data-dia="Jueves">
  <h2 class="dia">Jueves</h2>
  <div class="horarios">
    <span class="hora NoDisp">10:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">11:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">13:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">14:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">16:00</span>
    <span class="hora NoDisp">17:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">19:00</span>
  </div>
</div>
<div class="modal fade" id="exampleModalHora1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-horizontal">
    <div class="modal-content">
      <div class="modal-header">
        <p class="modal-title fs-5" id="exampleModalLabel">Formulario</p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <section class="d-flex justify-content-center">
          <form id="form" class="recuadro">
            <input type="hidden" name="turno" id="turno">
            <input type="hidden" name="dia" id="dia">

            <div class="mb-3">
              <label class="form-label fst-italic">Turno seleccionado:</label>
              <p id="turnoSeleccionado" class="fw-bold text-dark"></p>
            </div>

            <label for="nomAp" class="form-label fst-italic">Nombre completo</label>
            <div class="input-group">
              <span class="input-group-text">Nombre y Apellido</span>
              <input type="text" name="nombre" aria-label="Nombre" class="form-control" required>
              <input type="text" name="apellido" aria-label="Apellido" class="form-control" required>
            </div>

            <div class="mb-3 field">
              <label for="telefono" class="form-label fst-italic">Teléfono de contacto</label>
              <input type="number" name="telefono" class="form-control" id="tel" placeholder="Ingrese telefono de contacto..." required>
            </div>

            <label for="selectformlogin">Tipo de servicio</label>
            <select name="tipo_servicio" class="btn btn-secondary" id="selectformlogin">
              <option value="Color">Color</option>
              <option value="Tratamientos">Tratamientos</option>
              <option value="Uñas">Uñas</option>
            </select>

            <div class="Obs">
              <label for="observaciones" class="form-label fst-italic">Observaciones o preferencias especiales</label>
            </div>
            <div class="textarea-container field">
              <textarea name="observaciones" id="observaciones" maxlength="100" oninput="updateCount()"></textarea>
              <div class="char-count" id="charCount">0/100</div>
            </div>

            <div class="SendE">
              <input type="submit" id="button" value="Enviar" class="btn btn-light border border-black">
            </div>

            <script>
              function updateCount() {
                const textarea = document.getElementById('observaciones');
                const count = textarea.value.length;
                document.getElementById('charCount').textContent = `${count}/100`;
              }

              document.querySelectorAll('.hora:not(.NoDisp)').forEach(hora => {
                hora.addEventListener('click', () => {
                  const horaSeleccionada = hora.textContent.trim();
                  const card = hora.closest('.card');
                  const diaSeleccionado = card.getAttribute('data-dia');

                  document.getElementById('turno').value = horaSeleccionada;
                  document.getElementById('dia').value = diaSeleccionado;
                  document.getElementById('turnoSeleccionado').textContent = `${diaSeleccionado} a las ${horaSeleccionada}`;
                });
              });
            </script>
          </form>
        </section>
      </div>
    </div>
  </div>
</div>

<div class="card" data-dia="Viernes">
  <h2 class="dia">Viernes</h2>
  <div class="horarios">
    <span class="hora NoDisp">10:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">11:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">13:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">14:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">16:00</span>
    <span class="hora NoDisp">17:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">19:00</span>
  </div>
</div>
<div class="modal fade" id="exampleModalHora1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-horizontal">
    <div class="modal-content">
      <div class="modal-header">
        <p class="modal-title fs-5" id="exampleModalLabel">Formulario</p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <section class="d-flex justify-content-center">
          <form id="form" class="recuadro">
            <input type="hidden" name="turno" id="turno">
            <input type="hidden" name="dia" id="dia">

            <div class="mb-3">
              <label class="form-label fst-italic">Turno seleccionado:</label>
              <p id="turnoSeleccionado" class="fw-bold text-dark"></p>
            </div>

            <label for="nomAp" class="form-label fst-italic">Nombre completo</label>
            <div class="input-group">
              <span class="input-group-text">Nombre y Apellido</span>
              <input type="text" name="nombre" aria-label="Nombre" class="form-control" required>
              <input type="text" name="apellido" aria-label="Apellido" class="form-control" required>
            </div>

            <div class="mb-3 field">
              <label for="telefono" class="form-label fst-italic">Teléfono de contacto</label>
              <input type="number" name="telefono" class="form-control" id="tel" placeholder="Ingrese telefono de contacto..." required>
            </div>

            <label for="selectformlogin">Tipo de servicio</label>
            <select name="tipo_servicio" class="btn btn-secondary" id="selectformlogin">
              <option value="Color">Color</option>
              <option value="Tratamientos">Tratamientos</option>
              <option value="Uñas">Uñas</option>
            </select>

            <div class="Obs">
              <label for="observaciones" class="form-label fst-italic">Observaciones o preferencias especiales</label>
            </div>
            <div class="textarea-container field">
              <textarea name="observaciones" id="observaciones" maxlength="100" oninput="updateCount()"></textarea>
              <div class="char-count" id="charCount">0/100</div>
            </div>

            <div class="SendE">
              <input type="submit" id="button" value="Enviar" class="btn btn-light border border-black">
            </div>

            <script>
              function updateCount() {
                const textarea = document.getElementById('observaciones');
                const count = textarea.value.length;
                document.getElementById('charCount').textContent = `${count}/100`;
              }

              document.querySelectorAll('.hora:not(.NoDisp)').forEach(hora => {
                hora.addEventListener('click', () => {
                  const horaSeleccionada = hora.textContent.trim();
                  const card = hora.closest('.card');
                  const diaSeleccionado = card.getAttribute('data-dia');

                  document.getElementById('turno').value = horaSeleccionada;
                  document.getElementById('dia').value = diaSeleccionado;
                  document.getElementById('turnoSeleccionado').textContent = `${diaSeleccionado} a las ${horaSeleccionada}`;
                });
              });
            </script>
          </form>
        </section>
      </div>
    </div>
  </div>
</div>

<div class="card" data-dia="Sabado">
  <h2 class="dia">Sabado</h2>
  <div class="horarios">
    <span class="hora NoDisp">10:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">11:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">13:00</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">14:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">16:00</span>
    <span class="hora NoDisp">17:30</span>
    <span class="hora" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalHora1">19:00</span>
  </div>
</div>
<div class="modal fade" id="exampleModalHora1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-horizontal">
    <div class="modal-content">
      <div class="modal-header">
        <p class="modal-title fs-5" id="exampleModalLabel">Formulario</p>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <section class="d-flex justify-content-center">
          <form id="form" class="recuadro">
            <input type="hidden" name="turno" id="turno">
            <input type="hidden" name="dia" id="dia">

            <div class="mb-3">
              <label class="form-label fst-italic">Turno seleccionado:</label>
              <p id="turnoSeleccionado" class="fw-bold text-dark"></p>
            </div>

            <label for="nomAp" class="form-label fst-italic">Nombre completo</label>
            <div class="input-group">
              <span class="input-group-text">Nombre y Apellido</span>
              <input type="text" name="nombre" aria-label="Nombre" class="form-control" required>
              <input type="text" name="apellido" aria-label="Apellido" class="form-control" required>
            </div>

            <div class="mb-3 field">
              <label for="telefono" class="form-label fst-italic">Teléfono de contacto</label>
              <input type="number" name="telefono" class="form-control" id="tel" placeholder="Ingrese telefono de contacto..." required>
            </div>

            <label for="selectformlogin">Tipo de servicio</label>
            <select name="tipo_servicio" class="btn btn-secondary" id="selectformlogin">
              <option value="Color">Color</option>
              <option value="Tratamientos">Tratamientos</option>
              <option value="Uñas">Uñas</option>
            </select>

            <div class="Obs">
              <label for="observaciones" class="form-label fst-italic">Observaciones o preferencias especiales</label>
            </div>
            <div class="textarea-container field">
              <textarea name="observaciones" id="observaciones" maxlength="100" oninput="updateCount()"></textarea>
              <div class="char-count" id="charCount">0/100</div>
            </div>

            <div class="SendE">
              <input type="submit" id="button" value="Enviar" class="btn btn-light border border-black">
            </div>

            <script>
              function updateCount() {
                const textarea = document.getElementById('observaciones');
                const count = textarea.value.length;
                document.getElementById('charCount').textContent = `${count}/100`;
              }

              document.querySelectorAll('.hora:not(.NoDisp)').forEach(hora => {
                hora.addEventListener('click', () => {
                  const horaSeleccionada = hora.textContent.trim();
                  const card = hora.closest('.card');
                  const diaSeleccionado = card.getAttribute('data-dia');

                  document.getElementById('turno').value = horaSeleccionada;
                  document.getElementById('dia').value = diaSeleccionado;
                  document.getElementById('turnoSeleccionado').textContent = `${diaSeleccionado} a las ${horaSeleccionada}`;
                });
              });
            </script>
          </form>
        </section>
      </div>
    </div>
  </div>
</div>
            </section>

        <section class="Contacto" id="contacto">
            <div class="introduccion">
                <img src="./img/nosotras/salon por fuera.jpeg" alt="'peluquería ">
                <p>Somos una peluquería con estilista colorista que ofrece asesoramiento personalizado, técnicas modernas y tratamientos para lograr un cabello sano, luminoso y con estilo propio.</p>
            </div>
            <div class=" info">
                <div class="info-comp">
                    <div class="info--item">
                        <span class="material-symbols-outlined">location_on</span>
                        <h2>Direccion</h2>
                        <p>Tte Gral. juan Domingo Peron Sur 55</p>
                        
                    </div>
                    <div class="info--item">
                        <span class="material-symbols-outlined icon-contacto--dif">phone_in_talk</span>
                        <h2>Contacto</h2>
                        <p>WhatsApp: +54 9 2901 53-4581</p>
                    </div>
                    <div class="info--item">
                        <span class="material-symbols-outlined">favorite</span>
                        <h2>Redes</h2>
                        <p>rivasglamm</p>
                        <p>Camila Rivas</p>
                    </div>
                </div>
                <div class="motivador">
                    <h3>✨ Tu cabello merece brillar todos los días. ✨</h3>
                    <p> Dejá que nuestras manos lo transformen y devolvéle toda su fuerza, suavidad y luminosidad.  Consultanos por mensaje y descubrí la mejor versión de vos misma con un look que resalte tu esencia. 💖</p>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <h2>Rivas Glam</h2>
        <h3>🌟Cambios de look que potencian tu presencia</h3>
        <div class="footer-redes">
            <img src="./img/logo facebook.png" alt="">
            <img src="./img/logo instagram.png" alt="">
            <img src="./img/logo whatsapp.png" alt="">
        </div>
        <h5>Diseñado con estilo por: 4 Descabellados</h5>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="code.js"></script>
    <script src="carrusel.js"></script>
    <script src="code1.js"></script>
    <script src="turno.js"></script>
    <script>
  const rolUsuario = "<?php echo $_SESSION['rol'] ?? 'usuario'; ?>";
</script>
</body>
</html>
