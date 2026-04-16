<?php

use App\Livewire\Usuario\UsuarioCreate;
use Illuminate\Support\Facades\Route;
Route::get('login/user', UsuarioCreate::class)->name('usuario.create');
