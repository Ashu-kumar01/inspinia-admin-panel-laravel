<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::redirect('/index', '/', 301);

foreach (config('inspinia.pages', []) as $page) {
    Route::get('/' . $page, [PageController::class, 'show'])
        ->defaults('page', $page)
        ->name($page);
}

Route::get('/{page}.html', function (string $page) {
    if (in_array($page, ['index', 'index-2'], true)) {
        return redirect()->route('home', [], 301);
    }

    $aliases = [
        'file-manager' => 'apps-file-manager',
        'apps-users-profile' => 'pages-profile',
        'chat' => 'apps-chat',
        'contacts' => 'apps-users-contacts',
        'article' => 'apps-blog-article',
    ];

    $target = $aliases[$page] ?? $page;

    return in_array($target, config('inspinia.pages', []), true)
        ? redirect()->route($target, [], 301)
        : abort(404);
})->where('page', '[a-zA-Z0-9_-]+');
