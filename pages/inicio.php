<div class="desarrollador espaciado">
  <h1>Desarollador Full Stack</h1>
  <p>Transformo ideas en soluciones digitales.</p>
  <p>William Cortez</p>
  <div class="botones">
    <a href="#habilidades" class="btn btn-primary">Habilidades</a>
    <a href="#proyectos" class="btn btn-outline-primary">Proyectos</a>
    <a href="#contacto" class="btn btn-outline-primary">Contacto</a>
  </div>
</div>
<div id="habilidades" class="habilidades espaciado">
  <h2>Habilidades Técnicas</h2>
  <p>Tecnologías y herramientas con las que trabajo</p>
  <div class="habilidades-card">
    <div class="card">
      <div class="iconos">
        <i class="bi bi-code-slash"></i>
      </div>
      <h3>Lenguajes</h3>
      <ul>Lenguajes de programación
        <li>C#</li>
        <li>PHP</li>
        <li>JavaScript</li>
      </ul>
      <ul>Lenguajes de marcado
        <li>HTML</li>
      </ul>
      <ul>Hojas de estilo
        <li>CSS</li>
        <li>SCSS</li>
      </ul>
    </div>
    <div class="card">
      <div class="iconos">
        <i class="bi bi-layers"></i>
      </div>
      <h3>Frameworks & Tecnologías</h3>
      <ul>
        <li>Angular</li>
        <li>Laravel</li>
        <li>ASP.NET</li>
        <li>API REST</li>
      </ul>
    </div>
    <div class="card">
      <div class="iconos">
        <i class="bi bi-database"></i>
      </div>
      <h3>Bases de Datos - Relacionales</h3>
      <ul>
        <li>SQL Server</li>
        <li>MySQL</li>
        <li>MariaDB</li>
      </ul>
    </div>
  </div>
</div>
<div id="proyectos" class="proyectos espaciado">
  <h2 class="centrar">Proyectos Destacados</h2>
  <p class="centrar">Proyecto desarrollados</p>
  <div class="row">
    <div class="col-md-6 mb-5">
      <div class="card h-100">
        <img src="imagenes/cxc.jpg" class="card-img-top proyecto-img" alt="cxp">
        <div class="card-body">
          <h4 class="card-title">Sistema de Cuentas por Cobrar</h4>
          <p class="card-text">
            Plataforma completa de sistemas de cuentas por cobrar desarrollado en ASP.NET y SQL Server.
          </p>
        </div>
      </div>
    </div>
    <div class="col-md-6 mb-5">
      <div class="card h-100">
        <img src="imagenes/cxp.jpg" class="card-img-top proyecto-img" alt="cxp">
        <div class="card-body">
          <h4 class="card-title">Sistema de Cuentas por Pagar</h4>
          <p class="card-text">
            Plataforma completa de sistemas de cuentas por pagar desarrollado en ASP.NET y SQL Server.
          </p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card h-100">
        <img src="imagenes/credito.jpg" class="card-img-top proyecto-img" alt="cxp">
        <div class="card-body">
          <h4 class="card-title">Sistema de Crédito</h4>
          <p class="card-text">
            Plataforma completa de sistemas de credito web desarrollado en ASP.NET y SQL Server.
          </p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card h-100">
        <img src="imagenes/api.png" class="card-img-top proyecto-img" alt="cxp">
        <div class="card-body">
          <h4 class="card-title">API REST</h4>
          <p class="card-text">
            Api Rest Full para un sistema movil desarrollado en .NET Core 8 y SQL Server.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="contacto" class="contacto espaciado">
  <h2 class="centrar">Contacto</h2>
  <p class="centrar">¿Tienes un proyecto en mente? Contáctame</p>
  <?php
  $enviado = false;

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enviado = true;
  }
  ?>

  <div>
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="d-grid gap-3">
          <div class="card border-0 shadow-sm">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                <i class="bi bi-envelope text-primary fs-4"></i>
              </div>
              <div>
                <div class="fw-bold">Email</div>
                <div class="text-muted">informacionnt@gmail.com</div>
              </div>
            </div>
          </div>
          <div class="card border-0 shadow-sm">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                <i class="bi bi-telephone text-primary fs-4"></i>
              </div>
              <div>
                <div class="fw-bold">Teléfono</div>
                <div class="text-muted">+593 0999096821</div>
              </div>
            </div>
          </div>
          <div class="card border-0 shadow-sm">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                <i class="bi bi-geo-alt text-primary fs-4"></i>
              </div>
              <div>
                <div class="fw-bold">Ubicación</div>
                <div class="text-muted">Quito, Ecuador</div>
              </div>
            </div>
          </div>
          <div class="card border-0 shadow-sm text-white">
            <div class="card-body bg-primary rounded-3 p-4">
              <h3 class="fw-bold mb-4">¿Por qué trabajar conmigo?</h3>
              <div class="d-grid gap-3">
                <div class="d-flex gap-2 align-items-start">
                  <i class="bi bi-check2 text-white"></i>
                  <div>Experiencia en desarrollo Full Stack</div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                  <i class="bi bi-check2 text-white"></i>
                  <div>Código limpio y mantenible</div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                  <i class="bi bi-check2 text-white"></i>
                  <div>Comunicación clara y constante</div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                  <i class="bi bi-check2 text-white"></i>
                  <div>Entrega en tiempo y forma</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4 p-md-5">
            <form method="post" action="">
              <div class="mb-3">
                <label class="form-label fw-semibold">Nombre</label>
                <input name="nombre" type="text" class="form-control form-control-lg" placeholder="Tu nombre" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input name="email" type="email" class="form-control form-control-lg" placeholder="email@ejemplo.com" required>
              </div>
              <div class="mb-4">
                <label class="form-label fw-semibold">Mensaje</label>
                <textarea name="mensaje" class="form-control form-control-lg" rows="4" placeholder="Cuéntame sobre tu proyecto..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-send me-2"></i> Enviar Mensaje
              </button>
              <?php if ($enviado): ?>
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                  <strong>Listo.</strong> Enseguida nos comunicaremos contigo.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>