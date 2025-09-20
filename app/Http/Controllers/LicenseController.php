<?php

namespace App\Http\Controllers;

use App\Models\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function index()
    {
        $licenses = License::all();
        return view('dashboard', compact('licenses'));
    }

    public function create()
    {
        return view('license.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nric' => 'required|max:20',
            'name' => 'required|string|max:255',
            'license_type' => 'required|string',
            'issue_date' => 'required|date',
            'expiry_date' => 'required|date',
            'status' => 'required|in:active,expired,suspended',
        ]);

        License::create($request->all());

        return redirect()->route('license.index')->with('success', 'License created successfully.');
    }

    public function show(License $license)
    {
        return view('license.show', compact('license'));
    }

    public function edit(License $license)
    {
        return view('license.edit', compact('license'));
    }

    public function update(Request $request, License $license)
    {
        $request->validate([
            'nric' => 'required|max:20',
            'name' => 'required|string|max:255',
            'license_type' => 'required|string',
            'issue_date' => 'required|date',
            'expiry_date' => 'required|date',
            'status' => 'required|in:active,expired,suspended',
        ]);

        $license->update($request->all());

        return redirect()->route('license.index')->with('success', 'License updated successfully.');
    }

    public function destroy(License $license)
    {
        $license->delete();

        return redirect()->route('license.index')->with('success', 'License deleted successfully.');
    }
}
