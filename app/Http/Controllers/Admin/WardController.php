<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ward;
use App\Models\Bed;
use Illuminate\Http\Request;


class WardController extends Controller
{
    public function index()
    {
        $wards = Ward::with('beds')->latest()->get();
        return view('admin.wards.index', compact('wards'));
       // return Inertia::render('Admin/Wards/Index', compact('wards'));
    }

    public function create()
    {
        return view('admin.wards.create');
       // return Inertia::render('Admin/Wards/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ward_name'  => 'required|string|max:255',
            'ward_type'  => 'required|in:general,icu,emergency,private',
            'total_beds' => 'required|integer|min:1',
            'status'     => 'required|in:active,inactive',
        ]);

        $ward = Ward::create($request->all());

        // Auto create beds for this ward
        for ($i = 1; $i <= $request->total_beds; $i++) {
            Bed::create([
                'ward_id'    => $ward->id,
                'bed_number' => strtoupper(substr($request->ward_name, 0, 1)) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status'     => 'available',
            ]);
        }

        return redirect()->route('admin.wards.index')
            ->with('success', 'Ward created successfully!');
    }

    public function show(Ward $ward)
    {
        $ward->load('beds');
        return view('admin.wards.show', compact('ward'));
      //  return Inertia::render('Admin/Wards/Show', compact('ward'));
    }

    public function edit(Ward $ward)
    {
        $ward->load('beds');
        return view('admin.wards.edit', compact('ward'));
       // return Inertia::render('Admin/Wards/Edit', compact('ward'));
    }

    public function update(Request $request, Ward $ward)
    {
        $request->validate([
            'ward_name' => 'required|string|max:255',
            'ward_type' => 'required|in:general,icu,emergency,private',
            'status'    => 'required|in:active,inactive',
        ]);

        $ward->update($request->only('ward_name', 'ward_type', 'status'));

        return redirect()->route('admin.wards.index')
            ->with('success', 'Ward updated successfully!');
    }

    public function destroy(Ward $ward)
    {
        $ward->beds()->delete();
        $ward->delete();
        return back()->with('success', 'Ward deleted successfully!');
    }

    // Update single bed status
    public function updateBed(Request $request, Bed $bed)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $bed->update(['status' => $request->status]);

        return back()->with('success', 'Bed status updated!');
    }
}