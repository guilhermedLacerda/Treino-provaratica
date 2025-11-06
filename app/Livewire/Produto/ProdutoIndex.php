<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{

    public $search;
 
    protected $queryString = ['search'];

    public function render()
    {
        return view('livewire.produto.produto-index', ['produtos' => Produto::where('nome', 'like', '%'.$this->search.'%')->get()]);
    }
}
