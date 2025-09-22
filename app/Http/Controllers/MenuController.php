<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with('category')->get();
        $categories = Category::all();
        return view('menus.index', compact('menus', 'categories'));
    }

    public function store(Request $request)
    {
        $menu = Menu::create([
            'name' => $request['name'],
            'price' => $request['price'],
            'category_id' => $request['category_id']
        ]);

        return redirect()->back();
    }

    public function edit($id)
    {
        $menu = Menu::with('category')->findOrFail($id);
        $categories = Category::all();
        return view('menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update([
            'name' => $request['name'],
            'price' => $request['price'],
            'category_id' => $request['category_id']
        ]);

        return redirect()->route('menus.index');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect()->back();
    }
}
