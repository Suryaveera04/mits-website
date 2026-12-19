<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Homepage;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {
            $homepageData = Homepage::find(1);

            if ($homepageData) {
                DB::table('homepages')
                    ->where('id', 1)
                    ->update(['vesitor' => $homepageData->vesitor + 1]);
            }
        } catch (\Throwable $e) {
            // Allow rendering static autonomous page smoothly when DB is not yet connected
        }

        return view('staticcontent.ugc-autonomous');
    }
}
