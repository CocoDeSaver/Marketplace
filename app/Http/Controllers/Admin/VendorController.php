<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::paginate(10);
        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|min:2',
            'email'      => 'required|email|unique:vendors,email',
            'password'   => 'required|min:6',
            'store_name' => 'required|min:2',
            'phone'      => 'nullable',
            'address'    => 'nullable',
        ]);

        Vendor::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'store_name' => $request->store_name,
            'phone'      => $request->phone,
            'address'    => $request->address,
        ]);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'name'       => 'required|min:2',
            'email'      => 'required|email|unique:vendors,email,' . $vendor->id,
            'password'   => 'nullable|min:6',
            'store_name' => 'required|min:2',
            'phone'      => 'nullable',
            'address'    => 'nullable',
        ]);

        $vendor->name = $request->name;
        $vendor->email = $request->email;

        if ($request->password) {
            $vendor->password = Hash::make($request->password);
        }

        $vendor->store_name = $request->store_name;
        $vendor->phone = $request->phone;
        $vendor->address = $request->address;

        $vendor->save();

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return redirect()->back()->with('success', 'Vendor deleted.');
    }
}
