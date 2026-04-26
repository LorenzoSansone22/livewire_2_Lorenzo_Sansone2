<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ArticleIndex;
use App\Livewire\ArticleCreate;
use App\Livewire\ArticleEdit;


Route::get('/', ArticleIndex::class)->name('article.index');


Route::get('/articoli/crea', ArticleCreate::class)->name('article.create');


Route::get('/articoli/modifica/{article}', ArticleEdit::class)->name('article.edit');