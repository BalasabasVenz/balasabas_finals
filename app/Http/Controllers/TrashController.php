<?php

namespace App\Http\Controllers;

use App\Models\Boat;
use App\Models\BoatType;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function index()
    {
        $boats = Boat::onlyTrashed()->with('boatType')->paginate(10, ['*'], 'boats_page');
        $boatTypes = BoatType::onlyTrashed()->withCount('boats')->paginate(10, ['*'], 'types_page');
        
        return view('trash.index', compact('boats', 'boatTypes'));
    }
}
