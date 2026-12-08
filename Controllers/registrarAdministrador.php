<?php

// Impide crear cuentas administrativas desde formularios públicos.
header('Location: Auth/login.php');
exit;
