<?php

use Illuminate\Support\Facades\Route;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Classe;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminContactMessageController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\EspaceEleveController;
use App\Http\Controllers\EspaceProfesseurController;
use App\Http\Controllers\ProfesseurNoteController;
use App\Http\Controllers\ProfesseurAbsenceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordSetupController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $nombreEleves = Eleve::count();
    $nombreProfesseurs = Professeur::count();
    $nombreClasses = Classe::count();

    return view('welcome', compact('nombreEleves', 'nombreProfesseurs', 'nombreClasses'));
});

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:3,10')
    ->name('contact.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.authenticate');
Route::get('/password/reset/{token}', [PasswordSetupController::class, 'show'])->name('password.reset');
Route::post('/password/reset', [PasswordSetupController::class, 'update'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

Route::get('/eleve/espace', [EspaceEleveController::class, 'index'])
    ->middleware(['auth', 'eleve'])
    ->name('eleve.espace');
Route::get('/eleve/emploi-du-temps/pdf', [EspaceEleveController::class, 'pdf'])
    ->middleware(['auth', 'eleve'])
    ->name('eleve.emploi-du-temps.pdf');

Route::get('/professeur/espace', [EspaceProfesseurController::class, 'index'])
    ->middleware(['auth', 'professeur'])
    ->name('professeur.espace');
Route::get('/professeur/emploi-du-temps/pdf', [EspaceProfesseurController::class, 'pdf'])
    ->middleware(['auth', 'professeur'])
    ->name('professeur.emploi-du-temps.pdf');

Route::middleware(['auth', 'professeur'])->group(function () {
    Route::get('/professeur/notes', [ProfesseurNoteController::class, 'index'])->name('professeur.notes.index');
    Route::get('/professeur/notes/create', [ProfesseurNoteController::class, 'create'])->name('professeur.notes.create');
    Route::post('/professeur/notes', [ProfesseurNoteController::class, 'store'])->name('professeur.notes.store');
    Route::get('/professeur/notes/{id}/edit', [ProfesseurNoteController::class, 'edit'])->whereNumber('id')->name('professeur.notes.edit');
    Route::put('/professeur/notes/{id}', [ProfesseurNoteController::class, 'update'])->whereNumber('id')->name('professeur.notes.update');
    Route::delete('/professeur/notes/{id}', [ProfesseurNoteController::class, 'destroy'])->whereNumber('id')->name('professeur.notes.destroy');

    Route::get('/professeur/absences', [ProfesseurAbsenceController::class, 'index'])->name('professeur.absences.index');
    Route::get('/professeur/absences/create', [ProfesseurAbsenceController::class, 'create'])->name('professeur.absences.create');
    Route::post('/professeur/absences', [ProfesseurAbsenceController::class, 'store'])->name('professeur.absences.store');
    Route::get('/professeur/absences/{id}/edit', [ProfesseurAbsenceController::class, 'edit'])->whereNumber('id')->name('professeur.absences.edit');
    Route::put('/professeur/absences/{id}', [ProfesseurAbsenceController::class, 'update'])->whereNumber('id')->name('professeur.absences.update');
    Route::delete('/professeur/absences/{id}', [ProfesseurAbsenceController::class, 'destroy'])->whereNumber('id')->name('professeur.absences.destroy');
});

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::get('/admin/recherche', [AdminDashboardController::class, 'search'])
    ->middleware(['auth', 'admin'])
    ->name('admin.search');

Route::get('/admin/messages', [AdminContactMessageController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.messages.index');
Route::get('/admin/messages/{id}', [AdminContactMessageController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.messages.show');
Route::patch('/admin/messages/{id}/statut', [AdminContactMessageController::class, 'updateStatut'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.messages.statut.update');

Route::get('/admin/classes', [ClasseController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.index');
Route::get('/admin/classes/create', [ClasseController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.create');
Route::post('/admin/classes', [ClasseController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.store');
Route::get('/admin/classes/{id}/edit', [ClasseController::class, 'edit'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.edit');
Route::get('/admin/classes/{id}', [ClasseController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.show');
Route::put('/admin/classes/{id}', [ClasseController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.update');
Route::delete('/admin/classes/{id}', [ClasseController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.classes.destroy');

Route::get('/professeurs', [ProfesseurController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('professeurs.index');
Route::post('/professeurs/{id}/compte', [ProfesseurController::class, 'storeAccount'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('professeurs.compte.store');

Route::get('/matieres', [MatiereController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('matieres.index');
Route::get('/matieres/create', [MatiereController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('matieres.create');
Route::post('/matieres', [MatiereController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('matieres.store');
Route::get('/matieres/{id}', [MatiereController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('matieres.show');
Route::get('/matieres/{id}/edit', [MatiereController::class, 'edit'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('matieres.edit');
Route::put('/matieres/{id}', [MatiereController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('matieres.update');
Route::delete('/matieres/{id}', [MatiereController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('matieres.destroy');

Route::get('/admin/notes', [NoteController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.index');
Route::get('/admin/notes/create', [NoteController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.create');
Route::post('/admin/notes', [NoteController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.store');
Route::get('/admin/notes/{id}/edit', [NoteController::class, 'edit'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.edit');
Route::get('/admin/notes/{id}', [NoteController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.show');
Route::put('/admin/notes/{id}', [NoteController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.update');
Route::delete('/admin/notes/{id}', [NoteController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.notes.destroy');

Route::get('/admin/absences', [AbsenceController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.index');
Route::get('/admin/absences/create', [AbsenceController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.create');
Route::post('/admin/absences', [AbsenceController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.store');
Route::get('/admin/absences/{id}/edit', [AbsenceController::class, 'edit'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.edit');
Route::get('/admin/absences/{id}', [AbsenceController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.show');
Route::put('/admin/absences/{id}', [AbsenceController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.update');
Route::delete('/admin/absences/{id}', [AbsenceController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.absences.destroy');

Route::get('/admin/emploi-du-temps', [EmploiDuTempsController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.index');
Route::get('/admin/emploi-du-temps/pdf', [EmploiDuTempsController::class, 'pdf'])
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.pdf');
Route::get('/admin/emploi-du-temps/create', [EmploiDuTempsController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.create');
Route::post('/admin/emploi-du-temps', [EmploiDuTempsController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.store');
Route::get('/admin/emploi-du-temps/{id}/edit', [EmploiDuTempsController::class, 'edit'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.edit');
Route::get('/admin/emploi-du-temps/{id}', [EmploiDuTempsController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.show');
Route::put('/admin/emploi-du-temps/{id}', [EmploiDuTempsController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.update');
Route::delete('/admin/emploi-du-temps/{id}', [EmploiDuTempsController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('admin.emploi-du-temps.destroy');
Route::get('/professeurs/create', [ProfesseurController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('professeurs.create');
Route::post('/professeurs', [ProfesseurController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('professeurs.store');
Route::get('/professeurs/{id}/edit', [ProfesseurController::class, 'edit'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('professeurs.edit');
Route::get('/professeurs/{id}', [ProfesseurController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('professeurs.show');
Route::put('/professeurs/{id}', [ProfesseurController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('professeurs.update');
Route::delete('/professeurs/{id}', [ProfesseurController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth', 'admin'])
    ->name('professeurs.destroy');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/eleves', [EleveController::class, 'index'])
        ->name('admin.eleves.index');
    Route::get('/admin/eleves/create', [EleveController::class, 'create'])
        ->name('admin.eleves.create');
    Route::post('/admin/eleves', [EleveController::class, 'store'])
        ->name('admin.eleves.store');
    Route::post('/admin/eleves/{id}/compte', [EleveController::class, 'storeAccount'])
        ->whereNumber('id')
        ->name('admin.eleves.compte.store');
    Route::get('/admin/eleves/{id}/edit', [EleveController::class, 'edit'])
        ->whereNumber('id')
        ->name('admin.eleves.edit');
    Route::get('/admin/eleves/{id}', [EleveController::class, 'show'])
        ->whereNumber('id')
        ->name('admin.eleves.show');
    Route::put('/admin/eleves/{id}', [EleveController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.eleves.update');
    Route::delete('/admin/eleves/{id}', [EleveController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.eleves.destroy');
});




