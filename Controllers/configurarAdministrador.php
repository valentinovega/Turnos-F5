<?php

// No habilita el alta de administradores desde una vista pública.
header('Location: Auth/login.php');
exit;
