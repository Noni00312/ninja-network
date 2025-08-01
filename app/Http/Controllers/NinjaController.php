<?php

namespace App\Http\Controllers;

use App\Models\Ninja;
use App\Models\Dojo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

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
        $dojo = Dojo::findOrFail($ninja->dojo_id);

        return view('ninjas.show',["ninja" => $ninja, "dojo" => $dojo] );
    }


    public function create() {
        $dojos = Dojo::all();

         return view('ninjas.create', ['dojos' => $dojos]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'skill' => 'required|integer|min:0|max:100',
            'bio' => 'required|string|min:20|max:1000',
            'dojo_id' => 'required|exists:dojos,id'
        ]);
        // dd ($validated);

        Ninja::create($validated);

        return redirect()->route('ninja.index');
    }

    public function destroy($id) {
        Ninja::findOrFail($id)->delete();

        return redirect()->route('ninja.index');
    }
}
