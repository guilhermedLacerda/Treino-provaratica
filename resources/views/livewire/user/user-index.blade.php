<div>
    <div class="mb-3">
        <input type="text" wire:model.live='search' class="form-control">
    </div>

    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>nome</th>
                            <th>email</th>
                            <th>acoes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>

                                <th>{{ $user->id }}</th>
                                    <th>{{ $user->nome }}</th>
                                        <th>{{ $user->email }}</th>
                                            <th><a href="{{route('user.edit', $user->id)}}" class="btn btn-sm btn-info">Editar</a>
                                            <button wire:click='delete({{$user->id}})' class="btn btn-danger btn-sm">Excluir</button></th>
                                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>