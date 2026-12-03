<?php
$userData = $_SESSION['loggedIn'] ?? [];

$idUsuario = ($userData['id'] ?? '---');
$nombreCompleto = ($userData['nombre_completo'] ?? 'No disponible');
$nombreUsuario = ($userData['username'] ?? 'No disponible');
$email = ($userData['email'] ?? 'No disponible');
$rol = ($userData['rol'] ?? 'No disponible');

$compras = Compra::compras_x_idUsuario($idUsuario);
?>

<section class="perfil-hextech py-5">
    <div class="container">

        <header class="perfil-hextech-encabezado text-center mb-5">
            <span>PILTOVER // HEXTECH SECURITY SYSTEM</span>
            <h2 class="h1">CREDENCIAL DE <span>ACCESO</span></h2>
            <p>Registro de personal autorizado dentro del sistema de administración.</p>
        </header>

        <?php if (!empty($userData)) { ?>

            <article class="credencial-hextech">

                <div class="credencial-hextech-barra">

                    <div class="hextech-indicadores">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <p>HEXTECH // PERSONNEL DATABASE</p>

                    <span>V. 01.08</span>

                </div>

                <div class="credencial-hextech-contenido">

                    <div class="credencial-hextech-cabecera">

                        <div>
                            <span class="hextech-etiqueta">
                                REGISTRO INSTITUCIONAL
                            </span>
                            <h3>IDENTIFICACIÓN DEL PERSONAL</h3>
                        </div>

                        <div class="hextech-estado">
                            <span></span>
                            ACCESO ACTIVO
                        </div>

                    </div>

                    <div class="identidad-hextech">

                        <div class="hextech-icono">
                            <span class="bi bi-shield-lock-fill fst-italic"></span>
                        </div>

                        <div class="hextech-presentacion">

                            <span class="hextech-etiqueta">
                                IDENTIFICADOR DEL USUARIO
                            </span>

                            <h4><?= $nombreUsuario ?></h4>

                            <span class="hextech-verificado">
                                <span class="bi bi-patch-check-fill fst-italic"></span>
                                CREDENCIAL VERIFICADA
                            </span>

                        </div>

                        <div class="hextech-sello">
                            <span class="bi bi-gem fst-italic"></span>
                            <span>HEXTECH</span>
                            <span class="fw-bold">VALIDADO</span>
                        </div>

                    </div>

                    <div class="datos-hextech">

                        <div class="dato-hextech">
                            <span>01 // NOMBRE COMPLETO</span>
                            <p><?= $nombreCompleto ?></p>
                        </div>

                        <div class="dato-hextech">
                            <span>02 // NIVEL DE AUTORIZACIÓN</span>
                            <p class="hextech-rol"><?= strtoupper($rol) ?></p>
                        </div>

                        <div class="dato-hextech dato-hextech-email">
                            <span>03 // CORREO INSTITUCIONAL</span>
                            <p><?= $email ?></p>
                        </div>

                    </div>

                    <div class="col-12">
                        <h3 class="text-center mb-5">Historial de Compras</h3>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Detalle</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($compras as $compra) { ?>
                                    <tr>
                                        <td class="align-middle">
                                            <p class="h5">
                                                <?= $compra["fecha"] ?>
                                            </p>
                                        </td>
                                        <td class="align-middle">
                                            <p>
                                                <?= $compra["detalle"] ?>
                                            </p>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="credencial-hextech-pie">

                        <div>
                            <span class="hextech-etiqueta">
                                ESTADO DE SEGURIDAD
                            </span>

                            <p>
                                <span class="bi bi-shield-check fst-italic"></span>
                                IDENTIDAD CONFIRMADA. SISTEMA OPERATIVO.
                            </p>
                        </div>

                        <div class="hextech-codigo">
                            <span>PILTOVER // ID N.º <?= $idUsuario ?></span>
                            <div></div>
                            <small>HEXTECH SECURITY DIVISION</small>
                        </div>
                    </div>
                </div>
                <div class="credencial-hextech-decoracion"></div>
            </article>

        <?php } else { ?>
            <div class="alert alert-dark text-center">
                No se encontró una sesión activa.
            </div>
        <?php } ?>
    </div>
</section>