<?php
require_once "../../functions/autoload.php";

Carrito::clear_carrito();

header("location: ../../index.php?sec=carrito");