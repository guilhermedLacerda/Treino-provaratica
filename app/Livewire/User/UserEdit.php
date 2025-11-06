<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class UserEdit extends Component
{
    
    public $name;
    public $email;
    public $password;
    public $userId;

    public function mount($id){
        $user = User::find($id);
        if($user == null){
            session()->flash('error', 'Usuário nao encontrada');
        } else {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->password = $user->password;
            $this->userId = $user->id;
        }
    }

    public function update(){
       $user = User::find($this->userId);
       $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
       ]);

       $user->save();
       session()->flash('message', 'Usuário atualizado com sucesso');
    }

    public function render()
    {
        return view('livewire.user.user-edit');
    }
}
