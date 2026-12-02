<?php

class Home extends Controller
{
    public function index(): void
    {
        $this->view("home", [
            "title" => "Hotel Management System",
        ]);
    }
}