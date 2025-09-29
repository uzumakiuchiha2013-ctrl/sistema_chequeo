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
    .card-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr); 
      gap: 15px;
      max-width: 1400px;
      margin: 0 auto;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      padding: 20px;
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h3 {
      margin-top: 0;
      color: #2c3e50;
    }
    .card p {
      margin: 6px 0;
    }
    @media (max-width: 1024px) {
      .card-container {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 600px) {
      .card-container {
        grid-template-columns: 1fr;
      }
    }
</style>
<br>
<br>
<div class="contenido">
    <h2>Horarios de fronteras terrestres.</h2>
    <hr>
    <p class="subtexto">FRONTERAS TERRESTRES CON GUATEMALA.</p>
    <div class="card-container">

    <div class="card">
        <h3>LAS CHINAMAS</h3>
        <p><strong>Ubicación:</strong> Departamento de Ahuachapán.</p>
        <p><strong>Punto de Prechequeo:</strong> Gasolinera Bypass km 92.5 a 1/2 km de Puente Escalante, carretera hacia frontera Las Chinamas.</p>
        <p><strong>Distancia:</strong> A 120 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 24/7</p>
    </div>

    <div class="card">
        <h3>LA HACHADURA</h3>
        <p><strong>Ubicación:</strong> Departamento de Ahuachapán.</p>
        <p><strong>Distancia:</strong> A 126 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 24/7</p>
    </div>

    <div class="card">
        <h3>ANGUIATÚ</h3>
        <p><strong>Ubicación:</strong> Departamento de Santa Ana.</p>
        <p><strong>Punto de Prechequeo:</strong> Km 114/2 de carretera Panamericana hacia Metapán, frente a Instituto Nacional Benjamín Estrada Valiente.</p>
        <p><strong>Distancia:</strong> A 120 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 24/7</p>
    </div>

    <div class="card">
        <h3>SAN CRISTÓBAL</h3>
        <p><strong>Ubicación:</strong> Departamento de Santa Ana.</p>
        <p><strong>Distancia:</strong> A 98 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 24/7</p>
    </div>
    </div>
<hr>
    <p class="subtexto">FRONTERAS TERRESTRES CON HONDURAS.</p>

    <div class="card-container">

    <div class="card">
        <h3>EL AMATILLO</h3>
        <p><strong>Ubicación:</strong> Departamento de La Unión.</p>
        <p><strong>Distancia:</strong> A 209 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 24/7</p>
    </div>

    <div class="card">
        <h3>EL POY</h3>
        <p><strong>Ubicación:</strong> Departamento de Chalatenango.</p>
        <p><strong>Distancia:</strong> A 92 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 24/7</p>
    </div>

    <div class="card">
        <h3>PERQUÍN</h3>
        <p><strong>Ubicación:</strong> Departamento de Morazán.</p>
        <p><strong>Distancia:</strong> A 240 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 5:00 a.m. a 9:00 p.m.</p>
    </div>

    <div class="card">
        <h3>PUENTE INTEGRACIÓN</h3>
        <p><strong>Ubicación:</strong> Departamento de Cabañas.</p>
        <p><strong>Distancia:</strong> A 110 km de la ciudad capital.</p>
        <p><strong>Horario:</strong> 5:00 a.m. a 6:00 p.m.</p>
    </div>
    </div>
    <hr>
        <p class="subtexto">Para brindarte información adicional puedes llamar al teléfono 2213-7920.</p>
    <br>
    <br>
    <br>
    </p>
</div>
