<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Core\Support\Panneaux;

class AujourdhuiController extends Controller
{
    public function __invoke(Panneaux $panneaux): View
    {
        return view('core::pages.aujourdhui', [
            'principaux' => $panneaux->rendre('principale'),
            'lateraux' => $panneaux->rendre('laterale'),
        ]);
    }
}
