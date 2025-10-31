<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PostsController;
use App\Mail\Testmail;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Game;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\Mailer;
Route::get('/test_mail', function () {
    Mail::to('hello@example.com')->send(new Mailer());
    // of: Mail::to('admin@example.com')->send(new Mailer());
    return 'sent';
});

Route::get('/__mail_debug', fn () => response()->json([
    'default' => config('mail.default'),
    'smtp'    => config('mail.mailers.smtp'),
    'env_url' => env('MAIL_URL'),
]));

Route::get('/', [GamesController::class, 'index'])->name('home');
Route::get('/games', [GamesController::class, 'show'])->name('games.index');
Route::get('/games/{game}', [GamesController::class, 'showGame'])->name('games.show');
Route::post('/games/{game}/save', function (Game $game) {
    Auth::user()->savedGames()->syncWithoutDetaching([$game->id]); // voorkomt dubbele records
    return back()->with('status', 'saved');
})->middleware('auth')->name('games.save');
Route::delete('/games/{game}/save', function (Game $game) {
    Auth::user()->savedGames()->detach($game->id);
    return back()->with('status', 'unsaved');
})->middleware('auth')->name('games.unsave');
Route::post('/games/{gameId}/post', [GamesController::class, 'storePost'])->name('storePost');
Route::get('/posts',[PostsController::class, 'index'])->name('posts.index');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
->middleware('auth')
->name('logout');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::get('/sitemap.xml', function () {
    $sitemap = Sitemap::create()
        ->add(
            Url::create(route('home'))
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(1.0)
        )
        ->add(
            Url::create(route('posts.index'))
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.7)
        )
        ->add(Game::all())
        ->add(Post::all());

    $path = public_path('sitemap.xml');
    $sitemap->writeToFile($path);

    return response()->file($path, [
        'Content-Type' => 'application/xml',
    ]);
})->name('sitemap');

Route::get('/dev/me', function () {
    abort_unless(app()->environment('local'), 403);
    return response()->json(['id' => Auth::id()]);
});


Route::get('/dashboard', function () {
    $user = Auth::user();

    $savedGames = $user->savedGames()
        ->with(['genre','developer','platforms'])   
        ->orderByDesc('game_user.id')              
        ->get();

    return view('dashboard', [
        'user' => $user,
        'savedGames' => $savedGames,
    ]);
})->middleware(['auth','verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/posts', [PostsController::class, 'store'])->name('posts.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::get('/send-test-email',function () {
//     Mail::to('aminakhayad16@gmail.com')->send(new Testmail());
//     return 'Email sent';
// });

// Route::get('/test_mail', function () {
    
//   Mail::to("hello@example.com")->send(new Testmail());
//     return "Email sent";
// });



require __DIR__.'/auth.php';
