<!DOCTYPE html>
<html lang="es">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio</title>
    <link rel="stylesheet" href="/CSS/estilos.css">
</head>
<body>
    
    <!--aqui esta el encabezado -->
    <header>
        <h1> Mi portafolio </h1>
        <p> Bienvenido a mi sitio web personal</p>
    </header>
    
    <!-- aqui comienza la navegacion con nav -->

    <nav>
        <!-- Hipervinculo con etiqueta a -->
        <a href="inicio.html"> Inicio </a>
        <a href=""> Sobre mi </a>
        <a href=""> Habilidades </a>
        <a href=""> Proyecto </a>
        <a href=""> Contacto </a>
        <a href="admin.php"> Admin </a>"
    </nav>
    <!-- Contenido principal -->
    <main>
        <section class= "seccion-inicio">
            <div class ="seccion-contenido">
                <h2> Hola, soy Verónica Coronel</h2>
                <p> Soy alumna de TIID en TSU Multiplataforma </p>
                <a href="" class="boton"> Ver mis proyectos </a>
            </div>
        </section>
<!-- Seccion sobre mi -->
        <section>
            <h2> Sobre mi </h2>
            <div class = "sobre-mi-contenido"> 
            <img src="foto.jpeg" alt="">
            <div>
                <p> Algo sobre mi </p>
                <p> En esta practica estoy aprendiendo HTML & CSS</p>
            </div>
            </div>
        </section>
        <!-- Seccion de habilidades -->
        <section>
            <h2> Habilidades </h2>
            <div class = "habilidades">
                <ul class = "lista-habilidades">
                    <li> HTML </li>
                    <li> CSS </li>
                    <li> JavaScript </li>
                    <li> Packet Tracer</li>
                    <li> Workbeanch</li>
                </ul>
            </div>
        </section>
        <!-- Proyectos -->
        <section>
            <h2> Mis proyectos </h2>
            <div class ="contenedor-proyectos">
                <article class= "proyecto">
                    <h3>
                        sistema de residuos solidos
                    </h3>
                    <p> Sistema que gestiona residuos</p>
                    <a href=""> Ver proyecto </a>
                </article>
                <article class="proyecto">
                    <h3>
                        sistema de navegación
                    </h3>
                    <p> navegar </p>
                    <a href=""> Ver proyecto </a>
                </article>
            </div>
        </section>

        <!-- Seccion de contacto -->
        <section id="contacto">
            <h2> Contacto </h2>
            <form id="formulario" action="guardar_mensaje.php" method="post">
                <div class="campo">
                    <label for="nombre"> 
                        Nombre 
                    </label>
                    <input type="text"
                        id="nombre"
                        name="txtNombre"
                        placeholder="Escribe tu nombre"
                        required
                    >
                </div>
                
                <div class="campo"> 
                    <label for="email"> 
                        Correo 
                    </label>
                    <input type="email"
                        id="email"
                        name="txtCorreo"
                        placeholder="ejemplo@gmail.com"
                        required
                    >
                </div>
                <div class="campo">
                    <label for="mensaje"> Mensaje </label>
                    <textarea 
                        id="mensaje"
                        name="txtMensaje"
                        rows="5"
                        placeholder="Escribe un mensaje"
                    >
                    </textarea>
                </div>
                <button type="submit">
                    Enviar mensaje
                </button>
            </form>
        </section>
    </main>
    <!-- pie de página -->
<footer>
    <p>
        2026 Mi portafolio web
    </p>    
    <p>
        Práctica de programación Web todos los derechos reservados
    </p>
</footer>
</body>
<!-- <script src = "codigoJS/cambios.js"></script> -->
</html>