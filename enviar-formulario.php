<?php
// Primero, comprobamos que el formulario fue enviado usando el método POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- RECOGER Y LIMPIAR LOS DATOS DEL FORMULARIO ---
    $name = htmlspecialchars(strip_tags(trim($_POST["name"] ?? '')), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    // Nuevos campos que debes añadir a tu formulario HTML
    $phone = htmlspecialchars(strip_tags(trim($_POST["phone"] ?? '')), ENT_QUOTES, 'UTF-8');
    $province = htmlspecialchars(strip_tags(trim($_POST["province"] ?? '')), ENT_QUOTES, 'UTF-8');
    $population = htmlspecialchars(strip_tags(trim($_POST["population"] ?? '')), ENT_QUOTES, 'UTF-8');
    $service = htmlspecialchars(strip_tags(trim($_POST["service"] ?? '')), ENT_QUOTES, 'UTF-8');
    $comment = htmlspecialchars(strip_tags(trim($_POST["message"] ?? '')), ENT_QUOTES, 'UTF-8');

    // VALIDACIÓN BÁSICA
    if (empty($name) || empty($comment) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Por favor, completa todos los campos del formulario.";
        exit;
    }

    // --- CONFIGURACIÓN DEL CORREO ---
    
    // ¿A quién le va a llegar el correo?
    $destinatario = "contacto@econoweb.co"; // Tu correo

    // Asunto del correo.
    $asunto = "Nuevo Contacto desde la Web: $name";

    // --- CONSTRUCCIÓN DEL CUERPO DEL MENSAJE HTML ---
    // Aquí guardamos tu plantilla HTML.
    // Opcional: Puedes mover esto a un archivo separado y cargarlo con file_get_contents().
    $htmlBody = <<<EOD
    <body style="font-family: 'Outfit', sans-serif; margin: 0; padding: 0; background-color: #F8F8F8; color: #434343; line-height: 1.6;">
        <div style="max-width: 800px; margin: 0 auto; background: #FFF; padding: 20px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 8px;">
            <div style="text-align: center; background-color: #000; color: #FFF; padding: 20px; border-radius: 8px 8px 0 0;">
                <img src="../images/a.png" alt="Logo Econoweb" style="max-width: 200px; height: auto;">
                <h1 style="font-size: 24px; color: #000; margin: 10px 0; text-transform: uppercase;">Formulario de Contacto</h1>
                <h2 style="font-size: 18px; font-weight: normal; margin: 10px 0 10px;">¡Nuevo contacto desde Econoweb!</h2>
            </div>
            <div style="padding: 20px;">
                <div style="background-color: #F1F1F1; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <strong style="color: #434343;">Nombre completo:</strong> %field_name%
                </div>
                <div style="background-color: #F1F1F1; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <strong style="color: #434343;">Número de WhatsApp:</strong> %field_phone%
                </div>
                <div style="background-color: #F1F1F1; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <strong style="color: #434343;">Correo electrónico:</strong> %field_email%
                </div>
                <div style="background-color: #F1F1F1; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <strong style="color: #434343;">Servicio de interés:</strong> %field_service%
                </div>
                <div style="background-color: #F1F1F1; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <strong style="color: #434343;">Comentario:</strong> %field_comment%
                </div>
                <div style="background-color: #F1F1F1; padding: 15px; margin: 10px 0; border-radius: 5px;">
                    <strong style="color: #434343;">Fecha:</strong> %date%
                </div>
            </div>
            <div style="text-align: center; background-color: #1D1D1B; color: #FFF; padding: 10px; border-radius: 0 0 8px 8px;">
                Desarrollado por <a href="https://econoweb.co/" style="color: #C3DFF4; text-decoration: none;">Econoweb</a>
            </div>
        </div>
    </body>
EOD;

    // Reemplazamos los marcadores con los datos reales
    $htmlBody = str_replace('%field_name%', $name, $htmlBody);
    $htmlBody = str_replace('%field_phone%', $phone, $htmlBody);
    $htmlBody = str_replace('%field_province%', $province, $htmlBody);
    $htmlBody = str_replace('%field_population%', $population, $htmlBody);
    $htmlBody = str_replace('%field_email%', $email, $htmlBody);
    $htmlBody = str_replace('%field_service%', $service, $htmlBody);
    $htmlBody = str_replace('%field_comment%', nl2br($comment), $htmlBody); // nl2br para conservar los saltos de línea del mensaje
    $htmlBody = str_replace('%post_url%', "https://econoweb.co", $htmlBody);
    $htmlBody = str_replace('%date%', date("d/m/Y H:i:s"), $htmlBody);

    // --- CONFIGURACIÓN DE LAS CABECERAS (HEADERS) ---
    // ¡ESTA PARTE ES LA CLAVE PARA ENVIAR HTML!
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    // Cabeceras adicionales
    $headers .= "From: contacto@econoweb.co\r\n"; // Usa un correo real de tu dominio
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // --- ENVIAR EL CORREO ---
    if (mail($destinatario, $asunto, $htmlBody, $headers)) {
        header("Location: gracias.html");
        exit;
    } else {
        http_response_code(500);
        echo "Oops! Algo salió mal y no pudimos enviar tu mensaje.";
        exit;
    }

} else {
    http_response_code(403);
    echo "Hubo un problema con tu envío, por favor intenta de nuevo.";
}
?>