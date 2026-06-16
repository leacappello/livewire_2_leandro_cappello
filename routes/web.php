<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Articles\Index;
use App\Livewire\Articles\Create;
use App\Livewire\Articles\Edit;

Route::get('/', Index::class)->name('articles.index');

Route::get('/articles/create', Create::class)->name('articles.create');

Route::get('/articles/{article}/edit', Edit::class)->name('articles.edit');
