<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usermodel;

class datacontroller extends Controller
{
    // Show all records
    public function index()
 {
        $users = usermodel::all(); //Select * from tablename defined in model
        return view('view', compact('users'));

       
 
    }

    // Show create form
    public function create()
    {
        return view('makeform');
    }

    // Store new record
    public function store(Request $request)
    {
          $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|numeric',
        ]);

        $data=[

            'name' => $validated['name'],
            'contact' => $validated['number'],];

        if($request->hasFile('image')){
            // dd("returned");
           $data['image']=$request->image->store('images','public');
        }

        // usermodel::create([
        //     'name' => $validated['name'],
        //     'contact' => $validated['number'],
        // ]);

        usermodel::create($data);

        return redirect()->route('usermodel.index')->with('success','Record added successfully!');
    }
 // Show edit form
    public function edit($id)
    {
        $user = usermodel::find($id);   // find user by id
        return view('edit', compact('user')); // send data to view
    }

    // Update data in database
    public function update(Request $request, $id)
    {
        $user = usermodel::find($id);

        $user->name = $request->name;
        $user->contact = $request->contact;

        $user->save(); // save changes

        return redirect()->route('usermodel.index')->with('success', 'Data updated successfully!');
    }
public function show($id){

  $user = Usermodel::findOrFail($id); // agar record nahi mila to 404
        return view('details', compact('user'));
}
public function destroy(string $id){
        // dd($id);
        $id=usermodel::destroy($id);
        return redirect()->back();
    

    } 


    }

