<?php
require_once __DIR__ . '/../modelo/ClienteModelo.php';

class ClienteControlador {
    public static function crearCliente($data) {
        $doc = $data['t1'] ?? null;
        $name = $data['t2'] ?? null;
        $tel = $data['t3'] ?? null;
        $email = $data['t4'] ?? null;
        $contra = $data['t5'] ?? null;

        if (!$doc || !$name || !$tel || !$email || !$contra) return ['error' => 'Todos los campos son obligatorios.'];
        if (!preg_match('/^\d{8,10}$/', $doc)) return ['error' => 'La identificación debe tener entre 8 y 10 dígitos.'];
        if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{3,100}$/', $name)) return ['error' => 'Nombres inválidos.'];
        if (!preg_match('/^\d{10}$/', $tel)) return ['error' => 'El teléfono debe tener exactamente 10 dígitos.'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 200) return ['error' => 'Correo inválido.'];
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $contra)) return ['error' => 'Contraseña débil.'];

        try {
            $result = ClienteModelo::crearClientes($doc, $name, $tel, $email, $contra);
            return ['mensaje' => 'Usuario creado', 'id' => $result['insertId']];
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return ['error' => 'Ya existe un usuario con estos datos.', 'sugerencia' => 'Intenta recuperar la cuenta.'];
            }
            return ['error' => 'Error inesperado: ' . $e->getMessage()];
        }
    }
}
