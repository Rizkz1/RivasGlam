<?php
session_start();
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
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rivas Glam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cardo:ital,wght@0,400;0,700;1,400&family=DM+Serif+Display:ital@0;1&family=Inria+Sans:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Instrument+Serif:ital@0;1&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Italiana&family=Italianno&family=Joan&family=Julius+Sans+One&family=Kalnia:wght@100..700&family=Kaushan+Script&family=Kotta+One&family=Kristi&family=Vollkorn+SC:wght@400;600;700;900&family=Zilla+Slab:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap');
        .login{
            display: flex;
            align-items: center;
            justify-content: center
        }
        .formulario{
            border: solid 1px black;
            width: 1150px;
            margin: 5rem 0rem;
            border-radius: 15px;
            background-color: rgba(247, 247, 247, 1);
        }
        .navcusmon{
            background-color: rgba(13, 11, 10, 0.77);
            border-radius: 14px 14px 0px 0px;
        }
        .navcusmon .nav-link {
            color: white;
            font-family: "Julius Sans One", sans-serif; 
            font-size: 25px;
            margin-top: 0.5rem;
        }

        .navcusmon .nav-link.active {
            color: black !important;
            background-color: rgba(247, 247, 247, 1) !important; 
        }
        .custom-input{
            height: 50px;           /* Altura del input */
            font-size: 18px;        /* Tamaño de letra dentro del input */
            padding: 30px; 
            box-shadow:0px 4px 8px rgba(0, 0, 0, 0.25);
            border: solid black 0.5px;  
            width: 100%;     
        }
        .custom-input::placeholder {
            font-size: 25px;
            font-family: "Inter", sans-serif;
            font-style: italic;
            font-weight: 300;
            color: rgba(0, 0, 0, 0.644);
        }
        .sumit-custom{
            background-color: rgba(217, 217, 217, 1);
            font-family: "Italiana", sans-serif;
            font-weight: 500;
            border: 0;
            color:rgba(0, 0, 0, 1);
            padding: 0.5rem 1.5rem;
            font-size: 30px;
            margin-top: 2rem;
        }
        .sumit-custom:hover{
            background-color: rgba(61, 55, 49, 0.806);
            color:rgba(217, 217, 217, 1);
            transition: 0.5s;
        }
        .login-custom{
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .login-icon{
            width: 274.17px;
        }
    </style>
    <script src="code.js"></script>
</head>
<header></header>
    <nav class="navbar navbar-expand-lg ">
        <div class="container-fluid align-items-center">
        <a class="navbar-brand order-1" href="index.php" onclick="mostrarSeccion('nosotras');" >Rivas Glam</a>
        <img src="./img/logo.jpeg" alt="Logo" class="order-2 order-lg-3 navbar__logo">
            <button class="navbar-toggler order-3 order-lg-2 ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
         </button>
        <div class="collapse navbar-collapse order-4 order-lg-2 navbar__menu" id="navbarNav">
            <ul class="navbar-nav me-auto">
            <li class="logologin"">
                <a href="login.php">
                    <img href="#" src="./img/logologin.png" alt="">
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle nav-link--white" href="index.php" role="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="mostrarSeccion('nosotras')">
                    NOSOTRAS
                </a>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#producciones">Producciones</a></li>
                <li><a class="dropdown-item" href="#historia">Nuestra historia</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="index.php" role="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="mostrarSeccion('servicios')" >
                        SERVICIOS
                    </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#color">Color</a></li>
                    <li><a class="dropdown-item" href="#tratamientos">Tratamientos</a></li>
                    <li><a class="dropdown-item" href="#uñas">uñas</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown ">
                <a class="nav-link dropdown-toggle nav-link--white" href="index.php" role="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="mostrarSeccion('turnos')">
                TURNOS
                </a>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Terminos y condiciones</a></li>
                <li><a class="dropdown-item" href="#">Reservas</a></li>
                
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="index.php" role="button" data-bs-toggle="dropdown" aria-expanded="false"  onclick="mostrarSeccion('contacto')">
                CONTACTO
                </a>
            </li>
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] !== 'usuario'): ?>
            <li class="nav-item dropdown">
                <script>console.log("hola llegue hafgdfgdfgdfstas aca")</script>
                <a href="logout.php" class="nav-link dropdown-toggle nav-link--white" role="button" >CERRAR SESION</a>
            </li>
            <?php endif; ?>

            <p></p>

           <li class="nav-item">
            <a href="index.php" class="nav-link nav-link--white">VOLVER</a>
            </li>

            </ul>
        </div>
        </div>
    </nav>

<body>
    <section class="login">
        <article class="formulario">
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

        
    </section>

        <footer>
        <h2>Rivas Glam</h2>
        <h3>🌟Cambios de look que potencian tu presencia</h3>
        <h5>Diseñado con estilo por: 4 Descabellados</h5>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
