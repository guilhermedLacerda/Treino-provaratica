<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{

    public $nome;
    public $quantidade;
    public $valor;
    public $produtoId;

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

    public function mount($id){
        $produto = Produto::find($id);
        if($produto == null){
            session()->flash('error', 'produto nao encontrado');
        } else {
            $this->nome = $produto->nome;
            $this->quantidade = $produto->quantidade;
            $this->valor = $produto->valor;
            $this->produtoId = $produto->id;
        }
    }

    public function update(){

        $this->validate();

        $produto = Produto::find($this->produtoId);
        $produto->update([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'valor' => $this->valor
        ]);

        $produto->save();
        session()->flash('message', 'produto atualizado com sucesso');
        return redirect()->route('produto.index');
    }

    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
