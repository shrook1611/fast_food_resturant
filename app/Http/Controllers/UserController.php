<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
  public function index()
  {
     $users = User::all();
     return view('admin.user.index', compact('users'));
  }

public function create(){


return view('admin.user.create');

}
public function store(Request $request){

$validate=$request->validate([
'name'=>'required',
'email'=>'required|email|unique:users,email',
'password'=>'required|min:6',
'role'=>'required|in:admin,customer,staff',
]);
$validate['password']=Hash::make($request->password);

$user = User::create($validate);
return redirect()->route('users.index')->with('success','User created successfully.');


}

public function edit($id){
$user = User::findOrFail($id);
return view('admin.user.edit',compact('user'));
}

public function update(Request $request,$id){
$user = User::findOrFail($id);
$validate=$request->validate([
'name'=>'required',
'email'=>'required|email|unique:users,email,'.$user->id,
'role'=>'required|in:admin,customer,staff',
'password'=>'nullable|min:6',

]);
$validate['password']=Hash::make($request->password);

$user->update($validate);
return redirect()->route('users.index')->with('success','User updated successfully.');
}


public function delete($id){
    $user = User::findOrFail($id);
    $user->delete();
    return redirect()->route('users.index')->with('success','User deleted successfully.');
}















}
