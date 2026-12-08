<?php

// Protege las rutas del panel para que solo las use una cuenta administradora.
require_once __DIR__ . '/seguridad.php';
exigirAdministrador();
