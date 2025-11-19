<?php

namespace App\Http\Controllers;

use App\Models\Famille;
use App\Models\Eleve;
use Illuminate\Http\Request;

class FamilleController extends Controller
{
     public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();

        $data = $request->all();
        $data['eleve_id'] = $eleve->id;

        $famille = Famille::updateOrCreate(
            ['eleve_id' => $eleve->id],
            $data
        );

        return response()->json($famille, 201);
    }

    public function show()
    {
        $eleve = Eleve::where('user_id', auth()->id())->first();
        if (!$eleve) {
            return response()->json(null);
        }

        $famille = Famille::where('eleve_id', $eleve->id)->first();
        return response()->json($famille);
    }

    public function update(Request $request)
    {
        $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();
        $famille = Famille::where('eleve_id', $eleve->id)->firstOrFail();
        $famille->update($request->all());
        return response()->json($famille, 200);
    }
}
