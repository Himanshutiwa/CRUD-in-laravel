<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\registration;
use Illuminate\Auth\Events\Validated;

class FormController extends Controller
{
    // public function welcome() {
    //     return view('welcome');
    // }
// insert the data and validate the user detials
    public function welcome(Request $req) {
        if ($req->isMethod('post')) {
            $req->validate([
                'name'     => 'required',
                'email'    => 'required|email|unique:registrations,email',
                'password' => 'required|min:8',
                'phone'    => 'required',
                'city'     => 'required',
            ]);

            // 3. Use the Model, not the Event class
            $user = new registration();
            $user->name = $req->name;
            $user->email = $req->email;
            $user->password = Hash::make($req->password);
            $user->phone = $req->phone;
            $user->city = $req->city;
            $user->save();

            return redirect()->back()->with('success', 'Data Inserted Successfully');
        }

        return view('welcome');
    }
    // fetch the user data
    public function getData(){
        $data = registration::orderBy('id','DESC')->get();
        return view('table',['record'=>$data]);

    }
    // Update the table
  public function dataEdit(Request $req, $id)
{
    $data = registration::findOrFail($id); // findOrFail behtar hai agar ID na mile

    if($req->isMethod('post'))
    {
        $req->validate([
            'name'  => 'required',

            'email' => 'required|email|unique:registrations,email,' . $id,
            'phone' => 'required',
            'city'  => 'required'
        ]);

        $data->name = $req->name;
        $data->email = $req->email;
        $data->phone = $req->phone;
        $data->city = $req->city;
        $data->save();

        // Fix 2: 'getData' route par redirect karein
        return redirect()->route('getData')->with('success', 'Data Updated Successfully');
    }
    else {
        return view('update', compact('data'));
    }
}
    //delete user data

     public function delete($id)
{
    $data = registration::find($id);

    if ($data) {
        $data->delete();
       
        return redirect()->back()->with('success', 'Data Deleted Successfully');
    }

    return redirect()->back()->with('error', 'Record not found!');
}
}
