<?php

class App
{
    protected string $controller = "Home";
    protected string $method = "index";
    protected array $params = [];

    public function __construct()
    {
        $url = $this->getUrl();

        if (!empty($url[0])) {
            $controllerName = ucfirst($url[0]);
            $controllerFile = "../app/controllers/" . $controllerName . ".php";

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        require_once "../app/controllers/" . $this->controller . ".php";
        $controllerInstance = new $this->controller();

        if (isset($url[1]) && is_callable([$controllerInstance, $url[1]])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        $this->params = array_values($url);
        call_user_func_array([$controllerInstance, $this->method], $this->params);
    }

    private function getUrl(): array
    {
        $rawUrl = $_GET["url"] ?? "Home";
        $sanitized = filter_var(trim($rawUrl, "/"), FILTER_SANITIZE_URL);
        return $sanitized === "" ? ["Home"] : explode("/", $sanitized);
    }
}