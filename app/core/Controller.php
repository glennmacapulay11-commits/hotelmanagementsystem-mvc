<?php

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $file = "../app/views/" . $view . ".php";

        if (file_exists($file)) {
            include_once $file;
        } else {
            http_response_code(404);
            die("Page not found");
        }
    }
}