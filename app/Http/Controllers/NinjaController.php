<?php

namespace App\Http\Controllers;

use App\Models\Ninja;
use Illuminate\Http\Request;

class NinjaController extends Controller
{
    public function index()
    {
        //return view with ninja collections in descending order newest first
        $ninjas = Ninja::orderBy("created_at","desc")->paginate(10);

        return view("ninjas.index", ['ninjas' => $ninjas]);
    }

    public function show($id) {
 
        $ninja = Ninja::findOrFail($id);

        return view('ninjas.show',["ninja" => $ninja] );
    }


    public function create() {
         return view('ninjas.create');
    }
}
