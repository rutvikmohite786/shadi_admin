<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::select(['id', 'name', 'email', 'phone', 'is_active', 'is_verified', 'created_at']);
            
            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('status', function ($user) {
                    $activeClass = $user->is_active ? 'success' : 'danger';
                    $activeText = $user->is_active ? 'Active' : 'Inactive';
                    return '<span class="badge bg-' . $activeClass . '">' . $activeText . '</span>';
                })
                ->addColumn('verified', function ($user) {
                    $verifiedClass = $user->is_verified ? 'success' : 'warning';
                    $verifiedText = $user->is_verified ? 'Verified' : 'Not Verified';
                    return '<span class="badge bg-' . $verifiedClass . '">' . $verifiedText . '</span>';
                })
                ->addColumn('action', function ($user) {
                    $editBtn = '<a href="' . route('admin.users.edit', $user->id) . '" class="btn btn-sm btn-primary me-1" title="Edit"><i class="fas fa-edit"></i></a>';
                    
                    $activeBtn = $user->is_active 
                        ? '<button class="btn btn-sm btn-warning me-1 toggle-active" data-id="' . $user->id . '" title="Deactivate"><i class="fas fa-ban"></i></button>'
                        : '<button class="btn btn-sm btn-success me-1 toggle-active" data-id="' . $user->id . '" title="Activate"><i class="fas fa-check"></i></button>';
                    
                    $verifyBtn = !$user->is_verified 
                        ? '<button class="btn btn-sm btn-info toggle-verify" data-id="' . $user->id . '" title="Verify"><i class="fas fa-user-check"></i></button>'
                        : '<button class="btn btn-sm btn-secondary" disabled title="Already Verified"><i class="fas fa-user-check"></i></button>';
                    
                    return $editBtn . $activeBtn . $verifyBtn;
                })
                ->rawColumns(['status', 'verified', 'action'])
                ->make(true);
        }
        
        return view('admin.users.index');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'password' => 'nullable|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'dob' => $request->dob,
            'gender' => $request->gender,
        ];

        // Handle password update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $photo = $request->file('profile_photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('images/profile'), $photoName);
            $data['profile_photo'] = $photoName;
            
            // Delete old photo if exists
            if ($user->profile_photo && file_exists(public_path('images/profile/' . $user->profile_photo))) {
                unlink(public_path('images/profile/' . $user->profile_photo));
            }
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User status updated successfully.',
            'is_active' => $user->is_active
        ]);
    }

    /**
     * Verify user.
     */
    public function verify($id)
    {
        $user = User::findOrFail($id);
        $user->is_verified = true;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User verified successfully.'
        ]);
    }
}
