<div>
    <input wire:model.live="search" type="search" placeholder="Pesquisar produtos por nome...">
 
    <h1>Search Results:</h1>
 
     <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    
                    <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
    </div>

                    <thead>
                        <tr>
                            <th>id</th>
                            <th>nome</th>
                            <th>quantidade</th>
                            <th>valor</th>
                            <th>ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produtos as $produto)
                            <tr>

                                <th>{{ $produto->id }}</th>
                                    <th>{{ $produto->nome }}</th>
                                        <th>{{ $produto->quantidade }}</th>
                                            <th>{{$produto->valor}}</th>
                                            <th><a href="{{route('produto.edit', $produto->id)}}" class="btn btn-sm btn-info">Editar</a>
                                            <button wire:click='delete({{$produto->id}})' class="btn btn-danger btn-sm">Excluir</button></th>
                                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>