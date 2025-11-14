<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;

class productcontroller extends Controller
{
    
    public function index()
    {
        $users = product::all(); //Select * from tablename defined in model
        return view('table', compact('users'));
    }

   //show create form
    public function create()
    {
      return view('create');  
    }

   
    public function store(Request $request)
    {
         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|numeric',
            'email' => 'required|string'
             ]);

               product::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact' => $validated['number'],
        ]);
        return redirect()->route('product.index')->with('success','Record added successfully!');
    }

}
