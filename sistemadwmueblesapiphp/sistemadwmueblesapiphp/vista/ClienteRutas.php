<?php
require_once __DIR__ . '/../controlador/ClienteControlador.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SERVER['REQUEST_URI'] === '/usuarios' || $_SERVER['REQUEST_URI'] === '/sistemadwmueblesapiphp/usuarios')) {
    header('Content-Type: application/json');
    echo json_encode(ClienteControlador::crearCliente($_POST));
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Ruta no encontrada.']);
}
