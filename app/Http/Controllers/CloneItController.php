<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CloneItController extends Controller
{
    public function show(Request $request, ?string $path = null)
    {
        $path = trim((string) $path, '/');

        if ($path === '') {
            return view('cloneit.home', [
                'pageTitle' => 'Casper N’drih | CV & Portfolio',
                'pageDescription' => 'Full-stack developer and IT infrastructure professional in Papua New Guinea.',
            ]);
        }

        if ($path === 'view-cv') {
            return redirect()->away('https://casper-cv.vercel.app/view-cv');
        }

        // The former CloneIT marketing routes are no longer part of this site.
        abort(404);
    }
}
