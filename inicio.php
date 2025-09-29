<?php
session_start();
    include ("header.php");
    include ("footer.php");
?>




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
        margin-bottom: 15px;
        font-size: 2em;
    }

    .subtexto {
        text-align: center;
        font-size: 1.1em;
        color: black;
        margin-bottom: 30px;
    }

    hr {
        height: 2px;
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
        width: 370px;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
    }

    .pf {
        text-align: justify;
        font-size: 1.05em;
        color: black;
        line-height: 1.8;
        margin-right: 10px;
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

    .accordion {
    width: 100%;
    max-width: 700px;
    margin: 20px auto;
    border-radius: 10px;
    overflow: hidden;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  }

  .accordion-header {
    background-color: #0a3d62;
    color: #fff;
    padding: 15px 20px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .accordion-header i {
    transition: transform 0.3s ease;
  }

  .accordion-content {
    background-color: #f8f9fa;
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease;
  }

  .accordion-content.open {
    padding: 20px;
    max-height: 600px;
  }

  .accordion-content p {
    margin: 10px 0;
    line-height: 1.6;
  }

  .accordion-content center {
    font-weight: bold;
    font-size: 16px;
    margin-bottom: 10px;
    display: block;
  }
</style>
<br>
<title>Inicio</title>
<br>
<div class="contenido">
    <h2>Bienvenidos al portal de migración y extranjería</h2>
    <hr>
    <p class="subtexto">Prechequeo de pasajeros vía terrestre en línea.</p>

    <img src="https://diarioelsalvador.com/wp-content/uploads/2022/11/WhatsApp-Image-2022-11-11-at-3.00.17-PM.jpeg" alt="Prechequeo" class="imagen-izquierda">

    <p class="pf">
        Encaminados a la modernización de la gestión pública a través del uso de herramientas tecnológicas para 
        la prestación de servicios migratorios, mediante la cual el usuario podrá hacer uso del Servicio de Prechequeo 
        en Línea, sin necesidad de presentarse a la sucursal a realizar el trámite.
        <br>
        Este servicio permite ahorrar tiempo en la realización del trámite de chequeo migratorio previo a su llegada 
        a la Delegación Migratoria terrestre. El usuario tendrá acceso al servicio desde cualquier lugar y cualquier 
        hora siempre y cuando tenga conexión a internet y un dispositivo electrónico, permitiéndole mayor comodidad 
        para realizar la solicitud.
        <div class="accordion">
            <div class="accordion-header" onclick="toggleAccordion(this)">
              Información Importante
              <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="accordion-content">
              <center>Tomar en cuenta:</center>
              <p>• El ingresa tus datos debe editarse conforme al documento de viaje original (nombre, fecha de nacimiento, número y fecha de vencimiento de documento de viaje).</p>
              <p>• Cualquier error en número de documentos, y fechas de nacimiento limitará que el envío de la información sea efectivo.</p>
              <p>• El envío de solicitud de prechequeo debe ser con 24 horas de anticipación a la fecha de viaje.</p>
              <p>• La solicitud será procesada una vez se reciba la confirmación de pago de parte del banco acreditado.</p>
              <p>• Deben portar sus documentos de viaje vigentes (DUI o pasaporte).</p>
            </div>
        </div>
    </p>
</div>
<br>
<br>
<br>

<script>
  function toggleAccordion(header) {
    const content = header.nextElementSibling;
    const icon = header.querySelector("i");

    if (content.classList.contains("open")) {
      content.classList.remove("open");
      icon.style.transform = "rotate(0deg)";
    } else {
      content.classList.add("open");
      icon.style.transform = "rotate(180deg)";
    }
  }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
