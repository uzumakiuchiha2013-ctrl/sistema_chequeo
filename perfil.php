<?php



$flashes = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']); // se muestran una vez y se borran


// perfil.php
session_start();
require __DIR__.'/conexion.php';

// proteger
if (empty($_SESSION['id_registro'])) {
  header('Location: login.php');
  exit;
}
$id = (int)$_SESSION['id_registro'];

// obtener datos del usuario
$stmt = $conexion->prepare("
  SELECT primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, numero_dui, foto_perfil 
  FROM registro WHERE id_registro = ? LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();

function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
$avatar = !empty($u['foto_perfil']) ? e($u['foto_perfil']) : 'https://via.placeholder.com/220x220?text=Avatar';
$nombreCompleto = trim(($u['primer_nombre'] ?? '').' '.($u['primer_apellido'] ?? ''));
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mi perfil</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
   

  body{margin:0;font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif;background:#f7f9fc}
  .wrap{max-width:1100px;margin:30px auto;padding:0 16px}
  .layout{display:grid;grid-template-columns:340px 1fr;gap:20px}
  .card{background:#fff;border-radius:14px;box-shadow:0 10px 28px rgba(0,0,0,.08)}
  .sidebar{padding:18px}
  .avatar{width:220px;height:220px;border-radius:12px;object-fit:cover;display:block;margin:8px auto;border:1px solid #e3e9f2;background:#fff}
  .name{font-weight:800;color:#0a3d62;text-align:center;margin:6px 0 2px}
  .dui{font-size:13px;color:#5a6a7a;text-align:center;margin-bottom:10px}
  .menu{list-style:none;margin:8px 0 0;padding:0}
  .menu a{display:block;padding:10px 12px;border-radius:8px;color:#0a3d62;text-decoration:none;font-weight:600}
  .menu a:hover,.menu a.active{background:#eaf3ff}
  .content{padding:20px}
  h2{margin:0 0 14px;color:#0a3d62}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px}
  .fg{position:relative}
  .fg i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#0a3d62}
  .fg input,.fg select{width:100%;padding:12px 12px 12px 38px;border:1px solid #cfd8e6;border-radius:10px}
  .btn{padding:12px 16px;border:none;border-radius:10px;background:#0a3d62;color:#fff;font-weight:700;cursor:pointer}
  .btn.light{background:#e9eef6;color:#0a3d62}
  .note{background:#eef6ff;border:1px solid #cfe2ff;color:#21496b;border-radius:10px;padding:10px 12px;margin-bottom:12px}
  .ok{background:#e7f7ee;border:1px solid #b8ebc9;color:#1b7b3a;border-radius:10px;padding:10px 12px;margin-bottom:12px}
  .err{background:#ffefef;border:1px solid #f5b7b1;color:#c0392b;border-radius:10px;padding:10px 12px;margin-bottom:12px}
  @media (max-width:900px){.layout{grid-template-columns:1fr}}
  .wrap{ margin-bottom: 120px; }      /* ajusta 80–160px a gusto */
.content{ padding-bottom: 24px; }


    /* Ocultar input file de forma accesible (no display:none) */
    .file-input-visually-hidden{
    position:absolute;
    width:1px; height:1px;
    padding:0; margin:-1px;
    overflow:hidden; clip:rect(0,0,0,0);
    white-space:nowrap; border:0;
    }

    /* Contenedor */
    .file-uploader{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    align-items:center;
    }

    /* Botón */
    .file-btn{
    display:inline-flex; align-items:center; gap:8px;
    background:#0a3d62; color:#fff;
    border:1px solid #0a3d62;
    border-radius:10px;
    padding:10px 14px;
    cursor:pointer;
    font-weight:600;
    transition:.2s ease;
    box-shadow:0 2px 8px rgba(10,61,98,.15);
    }
    .file-btn:hover{ background:#134e7a; }

    /* Nombre del archivo */
    .file-name{
    font-size:14px; color:#2c3e50;
    max-width:100%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
    }

    /* Drop zone (opcional) */
    .drop-zone{
    flex:1 1 100%;
    border:2px dashed #cfe2ff;
    background:#eef6ff;
    color:#0a3d62;
    padding:12px 14px;
    border-radius:10px;
    text-align:center;
    transition:.2s ease;
    }
    .drop-zone.dragover{
    background:#e1efff; border-color:#8bbcff;
    }

    /* Nota de formatos (ícono alineado) */
    .note.hint{
    display:flex; align-items:center; gap:8px;
    margin-top:8px;
    }
    .note.hint i{
    position:static; transform:none; color:#5a86a6;
    }

    .menu a.chip{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  text-align:center;
  padding:12px 14px;
  border-radius:12px;
  background:#eef6ff;
  border:1px solid #dce9ff;
  color:#0a3d62;
  font-weight:700;
}
.menu a.chip:hover{
  background:#e5f1ff;
  border-color:#cfe2ff;
}
/* Flash / toast fijo */
.flash {
  position: fixed;
  right: 16px;
  top: 90px;              /* ≈ altura de tu header; ajusta 80–110 si hace falta */
  z-index: 10000;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 14px;
  border-radius: 10px;
  box-shadow: 0 10px 28px rgba(0,0,0,.12);
  font-weight: 600;
  animation: slideIn .25s ease-out;
}
.flash.ok  { background:#e7f7ee; border:1px solid #b8ebc9; color:#1b7b3a; }
.flash.err { background:#ffefef; border:1px solid #f5b7b1; color:#c0392b; }

.flash .flash-close{
  border:0; background:transparent; color:inherit; font-size:18px;
  cursor:pointer; margin-left:6px; line-height:1;
}
@keyframes slideIn { from { opacity:0; transform:translateY(-6px) } to { opacity:1; transform:none } }
@media (max-width: 768px){ .flash{ top:110px; } }


</style>
</head>
<body>
<?php require __DIR__.'/header.php'; ?>
<style>
  /* Ajusta la altura al alto real de tu header */
  .header-spacer { height: 90px; }   /* prueba 80–110px hasta que quede perfecto */
  @media (max-width: 768px){
    .header-spacer { height: 110px; } /* si el header crece en móvil */
  }
</style>

<?php if (isset($_GET['ok']) || isset($_GET['error'])): 
  $isOk = isset($_GET['ok']);
  $msg  = htmlspecialchars($isOk ? $_GET['ok'] : $_GET['error'], ENT_QUOTES, 'UTF-8');
?>
  <div class="flash <?= $isOk ? 'ok' : 'err' ?>" id="flash">
    <i class="fa-solid <?= $isOk ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
    <span><?= $msg ?></span>
    <button class="flash-close" onclick="document.getElementById('flash')?.remove()">×</button>
  </div>
  <script>
    setTimeout(()=>{ document.getElementById('flash')?.remove(); }, 5000); // se oculta en 5s
  </script>
<?php endif; ?>
<div class="header-spacer"></div>

<div class="wrap">
  <div class="layout">
    <!-- Sidebar -->
    <aside class="card sidebar">
      <img class="avatar" src="<?= $avatar ?>" alt="Avatar">
      <div class="name"><?= e($nombreCompleto) ?: 'Usuario' ?></div>
      <div class="dui"><i class="fa-regular fa-id-card"></i> <?= e($u['numero_dui']) ?></div>
        <ul class="menu">
            <li><a href="#" class="chip active" data-tab="tab-datos"><i class="fa-solid fa-user-pen"></i> Editar datos</a></li>
            <li><a href="#" class="chip" data-tab="tab-pass"><i class="fa-solid fa-key"></i> Cambiar contraseña</a></li>
        </ul>
    </aside>

    <!-- Contenido -->
    <section class="card content">

        
       

    
      <!-- TAB: Editar datos -->
      <div id="tab-datos">
        <h2><i class="fa-solid fa-user-pen"></i> Editar datos</h2>
        <div class="note"><i class="fa-solid fa-circle-info"></i> Puedes actualizar tus nombres/apellidos y tu foto. El DUI no se puede modificar aquí.</div>

        <form action="perfil_actualizar.php" method="post" enctype="multipart/form-data">
          <div class="grid">
            <div class="fg">
              <i class="fa-solid fa-user"></i>
              <input type="text" name="primer_nombre" value="<?= e($u['primer_nombre']) ?>" placeholder="Primer nombre" required>
            </div>
            <div class="fg">
              <i class="fa-solid fa-user"></i>
              <input type="text" name="segundo_nombre" value="<?= e($u['segundo_nombre']) ?>" placeholder="Segundo nombre" required>
            </div>
            <div class="fg">
              <i class="fa-solid fa-user"></i>
              <input type="text" name="primer_apellido" value="<?= e($u['primer_apellido']) ?>" placeholder="Primer apellido" required>
            </div>
            <div class="fg">
              <i class="fa-solid fa-user"></i>
              <input type="text" name="segundo_apellido" value="<?= e($u['segundo_apellido']) ?>" placeholder="Segundo apellido" required>
            </div>


            <!-- === Subida de foto (bonita + accesible) === -->
            <div class="file-uploader">
            <!-- input real (oculto de forma accesible) -->
            <input
                type="file"
                id="foto"
                name="foto"
                class="file-input-visually-hidden"
                accept="image/png,image/jpeg" />

            <!-- botón estilizado -->
            <label for="foto" class="file-btn">
                <i class="fa-regular fa-image"></i> Subir foto
            </label>

            <!-- nombre del archivo -->
            <span class="file-name" id="fotoName">Ningún archivo seleccionado</span>

            <!-- zona de arrastrar y soltar (opcional) -->
            <div class="drop-zone" id="dropFoto">
                Suelta la imagen aquí o haz clic en “Subir foto”
            </div>
            </div>

            <!-- nota de formatos debajo (puedes mantener la tuya) -->
            <div class="note hint">
            <i class="fa-regular fa-image"></i>
            Formatos: JPG/PNG • Máx 2MB
            </div>

          </div>
          <br>
          <button class="btn" type="submit">Guardar cambios</button>
          <a class="btn light" href="perfil.php">Cancelar</a>
        </form>
      </div>

      <!-- TAB: Cambiar contraseña -->
      <div id="tab-pass" style="display:none">
        <h2><i class="fa-solid fa-key"></i> Cambiar contraseña</h2>
        <form action="perfil_cambiar_password.php" method="post">
          <div class="grid">
            <div class="fg">
              <i class="fa-solid fa-lock"></i>
              <input type="password" name="actual" placeholder="Contraseña actual" required>
            </div>
            <div class="fg">
              <i class="fa-solid fa-lock"></i>
              <input type="password" name="nueva" placeholder="Nueva contraseña" required>
            </div>
            <div class="fg">
              <i class="fa-solid fa-lock"></i>
              <input type="password" name="repite" placeholder="Repetir nueva contraseña" required>
            </div>
          </div>
          <br>
          <button class="btn" type="submit">Actualizar contraseña</button>
        </form>
      </div>

    </section>
  </div>
</div>

<script>

(function(){
  const links   = document.querySelectorAll('.menu a[data-tab]');
  const panes   = document.querySelectorAll('.content > div'); // tab-datos / tab-pass
  const tabDatos = document.getElementById('tab-datos');
  const tabPass  = document.getElementById('tab-pass');

  function setRequired(container, on){
    container.querySelectorAll('input, select, textarea').forEach(el => {
      if (on) el.setAttribute('required','required');
      else    el.removeAttribute('required');
    });
  }

  function showTab(id){
    panes.forEach(p => p.style.display = (p.id === id) ? 'block' : 'none');
    links.forEach(a => a.classList.toggle('active', a.dataset.tab === id));
    // required solo en la visible
    setRequired(tabDatos, id === 'tab-datos');
    setRequired(tabPass,  id === 'tab-pass');
  }

  // clicks del menú
  links.forEach(a => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      showTab(a.dataset.tab);
    });
  });

  // estado inicial (datos visible)
  showTab('tab-datos');
})();
</script>

</script>

<?php require __DIR__.'/footer.php'; ?>
</body>
</html>

<script>
  (function(){
    const input   = document.getElementById('foto');
    const nameEl  = document.getElementById('fotoName');
    const dropEl  = document.getElementById('dropFoto');

    // mostrar nombre seleccionado + validación básica (<= 2MB, tipo imagen)
    input.addEventListener('change', () => {
      if (!input.files || !input.files[0]) {
        nameEl.textContent = 'Ningún archivo seleccionado';
        return;
      }
      const f = input.files[0];
      if (!/^image\/(png|jpeg)$/.test(f.type)) {
        alert('Formato no válido. Solo JPG o PNG.');
        input.value = ''; nameEl.textContent = 'Ningún archivo seleccionado';
        return;
      }
      if (f.size > 2 * 1024 * 1024) {
        alert('La imagen excede 2MB.');
        input.value = ''; nameEl.textContent = 'Ningún archivo seleccionado';
        return;
      }
      nameEl.textContent = f.name;
    });

    // Drag & Drop (opcional)
    ['dragenter','dragover','dragleave','drop'].forEach(evt =>
      dropEl.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); })
    );
    ['dragenter','dragover'].forEach(evt =>
      dropEl.addEventListener(evt, () => dropEl.classList.add('dragover'))
    );
    ['dragleave','drop'].forEach(evt =>
      dropEl.addEventListener(evt, () => dropEl.classList.remove('dragover'))
    );
    dropEl.addEventListener('drop', e => {
      const files = e.dataTransfer.files;
      if (files && files.length) {
        input.files = files;            // asigna al input real
        input.dispatchEvent(new Event('change')); // dispara validación/muestra
      }
    });
  })();

   // cerrar manual
  document.querySelectorAll('.alert .alert-close').forEach(btn=>{
    btn.addEventListener('click', () => btn.parentElement.remove());
  });
  // auto-ocultar a los 5s
  setTimeout(()=>{
    document.querySelectorAll('.alert').forEach(a=>{
      a.style.transition='opacity .3s ease';
      a.style.opacity='0';
      setTimeout(()=>a.remove(), 350);
    });
  }, 5000);

  // Abrir la pestaña correcta si viene en la URL ?tab=datos|pass
  (function(){
    const params = new URLSearchParams(location.search);
    const tab = params.get('tab');
    if(tab === 'pass'){
      document.querySelector('.menu a[data-tab="tab-pass"]')?.click();
    }else if(tab === 'datos'){
      document.querySelector('.menu a[data-tab="tab-datos"]')?.click();
    }
  })();

  (function(){
  const tab = new URLSearchParams(location.search).get('tab');
  if (tab === 'pass') {
    document.querySelectorAll('.content > div').forEach(x => x.style.display='none');
    document.getElementById('tab-pass').style.display='block';
    document.querySelectorAll('.menu a').forEach(a => a.classList.remove('active'));
    const passLink = document.querySelector('.menu a[href*="perfil_cambiar_password"]') 
                  || document.querySelector('.menu a:has(.fa-key)');
    passLink?.classList.add('active');
  }
})();

 


</script>

