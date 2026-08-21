<?php
/**
 * Shared security helpers for the admin panel.
 * ---------------------------------------------------------------
 * - CSRF token generation / validation.
 * - Basic input sanitization helpers.
 * - Uploaded image validation (extension + MIME + size).
 * - Safe HTML/JS escaping helpers.
 */

if (session_status() === PHP_SESSION_NONE) {
    // Harden cookie/session before starting.
    $secure = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

/** Escape a string for safe HTML output. */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Escape a value for safe JavaScript context (use inside <script>). */
function jsEscape($value): string {
    return json_encode((string) $value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

/** Get (and create if needed) the current session CSRF token. */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Render a hidden CSRF input for forms. */
function csrf_input(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Validate the CSRF token from a POST request. Exits on failure. */
function csrf_validate(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !is_string($token)
        || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Error de validación CSRF. Refresca la página e inténtalo de nuevo.');
    }
}

/** Trim and cap string input to a maximum length. */
function clean_string($value, int $maxLength = 255): string {
    if (!is_string($value)) {
        return '';
    }
    $value = trim($value);
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }
    return substr($value, 0, $maxLength);
}

/** Validate a URL; returns the URL or an empty string. */
function clean_url($value): string {
    if (!is_string($value) || $value === '') {
        return '';
    }
    $value = trim($value);
    return filter_var($value, FILTER_VALIDATE_URL) ? $value : '';
}

/** Sanitize a filename — strip paths, whitelist characters. */
function safe_filename(string $name): string {
    $name = basename($name);
    $name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name) ?? 'file';
    return substr($name, 0, 120);
}

/**
 * Validate an uploaded image.
 *
 * Returns the safe stored filename on success, or null if no file was
 * submitted. Throws on validation failure.
 *
 * @throws RuntimeException
 */
function validate_image_upload(array $file, int $maxBytes = 5 * 1024 * 1024): ?string {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Error al subir el archivo (código ' . (int) $file['error'] . ').');
    }
    if ($file['size'] <= 0 || $file['size'] > $maxBytes) {
        throw new RuntimeException('El archivo excede el tamaño máximo permitido (' . ($maxBytes / 1024 / 1024) . ' MB).');
    }
    // Verify MIME by inspecting file contents.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']) ?: '';
    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedMime[$mime])) {
        throw new RuntimeException('Tipo de archivo no permitido. Sólo se aceptan JPG, PNG, GIF y WEBP.');
    }
    // Normalise the extension.
    $extension = $allowedMime[$mime];
    $base      = pathinfo(safe_filename($file['name']), PATHINFO_FILENAME);
    if ($base === '' || $base === '.') {
        $base = 'img';
    }
    return time() . '_' . $base . '.' . $extension;
}

/**
 * Get the admin directory URL base (with trailing slash).
 *
 * Examples:
 *   http://localhost/WEBSITE/admin/
 *   http://example.com/myapp/admin/
 *
 * Strategy: look for "/admin/" inside SCRIPT_NAME. Every page that loads
 * this file is served from a URL that contains "/admin/", so this is the
 * most reliable way to detect the base — it doesn't depend on
 * DOCUMENT_ROOT (which is flaky on Windows/XAMPP symlinks).
 *
 * @return string Admin URL with trailing slash
 */
function admin_url_base(): string {
    static $url_base = null;

    if ($url_base !== null) {
        return $url_base;
    }

    $scheme = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    ) ? 'https' : 'http';

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $marker = '/admin/';
    $pos    = strpos($script, $marker);

    if ($pos !== false) {
        // e.g. /WEBSITE/admin/secciones/equipo/index.php → /WEBSITE/admin/
        $webPath = substr($script, 0, $pos + strlen($marker));
    } else {
        // Fallback — try to derive from __DIR__ minus DOCUMENT_ROOT.
        $adminDir = str_replace('\\', '/', __DIR__);
        $docRoot  = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
        if ($docRoot !== '' && strpos($adminDir, $docRoot) === 0) {
            $webPath = substr($adminDir, strlen($docRoot));
        } else {
            $webPath = '/admin';
        }
        if ($webPath === '' || $webPath[0] !== '/') {
            $webPath = '/' . $webPath;
        }
        if (substr($webPath, -1) !== '/') {
            $webPath .= '/';
        }
    }

    $url_base = $scheme . '://' . $host . $webPath;
    return $url_base;
}
