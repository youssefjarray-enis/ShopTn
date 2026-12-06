<?php
// Point d'entrée de l'API REST (JSON) : api.php?path=products | products/12 | cart/items | orders ...
require __DIR__ . '/app/bootstrap.php';
(new ApiController())->handle();
