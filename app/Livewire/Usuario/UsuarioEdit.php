<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioEdit extends Component
{
    public $email;
     public $nome;
     public $password;
     public $usuarioId;

     public function mount($usuarioId){  
 $usuario = Usuario::find($usuarioId);

$this-> email = $usuario-> email;
$this-> nome = $usuario-> nome;
$this-> password = $usuario-> password;
$this-> usuarioId = $usuario-> usuarioId;

    }

    public function update(){
       $usuario = Usuario::find($this->usuarioId);
       $usuario->update([
        'nome' => $this-> nome,
         'password' => $this-> password,
         'email' => $this-> email
       ]);
    }

   
     


    public function render()
    {
        return view('livewire.usuario.usuario-edit');
    }
}
