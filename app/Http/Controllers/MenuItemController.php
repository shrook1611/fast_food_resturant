<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
public function index(){

$menuitems=MenuItem::with('menu')->get();
$menuCategories=Menu::all();
return view('admin.menuitems.index',compact('menuitems','menuCategories'));

    }
public function create(){
$menuCategories=Menu::all();

return view('admin.menuitems.create',compact('menuCategories'));

}
public function store(Request $request){
$validate=$request->validate([
    'name'=>'required',
    'description'=>'required',
    'price'=>'required|numeric',
    'quantity'=>'required|integer',
    'menu_id'=>'required|exists:menus,id',
    'image'=>'required|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
]);

if ($request->hasFile('image')) {
    $validate['image'] = $request->file('image')->store('products', 'public');
}
if(strlen($validate['description'])>50){
   $validate['description']=substr($validate['description'],0,50).'...';
}
    
MenuItem::create($validate);
return redirect()->route('menuitem.index')->with('success','Menu item created successfully');
}


public function edit($id){
$menuitem=MenuItem::findOrFail($id);
$menuCategories=Menu::all();
return view('admin.menuitems.edit',compact('menuitem','menuCategories'));
}




public function update(Request $request, $id)
{
    $menuitem = MenuItem::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'menu_id' => 'required|exists:menus,id',
        // image is optional on update:
        'image' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
    ]);

    // ✅ extract only necessary fields
    $data = $request->only(['name', 'description', 'price', 'quantity', 'menu_id']);

    // ✅ handle image upload
    if ($request->hasFile('image')) {
        // delete old image
        if ($menuitem->image && Storage::disk('public')->exists($menuitem->image)) {
            Storage::disk('public')->delete($menuitem->image);
        }
        // store new image
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    // ✅ truncate description if too long
    if (strlen($data['description']) > 50) {
        $data['description'] = substr($data['description'], 0, 50) . '...';
    }

    // ✅ update in DB
    $menuitem->update($data);

    return redirect()
        ->route('menuitem.index')
        ->with('success', 'Menu item updated successfully');
}




public function delete($id){
$menuitem=MenuItem::findOrFail($id);
// delete image from storage
if ($menuitem->image && Storage::disk('public')->exists($menuitem->image)) {
    Storage::disk('public')->delete($menuitem->image);
}
$menuitem->delete();
return redirect()->route('menuitem.index')->with('success','Menu item deleted successfully');
}





















}