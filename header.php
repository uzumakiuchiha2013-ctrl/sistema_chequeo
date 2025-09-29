<?php

include ("conexion.php");
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Big+Shoulders+Stencil:opsz,wght@10..72,100..900&family=Emblema+One&family=Lexend:wght@100..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap');
    * {
      box-sizing: border-box;
    }
    
    body {
      background: white;
      margin: 0;
      font-family: 'Raleway', sans-serif;
      padding-top: 10px;
    }
  
    header.header-fijo {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 999;
    }
  
    nav {
      background-color: #cceeff;
      padding: 0 20px;
      
    }
  
    .menu {
      display: flex;
      align-items: center;
      list-style: none;
      margin: 0;
      padding: 0;
    }
  
    .menu .logo {
      display: flex;
      align-items: center;
      margin-right: auto;
    }
  
    .logo img {
      height: 50px;
      width: auto;
    }
  
    .menu li {
      margin-left: 30px;
    }
  
    .menu a {
      display: block;
      padding: 7px 20px;
      color:  #333333;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s ease;
    }
  
    .menu a:hover {
      background-color:#66d9ff;
    }
  
    .contenedor {
      display: flex;
      height: calc(100vh - 100px);
      max-height: 700px;
    }
  
    .columna {
      flex: 1;
      padding: 40px;
      box-sizing: border-box;
      display: flex;
      justify-content: center;
      align-items: center;
    }
  
    .izquierda {
      padding-top: 80px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
  
    .izquierda img {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
  
    .derecha {
      flex-direction: column;
      text-align: center;
      padding: 20px 40px;
      display: flex;
      justify-content: center;
    }
  
    .derecha h2 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }
  
    .derecha p {
      font-weight: 400;
      font-size: 1.2rem;
      color: #333;
    }
  
    @media (max-width: 768px) {
    .contenedor {
      flex-direction: column;
      height: auto;
      padding: 20px 0;
    }

    .columna {
      padding: 20px;
    }

    .izquierda {
      padding-top: 0;
      transform: none;
      margin-bottom: 30px;
    }

    .menu li {
      margin-left: 15px;
    }

    .menu a {
      padding: 15px 10px;
      font-size: 1rem;
    }

    .logo img {
      height: 50px;
    }
  }

  .button {
    position: relative;
    display: inline-block;
    padding: 10px 20px;
    border-radius: 7px;
    border: 1px solid rgb(61, 106, 255);
    font-size: 14px;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 2px;
    background: transparent;
    color: black;
    overflow: hidden;
    box-shadow: 0 0 0 0 transparent;
    cursor: pointer;
    font-family: sans-serif;
    text-decoration: none;
    transition: all 0.2s ease-in;
  }

  .button:hover {
    background: #34495e;
    box-shadow: 0 0 30px 5px rgba(0, 142, 236, 0.815);
    transition: all 0.2s ease-out;
  }

  .button:hover::before {
    animation: sh02 0.5s 0s linear;
  }

  .button::before {
    content: '';
    display: block;
    width: 0px;
    height: 86%;
    position: absolute;
    top: 7%;
    left: 0%;
    opacity: 0;
    background: white;
    box-shadow: 0 0 50px 30px #fff;
    transform: skewX(-20deg);
    pointer-events: none;
    z-index: 0;
  }

  @keyframes sh02 {
    from {
      opacity: 0;
      left: 0%;
    }
    50% {
      opacity: 1;
    }
    to {
      opacity: 0;
      left: 100%;
    }
  }

  .button:active {
    box-shadow: 0 0 0 0 transparent;
    transition: box-shadow 0.2s ease-in;
  }

  .button > span {
    position: relative;
    z-index: 1;
    user-select: none;
  }

  
</style>

<header class="header-fijo">
  <nav>
    <ul class="menu">
      <!-- mejor ir a inicio, no a login -->
      <a href="inicio.php" class="logo button">
        <img src="colors.svg" alt="Logo">
      </a>

      <?php if (!empty($_SESSION['id_registro'])): ?>
        <!-- Menú para USUARIO LOGUEADO -->
        <a href="inicio.php" class="button"><span>Inicio</span></a>
        <a href="chequeo.php" class="button"><span>Prechequeo</span></a>
        <a href="detalle_chequeo.php" class="button"><span>Historial</span></a>
        <a href="perfil.php" class="button"><span>Perfil</span></a>
        <a href="cerrar_sesion.php" id="logoutBtn" class="button"><span>Cerrar Sesión</span></a>
      <?php else: ?>
        <!-- Menú para INVITADO -->
        <a href="ayuda.php" class="button"><span>Horarios</span></a>
        <a href="registro.php" class="button"><span>Regístrate</span></a>
        <a href="login.php" class="button"><span>Inicia sesión</span></a>
      <?php endif; ?>
    </ul>
  </nav>
</header>


