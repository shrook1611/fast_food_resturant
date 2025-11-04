<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menucategory = Menu::all();
        return view('admin.menucategory.index', compact('menucategory'));
    }

    public function create(){

return View('admin.menucategory.create');
    }
    public function store(Request $request){
$request->validate([
    'name'=>'required',
]);
Menu::create($request->all());
return redirect()->route('menucategory.index')->with('success','Menu Category created successfully.');


    }

    public function edit($id){
  $menucategory = Menu::find( $id );
        return view('admin.menucategory.edit', compact('menucategory'));


    }

public function update(Request $request, $id){

$menucategory = Menu::findOrFail($id);
$request->validate([
    'name'=>'required',
]);
$menucategory->update($request->all());
return redirect()->route('menucategory.index')->with('success','Menu Category updated successfully.');

}


public function delete($id){
    $menucategory = Menu::findOrFail($id);
    $menucategory->delete();
    return redirect()->route('menucategory.index')->with('success','Menu Category deleted successfully.');
}









}







