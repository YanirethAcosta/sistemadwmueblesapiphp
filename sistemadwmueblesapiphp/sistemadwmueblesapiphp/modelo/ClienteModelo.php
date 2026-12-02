<?php
require_once __DIR__ . '/bd/conexion.php';

class ClienteModelo {
    public static function crearClientes($doc, $name, $tel, $email, $contra) {
        $conn = Conexion::conectar();
        $stmt = $conn->prepare("INSERT INTO usuarios (documento, nombres, telefono, correo, contrasena) VALUES (?, ?, ?, ?, ?)");
        $hash = password_hash($contra, PASSWORD_BCRYPT);
        $stmt->execute([$doc, $name, $tel, $email, $hash]);
        return ['insertId' => $conn->lastInsertId()];
    }
}
