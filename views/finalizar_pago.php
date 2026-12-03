<?php

$artefactos = Carrito::get_carrito();

?>

<section id="carrito">


    <div class="container py-5">

        <div class="encabezado-jinx text-center mb-5">

            <h2 class="h1">¡Último Paso!</h2>
        </div>

        <div class="row align-items-center g-4">

            <?php if (count($artefactos) > 0) { ?>

                <div class="col-12">

                    <section>
                        <h3>Tus Datos</h3>
                        <p class="h5 mb-3"><?= $_SESSION["loggedIn"]["nombre_completo"] ?></p>
                    </section>

                    <section>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col" class="item_header">Datos de los Artefactos</th>
                                    <th scope="col" class="item_header">Cantidad</th>
                                    <th scope="col" class="item_header">Precio Unitario</th>
                                    <th scope="col" class="item_header">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($artefactos as $id => $artefacto) { ?>
                                    <tr>
                                        <td class="align-middle">
                                            <h3 class="h5"><?= $artefacto["nombre"] ?></h3>
                                        </td>
                                        <td class="align-middle">
                                            <p><?= $artefacto["cantidad"] ?></p>
                                        </td>
                                        <td class="text-end align-middle">
                                            <p class="h5 py-3">$<?= number_format($artefacto["precio_base"], 2, ",", ".") ?></p>
                                        </td>
                                        <td class="text-end align-middle">
                                            <p class="h5 py-3">$<?= number_format($artefacto["cantidad"] * $artefacto["precio_base"], 2, ",", ".") ?></p>
                                        </td>
                                    </tr>
                                <?php } ?>

                                <tr>
                                    <td colspan="3" class="text-end">
                                        <h3 class="h5 py-3">Total:</h3>
                                    </td>
                                    <td class="text-end">
                                        <p class="h5 py-3"><?= number_format(Carrito::precio_total(), 2, ",", ".") ?></p>
                                    </td>
                                    <td></td>
                                </tr>

                            </tbody>
                        </table>
                    </section>

                    <a href="admin/actions/checkout_acc.php" role="button" class="btn btn-primary w-100">Pagar</a>

                </div>


            <?php } else { ?>

                <h3 class="h1 text-center">No deberías poder ver esto, ¡fuera!</h3>
                <a href="index.php?sec=carrito" class="btn btn-primary">Volver al Carrito</a>

            <?php } ?>

        </div>
    </div>
</section>