<?php
define('ROOT', dirname(__DIR__));

// Autoload
spl_autoload_register(function ($class) {
    $paths = [
        ROOT . '/controllers/' . $class . '.php',
        ROOT . '/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Pega a URL amigável
$url = $_GET['url'] ?? 'home/index'; // default: home/index
$url = trim($url, '/'); // remove barras no começo e fim
$parts = explode('/', $url);

$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) : 'Home';
$actionName     = $parts[1] ?? 'index';

$controllerClass = $controllerName . 'Controller';

// Chama o controller e ação
if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        echo "Erro: método <b>$actionName</b> não encontrado.";
    }
} else {
    echo "Erro: controller <b>$controllerClass</b> não encontrado.";
}
