<?php
/**
 * Script de Reparo de Codificação (UTF-8)
 * Este script corrige os nomes das categorias que foram salvos como '???'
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

$repairs = [
    'tecnologia-e-programacao' => 'Tecnologia e Programação',
    'design-e-criatividade' => 'Design e Criatividade',
    'escrita-e-traducao' => 'Escrita e Tradução',
    'marketing-e-vendas' => 'Marketing e Vendas',
    'video-e-animacao' => 'Vídeo e Animação',
    'administrativo-e-suporte' => 'Administrativo e Suporte',
    'consultoria-e-juridico' => 'Consultoria e Jurídico',
    'engenharia-e-arquitetura' => 'Engenharia e Arquitetura',
    'saude-e-bem-estar' => 'Saúde e Bem-estar',
    'eventos-e-gastronomia' => 'Eventos e Gastronomia',
    'desenvolvimento-web' => 'Desenvolvimento Web',
    'seguranca-da-informacao' => 'Segurança da Informação',
    'logotipos-e-branding' => 'Logotipos e Branding',
    'ilustracao' => 'Ilustração'
];

try {
    $db = Database::getInstance();
    echo "<h1>Reparo de Codificação Workaholic</h1>";
    echo "<p>Iniciando reparo de categorias...</p>";
    
    $count = 0;
    foreach ($repairs as $slug => $name) {
        $stmt = $db->prepare("UPDATE categories SET name = ? WHERE slug = ?");
        $stmt->execute([$name, $slug]);
        if ($stmt->rowCount() > 0) {
            echo "<li style='color: green;'>Corrigido: <b>$slug</b> -> $name</li>";
            $count++;
        }
    }

    echo "<h3>Resultado: $count categorias corrigidas.</h3>";
    echo "<p>Agora verifique no site se os caracteres aparecem corretamente.</p>";
    echo "<p style='color: red;'><b>RECOMENDAÇÃO:</b> Exclua este arquivo após o uso.</p>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>Erro: " . $e->getMessage() . "</h2>";
}
