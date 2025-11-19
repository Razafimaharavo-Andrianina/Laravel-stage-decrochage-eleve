<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\etudiant;

class etudiantController extends Controller
{
    protected $etu;
   /* public function __Construct(){
        $this->etu =new etudiant();
    }*/
    //manao read (all)
    public function index()
    {
        /*return $this->etu->all();*/
        return response()->json(etudiant::all());

    }

   //manao create
    public function store(Request $request)
    {
         $etu = etudiant::create($request->all());
         return response()->json($etu, 201);
    }

    //read (one)
    public function show(string $id)
    {
        return response()->json(etudiant::findOrFail($id));
    } 

    //manao update
    public function update(Request $request, string $id)
    {
        $etu = etudiant::findOrFail($id);
        $etu->update($request->all());
        return response()->json($etu, 200);
    }

    //manao delete
    public function destroy(string $id)
    {
        etudiant::destroy($id);
        return response()->json(null, 204);
    }
}
