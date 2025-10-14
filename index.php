<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Banca Virtual UMG</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<header>
  <div class="nav-wrap">
    <div class="brand">
      <img src="./assets/img/LOGO.png" alt="Logo Banca Virtual UMG" style="height:50px;">
      <strong>Banca Virtual UMG</strong>
    </div>
    <nav id="site-nav">
      <ul>
        <li><a href="login/login_administrador.php">Administrador</a></li>
        <li><a href="login/login_usuario.php">Usuario</a></li>
        <li><a href="login/login_cajero.php">Cajero</a></li>
        <li><a href="register/registro_usuario.php">Registro</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container" style="text-align:center;">
    <h1>Bienvenido a Banca Virtual UMG</h1>
    <p>Tu plataforma segura para realizar transferencias, depósitos y consultas en línea.</p>

    <div style="display:grid; gap:1.5rem; grid-template-columns:repeat(auto-fit, minmax(240px,1fr)); margin-top:2rem;">

      <a href="login/login_administrador.php" class="card" style="padding:2rem 1rem;">
        <h2>Panel de Administrador</h2>
        <p>Gestione cajeros, usuarios y monitoree las operaciones del sistema.</p>
      </a>

      <a href="login/login_usuario.php" class="card" style="padding:2rem 1rem;">
        <h2>Acceso de Usuario</h2>
        <p>Realice transferencias, agregue cuentas y consulte su estado de cuenta.</p>
      </a>

      <a href="login/login_cajero.php" class="card" style="padding:2rem 1rem;">
        <h2>Panel de Cajero</h2>
        <p>Cree cuentas, gestione depósitos y retiros de clientes.</p>
      </a>

      <a href="register/registro_usuario.php" class="card" style="padding:2rem 1rem;">
        <h2>Registro de Usuario</h2>
        <p>Registre su cuenta para acceder a la banca en línea.</p>
      </a>

    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Sistema de Banca en Línea</p>
  </div>
</footer>

</body>
</html>
