<?php

namespace App\Http\Controllers;

use App\Models\Navbar;
use App\Models\NavbarItem;
use Illuminate\Http\Request;

class NavigasiYayasanController extends Controller
{
    public function getNavigationData()
    {
        $navbar = Navbar::first();
        $menuItems = NavbarItem::with(['parent', 'program', 'children'])
            ->whereNull('parent_id')
            ->where('is_active', 1)
            ->orderBy('order')
            ->get();

        return compact('navbar', 'menuItems');
    }
}