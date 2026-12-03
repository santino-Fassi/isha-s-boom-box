
<?php
$artefactos = Carrito::get_carrito();
?>

<section id="finalizar-pago">
    <div class="container py-5">

        <div class="encabezado-jinx text-center mb-5">
            <span class="finalizar-etiqueta">ÚLTIMA TRANSACCIÓN</span>
            <h2 class="h1">¡Último Paso!</h2>
            <p>Jinx ya preparó tu pedido. Revisá los detalles antes de llevártelo.</p>
        </div>

        <?php if (count($artefactos) > 0) { ?>

            <div class="finalizar-contenido">

                <section class="finalizar-datos">
                    <div class="finalizar-titulo">
                        <span>01</span>
                        <h3>Datos del comprador</h3>
                    </div>

                    <p class="finalizar-nombre">
                        <?= $_SESSION["loggedIn"]["nombre_completo"] ?>
                    </p>
                    <p class="finalizar-aclaracion">
                        Esta compra quedará registrada a tu nombre.
                    </p>
                </section>

                <section class="finalizar-resumen">
                    <div class="finalizar-titulo">
                        <span>02</span>
                        <h3>Resumen del pedido</h3>
                    </div>

                    <div class="finalizar-lista">
                        <?php foreach ($artefactos as $id => $artefacto) { ?>
                            <article class="finalizar-item">

                                <div class="finalizar-item-info">
                                    <h4><?= $artefacto["nombre"] ?></h4>
                                    <p>
                                        <?= $artefacto["cantidad"] ?> unidad(es)
                                        <span>·</span>
                                        $<?= number_format($artefacto["estado"]["precio_final"], 2, ",", ".") ?> c/u
                                    </p>
                                </div>

                                <p class="finalizar-item-subtotal">
                                    $<?= number_format($artefacto["cantidad"] * $artefacto["estado"]["precio_final"], 2, ",", ".") ?>
                                </p>

                            </article>
                        <?php } ?>
                    </div>

                    <div class="finalizar-total">
                        <span>Total de la compra</span>
                        <p>$<?= number_format(Carrito::precio_total(), 2, ",", ".") ?></p>
                    </div>
                </section>

                <div class="finalizar-acciones">
                    <a href="index.php?sec=carrito" class="btn-finalizar-volver">
                        Volver al carrito
                    </a>

                    <a href="admin/actions/checkout_acc.php" role="button" class="btn-finalizar-pagar">
                        Confirmar y pagar
                        <span>→</span>
                    </a>
                </div>

                <p class="finalizar-aviso">
                    ⚡ Revisá tu pedido: una vez confirmado, ¡no hay vuelta atrás!
                </p>

            </div>

        <?php } else { ?>

            <div class="finalizar-vacio">
                <h3>No deberías poder ver esto, ¡fuera!</h3>
                <a href="index.php?sec=carrito" class="btn-finalizar-volver">
                    Volver al carrito
                </a>
            </div>

        <?php } ?>

    </div>
</section>
