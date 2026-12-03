
<?php
$artefactos = Carrito::get_carrito();
?>

<section id="carrito" class="carrito-jinx">
    <div class="container py-5">

        <header class="encabezado-carrito text-center mb-5">
            <span class="carrito-subtitulo">ZAUN // INVENTARIO CLANDESTINO</span>

            <h2 class="h1">
                TU <span>BOTÍN</span>
            </h2>

            <p>Lo encontraste, lo elegiste... ahora hacelo tuyo.</p>
        </header>

        <?php if (count($artefactos) > 0) { ?>

            <div class="carrito-panel">

                <div class="carrito-panel-encabezado">
                    <div>
                        <span>REGISTRO DE MERCANCÍA</span>
                        <h3>ARTEFACTOS SELECCIONADOS</h3>
                    </div>

                    <span class="carrito-codigo">JX-09 // <?= count($artefactos) ?> ITEMS</span>
                </div>

                <form action="admin/actions/update_items_acc.php" method="post">

                    <div class="carrito-lista">

                        <?php foreach ($artefactos as $id => $artefacto) { ?>

                            <article class="carrito-item">

                                <div class="carrito-item-imagen">
                                    <img
                                        src="img/artefactos/<?= $artefacto["imagen"] ?>"
                                        alt="Imagen de <?= $artefacto["nombre"] ?>">
                                </div>

                                <div class="carrito-item-info">
                                    <span class="carrito-item-etiqueta">MERCANCÍA ZAUNITA</span>

                                    <h3><?= $artefacto["nombre"] ?></h3>

                                    <span class="carrito-item-precio <?= $artefacto["estado"]["estado"] == "neutral" ? "" : "text-" . $artefacto["estado"]["badge_color"] ?>">
                                        UNITARIO:
                                        $<?= number_format($artefacto["estado"]["precio_final"], 2, ",", ".") ?>
                                    </span>
                                </div>

                                <div class="carrito-item-cantidad">
                                    <label for="cantidad_<?= $id ?>">CANTIDAD</label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        value="<?= $artefacto["cantidad"] ?>"
                                        min="1"
                                        id="cantidad_<?= $id ?>"
                                        name="cantidades[<?= $id ?>]">
                                </div>

                                <div class="carrito-item-subtotal">
                                    <span>SUBTOTAL</span>

                                    <span class="fw-bold">
                                        $<?= number_format(
                                            $artefacto["estado"]["precio_final"] * $artefacto["cantidad"],
                                            2,
                                            ",",
                                            "."
                                        ) ?>
                                    </span>
                                </div>

                                <div class="carrito-item-eliminar">
                                    <a
                                        href="admin/actions/remove_item_acc.php?id=<?= $id ?>"
                                        onclick="consulta(event, 'Atención', '¿Estás seguro de eliminar este artefacto?')"
                                        title="Eliminar artefacto"
                                        aria-label="Eliminar <?= $artefacto["nombre"] ?>">
                                        <span class="bi bi-trash3-fill fst-italic"></span>
                                    </a>
                                </div>

                            </article>

                        <?php } ?>

                    </div>

                    <div class="carrito-resumen">

                        <div class="carrito-total">
                            <span>VALOR TOTAL DEL BOTÍN</span>

                            <span class="fw-bold">
                                $<?= number_format(Carrito::precio_total(), 2, ",", ".") ?>
                            </span>
                        </div>

                        <div class="carrito-acciones">

                            <button type="submit" class="btn-carrito btn-actualizar">
                                <span class="bi bi-arrow-repeat fst-italic"></span>
                                ACTUALIZAR
                            </button>

                            <a
                                href="index.php?sec=catalogo_completo"
                                class="btn-carrito btn-seguir">
                                <span class="bi bi-plus-circle fst-italic"></span>
                                SEGUIR COMPRANDO
                            </a>

                            <a
                                href="admin/actions/clear_carrito_acc.php"
                                class="btn-carrito btn-vaciar"
                                onclick="consulta(event, 'Atención', '¿Querés vaciar todo el botín?')">
                                <span class="bi bi-trash3 fst-italic"></span>
                                VACIAR
                            </a>

                            <a
                                href="index.php?sec=finalizar_pago"
                                class="btn-carrito btn-finalizar">
                                FINALIZAR COMPRA
                                <span class="bi bi-arrow-right fst-italic"></span>
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        <?php } else { ?>

            <div class="carrito-vacio">
                <span class="bi bi-bag-x fst-italic"></span>

                <span>INVENTARIO SIN REGISTROS</span>

                <h3>¡TU BOTÍN ESTÁ VACÍO!</h3>

                <p>¿Qué pasó? ¿No encontraste nada que valga la pena hacer explotar?</p>

                <a href="index.php?sec=catalogo_completo" class="btn-carrito btn-finalizar">
                    EXPLORAR EL ARSENAL
                    <span class="bi bi-arrow-right fst-italic"></span>
                </a>
            </div>

        <?php } ?>

    </div>
</section>

<script src="js/modales.js" defer></script>
