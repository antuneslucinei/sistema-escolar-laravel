<?php

use App\Http\Controllers\DashBoardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\TipoConteudoController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\ConteudoController;
use App\Http\Controllers\DisciplinaController;

Route::match(['get', 'post'], '/', function () {
    return view('welcome');
});

// 🔥 Dashboard
Route::get('/dashboard', [DashBoardController::class, 'index']);

// 🔥 Nested (disciplina de cursos)
Route::get('/curso/disciplinas/{id}', [CursoController::class, 'disciplinas'])->name('curso.disciplinas');
Route::post('/curso/adddisciplinas', [CursoController::class, 'adddisciplinas'])->name('curso.adddisciplinas');

// 🔥 Nested (cursos)
Route::resource('/curso', CursoController::class);



// 🔥 Nested (conteúdos do tipo de conteúdo)
Route::resource('/tipo_conteudo', TipoConteudoController::class);

// 🔥 Nested (conteúdos do cargo)
Route::resource('/cargo', CargoController::class);

// 🔥 Nested (conteúdos da disciplina)
Route::get('/disciplina/conteudos/{id}', [DisciplinaController::class, 'conteudos'])->name('disciplina.conteudos');
Route::post('/disciplina/addconteudos', [DisciplinaController::class, 'addconteudos'])->name('disciplina.addconteudos');

// 📚 Disciplina
Route::resource('/disciplina', DisciplinaController::class);



