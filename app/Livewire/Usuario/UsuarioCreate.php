<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioCreate extends Component
{
     public $email;
     public $nome;
     public $password;

     public function store(){
        $usuario = Usuario::create([
         'nome'=> $this -> nome,
         'email'=> $this -> email,
         'password'=> $this -> password,
        ]);
        return redirect('usuario.create') -> josn('user.index');
     }

    public function render()
    {
        return view('livewire.usuario.usuario-create');
    }
}
