<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('administrator/users/index');
    }

    public function add(): Response
    {
        return Inertia::render('administrator/users/add');
    }

    public function show(string $uuid): Response
    {
        return Inertia::render('administrator/users/show', ['uuid' => $uuid]);
    }
}
