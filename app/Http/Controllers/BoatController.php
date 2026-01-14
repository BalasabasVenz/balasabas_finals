<?php

namespace App\Http\Controllers;

use App\Models\Boat;
use App\Models\BoatType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class BoatController extends Controller
{
    public function index(Request $request)
    {
        $query = Boat::with('boatType');

        // Search functionality
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by boat type
        if ($request->filled('boat_type_id')) {
            $query->where('boat_type_id', $request->boat_type_id);
        }

        $boats = $query->paginate(10);

        // Statistics
        $totalBoats = Boat::count();
        $totalBoatTypes = BoatType::count();
        $totalTrips = Boat::sum('trips_per_day');

        $boatTypes = BoatType::all();

        return view('boats.index', compact('boats', 'boatTypes', 'totalBoats', 'totalBoatTypes', 'totalTrips'));
    }

    public function show(Boat $boat)
    {
        $boat->load('boatType');
        return view('boats.show', compact('boat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'boat_type_id' => 'nullable|exists:boat_types,id',
            'trips_per_day' => 'nullable|integer|min:0',
            'location_notes' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('boats', 'public');
        }

        Boat::create($validated);

        return redirect()->route('boats.index')->with('success', 'Boat created successfully!');
    }

    public function update(Request $request, Boat $boat)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'boat_type_id' => 'nullable|exists:boat_types,id',
            'trips_per_day' => 'nullable|integer|min:0',
            'location_notes' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($boat->photo) {
                Storage::disk('public')->delete($boat->photo);
            }
            $validated['photo'] = $request->file('photo')->store('boats', 'public');
        }

        $boat->update($validated);

        return redirect()->route('boats.index')->with('success', 'Boat updated successfully!');
    }

    public function destroy(Boat $boat)
    {
        $boat->delete();
        return redirect()->route('boats.index')->with('success', 'Boat moved to trash!');
    }

    public function removePhoto(Boat $boat)
    {
        if ($boat->photo) {
            Storage::disk('public')->delete($boat->photo);
            $boat->update(['photo' => null]);
            return response()->json(['success' => true, 'message' => 'Photo removed successfully!']);
        }
        return response()->json(['success' => false, 'message' => 'No photo to remove.'], 400);
    }

    public function trash()
    {
        $boats = Boat::onlyTrashed()->with('boatType')->paginate(10);
        return view('boats.trash', compact('boats'));
    }

    public function restore($id)
    {
        $boat = Boat::onlyTrashed()->findOrFail($id);
        $boat->restore();
        return redirect()->route('trash.index')->with('success', 'Boat restored successfully!');
    }

    public function forceDelete($id)
    {
        $boat = Boat::onlyTrashed()->findOrFail($id);
        
        // Delete photo
        if ($boat->photo) {
            Storage::disk('public')->delete($boat->photo);
        }
        
        $boat->forceDelete();
        return redirect()->route('trash.index')->with('success', 'Boat permanently deleted!');
    }

    public function exportPdf(Request $request)
    {
        $query = Boat::with('boatType');

        // If specific boat ID is provided, export only that boat
        if ($request->filled('boat_id')) {
            $boats = $query->where('id', $request->boat_id)->get();
            $filename = 'boat_' . $boats->first()->name . '_' . now()->format('Y-m-d_His') . '.pdf';
        } else {
            // Apply same filters as index
            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            if ($request->filled('boat_type_id')) {
                $query->where('boat_type_id', $request->boat_type_id);
            }

            $boats = $query->get();
            $filename = 'boats_' . now()->format('Y-m-d_His') . '.pdf';
        }

        $pdf = Pdf::loadView('boats.pdf', compact('boats'));
        
        return $pdf->download($filename);
    }
}

