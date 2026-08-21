<?php
/**
 * Alta del primer usuario administrador.
 * -------------------------------------------------------------
 * Uso (solo desde la línea de comandos):
 *
 *     php admin/crear-admin.php <usuario> <correo>
 *
 * La contraseña se pide de forma interactiva, nunca se pasa como
 * argumento (quedaría en el historial del shell) y se guarda
 * hasheada con bcrypt mediante password_hash().
 *
 * El repositorio no incluye ninguna credencial: este script es la
 * única forma prevista de crear la primera cuenta.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Este script solo puede ejecutarse desde la línea de comandos.\n");
}

require_once __DIR__ . '/bd.php';

$usuario = $argv[1] ?? '';
$correo  = $argv[2] ?? '';

if ($usuario === '' || $correo === '') {
    fwrite(STDERR, "Uso: php admin/crear-admin.php <usuario> <correo>\n");
    exit(1);
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "El correo no es válido.\n");
    exit(1);
}

/** Lee una contraseña sin mostrarla en pantalla cuando el sistema lo permite. */
function leer_password(string $prompt): string {
    echo $prompt;
    if (DIRECTORY_SEPARATOR !== '\\' && function_exists('shell_exec')) {
        shell_exec('stty -echo 2>/dev/null');
        $valor = rtrim((string) fgets(STDIN), "\r\n");
        shell_exec('stty echo 2>/dev/null');
        echo PHP_EOL;
        return $valor;
    }
    return rtrim((string) fgets(STDIN), "\r\n");
}

$password  = leer_password('Contraseña: ');
$confirmar = leer_password('Confirmar contraseña: ');

if ($password !== $confirmar) {
    fwrite(STDERR, "Las contraseñas no coinciden.\n");
    exit(1);
}

if (strlen($password) < 12) {
    fwrite(STDERR, "La contraseña debe tener al menos 12 caracteres.\n");
    exit(1);
}

$existe = $conexion->prepare('SELECT ID FROM `tbl_usuarios` WHERE usuario = :usuario LIMIT 1');
$existe->execute([':usuario' => $usuario]);
if ($existe->fetch()) {
    fwrite(STDERR, "Ya existe un usuario con ese nombre.\n");
    exit(1);
}

$insertar = $conexion->prepare(
    'INSERT INTO `tbl_usuarios` (usuario, password, correo) VALUES (:usuario, :password, :correo)'
);
$insertar->execute([
    ':usuario'  => $usuario,
    ':password' => password_hash($password, PASSWORD_DEFAULT),
    ':correo'   => $correo,
]);

echo "Usuario \"$usuario\" creado correctamente.\n";
