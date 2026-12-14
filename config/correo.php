<?php

// Configuración SMTP del complejo. Definí estas variables en Apache/PHP antes de enviar correos.
return [
    'host' => getenv('TT_SMTP_HOST') ?: 'smtp.gmail.com',
    'port' => (int) (getenv('TT_SMTP_PORT') ?: 587),
    'username' => getenv('TT_SMTP_USERNAME') ?: 'tercertiempo.comprobantes@gmail.com',
    // La contraseña se carga desde la variable de entorno TT_SMTP_PASSWORD.
    'password' => getenv('TT_SMTP_PASSWORD') ?: '',
    'encryption' => getenv('TT_SMTP_ENCRYPTION') ?: 'tls',
    'from_email' => getenv('TT_MAIL_FROM') ?: 'tercertiempo.comprobantes@gmail.com',
    'from_name' => getenv('TT_MAIL_FROM_NAME') ?: 'Complejo Tercer Tiempo'
];
