<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{

    public $nome;
    public $quantidade;
    public $valor;

    protected $rules = [
        'nome' => 'required',
        'quantidade' => 'required',
        'valor' => 'required'
    ];

    protected $messages = [
        'nome.required' => 'preencha este campo',
        'quantidade.required' => 'preencha este campo',
        'valor.required' => 'preencha este campo'
    ];

    public function store(){

        $this->validate();

        Produto::create([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'valor' => $this->valor
        ]);

        session()->flash('message', 'Produto cadastrado com sucesso');
    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
