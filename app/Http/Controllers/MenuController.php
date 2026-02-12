<?php

namespace App\Http\Controllers;

use App\Models\Menu; 
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(){
        $menus = Menu::all(); 
        
        return view('menu.index', compact('menus')); 
    }
    
    public function create(){
        return view('menu.create'); 
    }

    public function store(Request $req){
        $req->validate([
            'name'=>'required', 
            'price'=> 'required|numeric', 
            'quantity'=> 'required|integer', 
        ]); 

        Menu::create($req->all());
        return redirect()->route('menu.index')->with('success', 'menu created!'); 
    }

    public function edit(Menu $menu){
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $req, Menu $menu){
        $menu->update($req->all()); 
        return redirect()->route('menu.index')->with('success', 'menu updated!');
    }

    public function destroy(Menu $menu){
        $menu->delete(); 
        return redirect()->route('menu.index')->with('success', 'Menu Deleted'); 
    }
}
