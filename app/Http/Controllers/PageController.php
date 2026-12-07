<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewContract;

class PageController extends Controller
{
    /**
     * Render the main Projects Dashboard page.
     */
    public function index(): ViewContract
    {
        return view('pages.index');
    }

    /**
     * Render a static Inspinia page view by slug.
     */
    public function show(string $page): ViewContract
    {
        $view = 'pages.' . $page;

        abort_unless(View::exists($view), 404);

        return view($view);
    }
}
