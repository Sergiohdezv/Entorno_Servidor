<?php
// API de muebles: devuelve el catálogo en JSON con filtros y paginación
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');

require_once __DIR__ . '/respuestas.php';
require_once __DIR__ . '/database.php';

// Solo dejo GET, cualquier otro método da 405
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    error(405, 'METHOD_NOT_ALLOWED', 'Método no permitido');
}

$title   = $_GET['title'] ?? '';
$company = $_GET['company'] ?? '';
$price   = $_GET['price'] ?? null;

if (!is_string($title) || !is_string($company)) {
    error(400, 'INVALID_FILTER', 'Los filtros title y company deben ser texto');
}
$title   = trim($title);
$company = trim($company);

// Validación del precio
if ($price !== null && $price !== '') {
    if (!is_string($price) || !is_numeric($price)) {
        error(400, 'INVALID_PRICE', 'El precio debe ser un número');
    }
    $precioNum = (float) $price;
    if (!is_finite($precioNum) || $precioNum < 0 || $precioNum > 99999999.99) {
        error(400, 'INVALID_PRICE', 'El precio debe ser positivo y válido');
    }
    $price = number_format($precioNum, 2, '.', '');
} else {
    $price = null;
}

$page  = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$limit = filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT);

if ($page === null) {
    $page = 1;
}
if ($limit === null) {
    $limit = 10;
}

if ($page === false || $limit === false || $page < 1 || $limit < 1 || $limit > 100) {
    error(400, 'INVALID_PAGINATION', 'Paginación inválida');
}
$offset = ($page - 1) * $limit;

try {
    $conexion = conectar();

    $condiciones = [];
    $tipos = '';
    $parametros = [];

    if ($title !== '') {
        $condiciones[] = 'title LIKE ?';
        $tipos .= 's';
        $parametros[] = '%' . addcslashes($title, '%_\\') . '%';
    }
    if ($company !== '') {
        $condiciones[] = 'company = ?';
        $tipos .= 's';
        $parametros[] = $company;
    }
    if ($price !== null) {
        $condiciones[] = 'price <= CAST(? AS DECIMAL(10,2))';
        $tipos .= 's';
        $parametros[] = $price;
    }

    $where = $condiciones !== [] ? ' WHERE ' . implode(' AND ', $condiciones) : '';

    $stmt = $conexion->prepare('SELECT COUNT(*) AS total FROM mobiliario' . $where);
    if ($parametros !== []) {
        $stmt->bind_param($tipos, ...$parametros);
    }
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $sql = 'SELECT id, title, company, image, price FROM mobiliario'
         . $where . ' ORDER BY id LIMIT ? OFFSET ?';
    $stmt = $conexion->prepare($sql);

    $tiposPagina = $tipos . 'ii';
    $parametrosPagina = $parametros;
    $parametrosPagina[] = $limit;
    $parametrosPagina[] = $offset;

    $stmt->bind_param($tiposPagina, ...$parametrosPagina);
    $stmt->execute();
    $muebles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conexion->close();

    // MySQL devuelve los números como texto, los paso a número
    foreach ($muebles as $i => $m) {
        $muebles[$i]['id'] = (int) $m['id'];
        $muebles[$i]['price'] = (float) $m['price'];
    }

    responder(200, [
        'data' => $muebles,
        'pagination' => [
            'page'  => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => (int) ceil($total / $limit),
        ],
    ]);

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    error(500, 'DATABASE_ERROR', 'No se pudo completar la operación');
} catch (Throwable $e) {
    error_log($e->getMessage());
    error(500, 'INTERNAL_ERROR', 'Error interno del servidor');
}