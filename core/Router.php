<?php
/**
 * Routeur HTTP simple
 */
class Router
{
    private array $routes = [];

    public function get(string $uri, string $action): void
    {
        $this->routes[] = ['method' => 'GET', 'uri' => $uri, 'action' => $action];
    }

    public function post(string $uri, string $action): void
    {
        $this->routes[] = ['method' => 'POST', 'uri' => $uri, 'action' => $action];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Retirer le chemin de base (ex : /pfa2)
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        if ($uri === '' || $uri === false) $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['uri'] === $uri) {
                [$class, $methodName] = explode('@', $route['action']);
                $controller = new $class();
                $controller->$methodName();
                return;
            }
        }

        // 404
        http_response_code(404);
        echo '<div style="font-family:sans-serif;color:#e2e8f0;background:#0d0d1a;min-height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;">
            <h1 style="color:#6366f1;font-size:5rem;margin:0">404</h1>
            <p style="color:#94a3b8">Page introuvable</p>
            <a href="' . BASE_URL . '/dashboard" style="color:#6366f1">← Retour au tableau de bord</a>
        </div>';
    }
}
