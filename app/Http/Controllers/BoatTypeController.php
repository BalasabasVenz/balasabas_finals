<?php

namespace App\Http\Controllers;

use App\Models\BoatType;
use Illuminate\Http\Request;

class BoatTypeController extends Controller
{
    public function index()
    {
        $boatTypes = BoatType::withCount('boats')->paginate(10);
        return view('boat_types.index', compact('boatTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:boat_types,name',
            'description' => 'nullable|string|max:255',
        ]);

        BoatType::create($validated);

        return redirect()->route('boat-types.index')->with('success', 'Boat type created successfully!');
    }

    public function update(Request $request, BoatType $boatType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:boat_types,name,' . $boatType->id,
            'description' => 'nullable|string|max:255',
        ]);

        $boatType->update($validated);

        return redirect()->route('boat-types.index')->with('success', 'Boat type updated successfully!');
    }

    public function destroy(BoatType $boatType)
    {
        $boatType->delete();
        return redirect()->route('boat-types.index')->with('success', 'Boat type moved to trash!');
    }

    public function trash()
    {
        $boatTypes = BoatType::onlyTrashed()->withCount('boats')->paginate(10);
        return view('boat_types.trash', compact('boatTypes'));
    }

    public function restore($id)
    {
        $boatType = BoatType::onlyTrashed()->findOrFail($id);
        $boatType->restore();
        return redirect()->route('trash.index')->with('success', 'Boat type restored successfully!');
    }

    public function forceDelete($id)
    {
        $boatType = BoatType::onlyTrashed()->findOrFail($id);
        $boatType->forceDelete();
        return redirect()->route('trash.index')->with('success', 'Boat type permanently deleted!');
    }
}

