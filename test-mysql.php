<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ruta_rieles_flores', 'root', '');
    echo "✅ Conexión a MySQL 8.0 EXITOSA!<br>";
    
    // Probar consulta
    $stmt = $pdo->query("SHOW TABLES");
    $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "✅ Tablas encontradas: " . implode(', ', $tablas);
    
} catch (PDOException $e) {
    echo "❌ Error MySQL: " . $e->getMessage() . "<br>";
    echo "Código: " . $e->getCode();
}
?>
