<?php
/**
 * Contrôleur de base
 */
class Controller
{
    /**
     * Rend une vue dans un layout
     * @param string $view   Ex: 'dashboard/index'
     * @param array  $data   Variables à injecter
     * @param string $layout 'main' | 'auth' | 'none'
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);

        // Capturer le contenu de la vue
        ob_start();
        $viewFile = ROOT_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            echo "<p style='color:red'>Vue introuvable : $viewFile</p>";
        } else {
            require $viewFile;
        }
        $content = ob_get_clean();

        if ($layout === 'none') {
            echo $content;
            return;
        }

        $layoutFile = ROOT_PATH . '/views/layouts/' . $layout . '.php';
        require $layoutFile;
    }

    /**
     * Redirige vers une URL relative à BASE_URL
     */
    protected function redirect(string $url): never
    {
        header('Location: ' . BASE_URL . $url);
        exit();
    }

    /**
     * Réponse JSON pour les appels AJAX
     */
    protected function json(mixed $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    /**
     * Retourne une valeur POST nettoyée
     */
    protected function post(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key])) : $default;
    }

    /**
     * Retourne une valeur GET nettoyée
     */
    protected function get(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? htmlspecialchars(trim($_GET[$key])) : $default;
    }

    /**
     * Ajoute un message flash en session
     */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}
