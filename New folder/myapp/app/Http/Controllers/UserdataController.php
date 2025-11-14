<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\userdata;

class UserdataController extends Controller
{
    // Show all records
    public function index()
    {
        $users = userdata::all(); //Select * from tablename defined in model
        return view('table', compact('users'));
    }

    // Show create form
    public function create()
    {
        return view('create');
    }

    // Store new record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|numeric',
        ]);

        userdata::create([
            'name' => $validated['name'],
            'contact' => $validated['number'],
        ]);

        return redirect()->route('userdata.index')->with('success','Record added successfully!');
    }
}
