<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\User\UserCreate;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', Login::class)->name('login');
Route::get('dashboard', Dashboard::class)->middleware('auth')->name('dashboard');
Route::get('usuario/create', UserCreate::class)->name('user.create');
Route::get('user/edit/{id}', UserEdit::class)->middleware('auth')->name('user.edit');

Route::get('/user', UserIndex::class)->middleware('auth')->name('user.index');


Route::get('produto/create', ProdutoCreate::class)->name('produto.create');

Route::get('produto/index', ProdutoIndex::class)->name('produto.index');

Route::get('produto/edit/{id}', ProdutoEdit::class)->name('produto.edit');