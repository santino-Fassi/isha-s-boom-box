<?php

$artefactos = Carrito::get_carrito();

?>

<section id="carrito">


    <div class="container py-5">

        <div class="encabezado-jinx text-center mb-5">

            <h2 class="h1">Tus gustos <span>culposos</span></h2>

            <p><span class="fw-bold">Ya lo agregaste, ¡ahora te lo llevás!</span></p>
        </div>

        <div class="row align-items-center g-4">

            <?php if (count($artefactos) > 0) { ?>

                <form action="admin/actions/update_items_acc.php" method="post">

                    <table class="table">

                        <thead>
                            <tr>
                                <th scope="col" class="item_header">Imagen</th>
                                <th scope="col" class="item_header">Datos del Artefacto</th>
                                <th scope="col" class="item_header"> Cantidad</th>
                                <th scope="col" class="item_header">Precio Unitario</th>
                                <th scope="col" class="item_header"> Subtotal</th>
                                <th scope="col" class="item_header"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($artefactos as $id => $artefacto) { ?>

                                <tr>
                                    <td>
                                        <img src="img/artefactos/<?= $artefacto["imagen"] ?>" class="card-img-top"
                                            alt="Imagen ilustrativa de <?= $artefacto["nombre"] ?>">
                                    </td>
                                    <td class="align-middle">
                                        <h3 class="h5"><?= $artefacto["nombre"] ?></h3>
                                    </td>
                                    <td class="align-middle">
                                        <label for="cantidad_<?= $id ?>" class="visually-hidden">Cantidad</label>
                                        <input type="number" class="form-control" value="<?= $artefacto["cantidad"] ?>"
                                            id="cantidad_<?= $id ?>" name="cantidades[<?= $id ?>]">
                                    </td>
                                    <td class="text-end align-middle">
                                        <p class="h5 py-3">$<?= number_format($artefacto["precio_base"], 2, ",", ".") ?></p>
                                    </td>
                                    <td class="text-end align-middle">
                                        <p class="h5 py-3">
                                            $<?= number_format($artefacto["precio_base"] * $artefacto["cantidad"], 2, ",", ".") ?>
                                        </p>
                                    </td>
                                    <td class="text-end align-middle">
                                        <a href="admin/actions/remove_item_acc.php?id=<?= $id ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm('Estás seguro de eliminar el artefacto?')">Eliminar</a>
                                    </td>
                                </tr>

                            <?php } ?>

                            <tr>
                                <td colspan="4" class="text-end">
                                    <h3 class="h5 py-3">Total:</h3>
                                </td>
                                <td class="text-end">
                                    <p class="h5 py-3">$<?= number_format(Carrito::precio_total(), 2, ",", ".") ?></p>
                                </td>
                                <td></td>
                            </tr>
                        </tbody>

                    </table>

                    <div class="d-flex justify-content-end gap-2">
                        <input type="submit" value="Actualizar Cantidades" class="btn btn-warning">
                        <a href="index.php?sec=catalogo_completo" role="button" class="btn btn-info">Seguir Comprando</a>
                        <a href="admin/actions/clear_carrito_acc.php" role="button" class="btn btn-danger">Vaciar
                            Carrito</a>
                        <a href="index.php?sec=finalizar_pago" role="button" class="btn btn-primary">Finalizar Compra</a>
                    </div>

                </form>

            <?php } else { ?>

                <h3 class="h1 text-center">¡Carrito vacio!</h3>

            <?php } ?>

        </div>
    </div>
</section>