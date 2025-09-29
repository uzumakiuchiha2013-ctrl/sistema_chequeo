<?php
    
    include ("header.php");
    include ("footer.php");
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: white;
        margin: 0;
        padding: 0;
    }

    .contenido {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 40px;
    }

    h2 {
        text-align: center;
        color: #003c74;
        margin-bottom: 10px;
        font-size: 2em;
    }

    .subtexto {
        text-align: center;
        font-size: 1.1em;
        color: black;
        margin-bottom: 30px;
    }

    hr {
        height: 3px;
        background: #003c74;
        border: none;
        width: 60%;
        margin: 20px auto;
        border-radius: 3px;
    }

    .imagen-izquierda {
        float: left;
        margin: 10px 30px 20px 10px;
        border-radius: 10px;
        width: 330px;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
    }

    .pf {
        text-align: justify;
        font-size: 1.05em;
        color: black;
        line-height: 1.8;
        margin-right: 20px;
    }

    @media screen and (max-width: 768px) {
        .imagen-izquierda {
            float: none;
            display: block;
            margin: 0 auto 20px;
            width: 90%;
        }

        .pf {
            margin: 0 10px;
        }
    }
    .card {
    background-color: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    padding: 30px 25px;
    max-width: 400px;
    width: 100%;
    animation: fadeIn 0.6s ease-in-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .card h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #0a3d62;
    font-weight: 700;
  }

  .form-group {
    position: relative;
    margin-bottom: 20px;
  }

  .form-group i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #0a3d62;
    font-size: 16px;
  }

  .form-group input {
    width: 100%;
    padding: 12px 12px 12px 38px;
    border: 1px solid #ccd1d9;
    border-radius: 10px;
    font-size: 14px;
    transition: border 0.3s ease;
  }

  .form-group input:focus {
    border-color: #0a3d62;
    box-shadow: 0 0 6px rgba(10, 61, 98, 0.2);
    outline: none;
  }

  .submit-btn {
    width: 100%;
    padding: 12px;
    background-color: #0a3d62;
    color: white;
    font-size: 15px;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .submit-btn i {
    margin-right: 6px;
  }

  .submit-btn:hover {
    background-color: #1b2631;
  }

  label {
    display: none;
  }
  .container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 40px;
    padding: 40px;
    flex-wrap: wrap;
  }

  .card {
    background-color: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    max-width: 340px;
    width: 100%;
    animation: fadeIn 0.6s ease-in-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .card h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #0a3d62;
  }

  .form-group {
    margin-bottom: 20px;
    position: relative;
  }

  .form-group i {
    position: absolute;
    top: 50%;
    left: 10px;
    transform: translateY(-50%);
    color: #0a3d62;
    font-size: 16px;
  }

  .form-group input {
    width: 100%;
    padding: 10px 10px 10px 35px;
    border: 1px solid #0a3d62;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
  }

  .form-group input:focus {
    border-color: #0a3d62;
    box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
  }

  .submit-btn {
    width: 100%;
    padding: 12px;
    background-color: #0a3d62;
    color: white;
    font-size: 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .submit-btn:hover {
    background-color: #2e4053;
  }

  .error-message {
        background-color: #ffebee;
        color: #c62828;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        border: 1px solid #ef9a9a;
    }
    
    .success-message {
        background-color: #e8f5e9;
        color: #2e7d32;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        border: 1px solid #a5d6a7;
    }

  .imagen-izquierda {
    max-width: 450px;
    border-radius: 10px;
    box-shadow: 0 8px 56px rgba(0,0,0,0.2);
    width: 500px;
  }

  @media screen and (max-width: 768px) {
    .container {
      flex-direction: column;
    }
  }
</style>
<br>
<title>Registrarse</title>
<br>
<center>
  <div class="container">

    <img src="dui.png" alt="Prechequeo" class="imagen-izquierda">

    <div class="card">
      <h2><i class="fas fa-user-plus"></i> Registrarse</h2>
      <form action="procesar_registro.php" method="POST">

      <?php 
      if (isset($_GET['error'])) {
          echo '<div class="error-message"><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($_GET['error']) . '</div>';
      }
      if (isset($_GET['success'])) {
          echo '<div class="success-message"><i class="fas fa-check-circle"></i> ' . htmlspecialchars($_GET['success']) . '</div>';
      }
      ?>

        <div class="form-group">
          <i class="fa-solid fa-user"></i>
          <input type="text" id="primer_nombre" name="primer_nombre" placeholder="Primer Nombre" required>
        </div>

        <div class="form-group">
          <i class="fa-solid fa-user"></i>
          <input type="text" id="segundo_nombre" name="segundo_nombre" placeholder="Segundo Nombre" required>
        </div>

        <div class="form-group">
          <i class="fa-solid fa-user"></i>
          <input type="text" id="primer_apellido" name="primer_apellido" placeholder="Primer Apellido" required>
        </div>

        
         <div class="form-group">
          <i class="fa-solid fa-user"></i>
          <input type="text" id="segundo_apellido" name="segundo_apellido" placeholder="Segundo Apellido" required>
        </div>
      
        <div class="form-group">
          <i class="fa-solid fa-id-card"></i>
          <input type="text" id="dui" name="dui" placeholder="DUI" required>
        </div>

        <div class="form-group">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Contraseña" required>
        </div>
        

       

        <button type="submit" class="submit-btn">
          <i class="fa-solid fa-right-to-bracket"></i> Registrarse
        </button>

         <p>¿Tienes una cuenta? <a href="login.php" style="color: #0a3d62; text-decoration: none;">Inicia sesión</a></p>
      </form>
    </div>
  </div>
<hr>
  <div style="text-align: center; margin-top: 20px; font-size: 14px; color: #555;">
    Al iniciar sesión, aceptas nuestros <a href="terminos.html" style="color: #0a3d62; text-decoration: none;">términos y condiciones</a>. Asegúrate de ingresar tus datos correctamente y mantener tu información segura.
  </div>
<br>
<br>
<br>
<br>