<?php
$host = "localhost";
$db = "androlag_albumclinica--nuevo"; // ← tu base de datos local
$user = "root";
$pass = ""; // ← usualmente en XAMPP no tiene contraseña
$charset = "utf8";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $conn = new PDO($dsn, $user, $pass, $options);
    echo "🔌 Conectado a la base de datos local.\n\n";
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// Resto del script (igual que antes)
$sql = "SELECT id_usuario, usuario_clave FROM usuarios";
$stmt = $conn->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll();

foreach ($usuarios as $usuario) {
    $id = $usuario['id_usuario'];
    $clave = $usuario['usuario_clave'];

    if (preg_match('/^\$2y\$/', $clave)) {
        echo "✅ Usuario ID $id ya tiene contraseña hasheada.\n";
        continue;
    }

    $hash = password_hash($clave, PASSWORD_DEFAULT);

    $update = "UPDATE usuarios SET usuario_clave = :hash WHERE id_usuario = :id";
    $updateStmt = $conn->prepare($update);
    $updateStmt->bindParam(':hash', $hash);
    $updateStmt->bindParam(':id', $id);
    $updateStmt->execute();

    echo "🔐 Usuario ID $id actualizado correctamente.\n";
}

echo "\n✅ Proceso completado en localhost.\n";
?>
