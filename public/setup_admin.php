<?php
/**
 * Script temporário para criar um usuário Administrador.
 * Acesse via navegador: http://localhost:PORTA/setup_admin.php
 */

define('ROOT', dirname(__DIR__));
define('APP_PATH', ROOT . '/app');

// Autoload básico
spl_autoload_register(function($class){
    $class = ltrim($class, '\\');
    $paths = [
        APP_PATH . '/core/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) { require_once $file; return; }
    }
});

require_once APP_PATH . '/core/Env.php';
Env::load(ROOT . '/.env');

try {
    $db = Database::getInstance();
    
    $email = 'admin@admin.com';
    $password = 'admin123';
    $firstName = 'Admin';
    $lastName = 'Workaholic';
    $username = 'admin' . rand(100, 999);
    
    // Verifica se já existe
    $exists = $db->query("SELECT id FROM users WHERE email = '$email'")->fetch();
    
    if ($exists) {
        // Apenas garante que seja Super Admin
        $db->query("UPDATE users SET role_id = 1 WHERE email = '$email'");
        echo "<h1>Usuário já existia!</h1>";
        echo "<p>Sua conta <b>$email</b> agora é <b>Super Admin</b>.</p>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (role_id, first_name, last_name, username, email, password_hash, account_type) 
                VALUES (1, '$firstName', '$lastName', '$username', '$email', '$hash', 'company')";
        $db->query($sql);
        echo "<h1>Admin criado com sucesso!</h1>";
    }

    echo "<h3>Credenciais de Acesso:</h3>";
    echo "<ul>";
    echo "<li><b>URL:</b> /auth/login</li>";
    echo "<li><b>Email:</b> $email</li>";
    echo "<li><b>Senha:</b> $password</li>";
    echo "</ul>";
    echo "<p style='color:red;'><b>AVISO:</b> Exclua este arquivo (public/setup_admin.php) após o uso!</p>";

} catch (Exception $e) {
    echo "<h1>Erro:</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
