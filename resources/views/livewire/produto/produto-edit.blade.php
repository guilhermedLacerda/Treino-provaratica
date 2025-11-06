<div class="mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">


            <form wire:submit.prevent='update'>

                <div>
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">nome</label>
                    <input type="nome" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                        wire:model='nome'>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">quantidade</label>
                    <input type="quantidade" class="form-control" id="exampleInputPassword1" wire:model='quantidade'>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">valor</label>
                    <input type="valor" class="form-control" id="exampleInputPassword1" wire:model='valor'>
                </div>
                <button type="submit" class="btn btn-primary">Editar</button>
            </form>
        </div>
    </div>
</div>
