<?php

namespace App\Http\Controllers;

use App\Models\Tentang;
use Illuminate\Http\Request;

class TentangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tentang = Tentang::firstOrFail();

        return view('pages.tentang.index', [
            'tentang' => $tentang
        ]);
    }
}
