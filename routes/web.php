<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ==================== PUBLIC ROUTES ====================
// Support both GET and POST for login
Route::match(['get', 'post'], '/login', App\Livewire\Auth\Login::class)->name('login');

Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// ==================== PROTECTED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - accessible to all authenticated users
    Route::get('/', App\Livewire\Dashboard\MainDashboard::class)->name('home');
    Route::get('/dashboard', App\Livewire\Dashboard\MainDashboard::class)->name('dashboard');
    Route::get('/stats', App\Livewire\Dashboard\StatsDashboard::class)->name('stats.index');

    // Module 1-2: Links
    Route::get('/links', App\Livewire\Links\LinkDirectory::class)->name('links.index');
    Route::get('/passwords', App\Livewire\Links\PasswordVault::class)
        ->name('passwords.index')
        ->middleware('can:passwords.view');

    // Module 3: Presentations
    Route::get('/presentations', App\Livewire\Presentations\PresentationList::class)->name('presentations.index');

    // Module 4: Offers
    Route::get('/offers', App\Livewire\Offers\OfferList::class)
        ->name('offers.index')
        ->middleware('can:offers.view');

    // Module 5: Calculators
    Route::get('/calculators', App\Livewire\Calculators\CalculatorDirectory::class)->name('calculators.index');

    // Module 6: Documents
    Route::get('/documents', App\Livewire\Documents\DocumentManager::class)
        ->name('documents.index')
        ->middleware('can:documents.view');

    // Module 7: Debit Notes
    Route::get('/debit-notes', App\Livewire\DebitNotes\DebitNoteList::class)
        ->name('debit-notes.index')
        ->middleware('can:debit_notes.view');

    // Module 8: Marketing
    Route::get('/marketing', App\Livewire\Marketing\MarketingDashboard::class)->name('marketing.index');

    // Module 12: Library
    Route::get('/library', App\Livewire\Library\LibraryManager::class)->name('library.index');

    // Module 14: FPG Directory
    Route::get('/fpg-directory', App\Livewire\FpgDirectory\EmployeeList::class)->name('fpg-directory.index');

    // Module 16-20: Content Pages
    Route::get('/content/{slug}', App\Livewire\Content\PageViewer::class)->name('content.page');

    // Module 21: Pay Accounts
    Route::get('/pay-accounts', App\Livewire\PayAccounts\PayAccountList::class)->name('pay-accounts.index');

    // Module 23: ZK Contacts
    Route::get('/zk-contacts', App\Livewire\ZkContacts\ContactList::class)->name('zk-contacts.index');

    // Module 25: Consultants
    Route::get('/consultants', App\Livewire\Consultants\ConsultantList::class)->name('consultants.index');

    // Module 26: Clients
    Route::get('/clients', App\Livewire\Clients\ClientList::class)
        ->name('clients.index')
        ->middleware('can:clients.view');

    // Module 27: Commissions
    Route::get('/commissions', App\Livewire\Commissions\CommissionList::class)
        ->name('commissions.index')
        ->middleware('can:commissions.view');

    // Module 28: Policies
    Route::get('/policies', App\Livewire\Policies\PolicyList::class)->name('policies.index');

    // Sprint 2: Reviews
    Route::get('/reviews', App\Livewire\Reviews\ReviewList::class)->name('reviews.index');

    // Sprint 3: Audit Logs (admin only)
    Route::get('/audit-logs', App\Livewire\Audit\AuditLogViewer::class)
        ->name('audit-logs.index')
        ->middleware('can:audit.view');

    // Sprint 3: Users (admin only)
    Route::get('/users', App\Livewire\Users\UserList::class)
        ->name('users.index')
        ->middleware('can:users.manage');

    // Sprint 3: Roles (admin only)
    Route::get('/roles', App\Livewire\Roles\RoleList::class)
        ->name('roles.index')
        ->middleware('can:roles.view');
});
