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

                <label for="exampleInputPassword1" class="form-label">Nome</label>
                <input type="text" class="form-control" id="exampleInputPassword1" wire:model='name'>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <label for="exampleInputPassword1" class="form-label">Email</label>
                <input type="text" class="form-control" id="exampleInputPassword1" wire:model='email'>
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" wire:model='password'>
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <button type="submit" class="btn btn-primary">Submit</button>

        </div>
        </form>
    </div>
</div>
</div>
