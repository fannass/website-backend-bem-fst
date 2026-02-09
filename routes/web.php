<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use App\Livewire\Administrator\Users\UserCreate;
use App\Livewire\Administrator\Users\UserEdit;
use App\Livewire\Administrator\Users\UserList;
use App\Livewire\Administrator\Permissions;
use App\Livewire\Bem\Posts\PostList;
use App\Livewire\Bem\Posts\PostCreate;
use App\Livewire\Bem\Posts\PostEdit;
use App\Livewire\Bem\Cabinets\CabinetList;
use App\Livewire\Bem\Cabinets\CabinetCreate;
use App\Livewire\Bem\Cabinets\CabinetEdit;
use App\Livewire\Bem\Periods\PeriodList;
use App\Livewire\Bem\Organizations\OrganizationEdit;
use App\Livewire\Bem\Members\MemberList;
use App\Livewire\Bem\Members\MemberCreate;
use App\Livewire\Bem\Members\MemberEdit;
use App\Http\Controllers\SitemapController;
use Livewire\Volt\Volt;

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
require __DIR__.'/auth.php';

Route::get('/', function() {
    return redirect()->route('dashboard');
});

// Public Sitemap untuk SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::middleware(['auth'])->group(function () {

    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/profile', 'admin.profile')->name('profile');
    Volt::route('/settings', 'settings.settings')->name('settings');

    // BEM Content Management
    Route::prefix('bem')->group(function () {
        // Posts (Berita & Kegiatan)
        Route::get('/posts', PostList::class)->name('posts.index');
        Route::get('/posts/create', PostCreate::class)->name('posts.create');
        Route::get('/posts/{id}/edit', PostEdit::class)->name('posts.edit');

        // Cabinets
        Route::get('/cabinets', CabinetList::class)->name('cabinets.index');
        Route::get('/cabinets/create', CabinetCreate::class)->name('cabinets.create');
        Route::get('/cabinets/{id}/edit', CabinetEdit::class)->name('cabinets.edit');

        // Members
        Route::get('/members', MemberList::class)->name('members.index');
        Route::get('/members/create', MemberCreate::class)->name('members.create');
        Route::get('/members/{id}/edit', MemberEdit::class)->name('members.edit');

        // Periods
        Route::get('/periods', PeriodList::class)->name('periods.index');

        // Organization
        Route::get('/organization', OrganizationEdit::class)->name('organization.edit');
    });

    Route::group(
        ['prefix' => 'administrator'],
        function () {
            Route::get('/users', UserList::class)->name('users');
            Route::get('/users/create', UserCreate::class)->name('users.create');
            Route::get('/users/{id}/edit', UserEdit::class)->name('users.edit');

            Volt::route('roles', 'administrator.roles.index')->name('roles');
            Volt::route('roles/create', 'administrator.roles.create')->name('roles.create');
            Volt::route('roles/{id}/edit', 'administrator.roles.edit')->name('roles.edit');

            Route::get('/permissions', Permissions::class)->name('permissions');
        }
    );

    Route::get('lang-change',function(Request $request){
        App::setLocale($request->lang);
        session()->put('locale', $request->lang);

        return redirect()->back();
    })->name('changeLang');
});
