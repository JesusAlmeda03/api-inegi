<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('layouts/main', [
            'title' => 'Inicio',
            'activeSection' => 'inicio',
            'content' => view('home'),
        ]);
    }

    public function tasks(): string
    {
        return view('layouts/main', [
            'title' => 'Tareas',
            'activeSection' => 'tareas',
            'content' => view('tasks'),
        ]);
    }
}
