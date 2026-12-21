<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordChangeRequest;
use App\Http\Requests\Admin\ProfileUpdateImageRequest;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = User::where('id', Auth::user()->id)->first();
        return view('admin.profile.index', compact('user'));
    }


    public function profileUpdateImage(ProfileUpdateImageRequest $request)
    {
        $user = Auth::user();

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if (!empty($user->image) && $user->image !== 'null' && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $filename  = uniqid('profile_', true) . '.' . $extension;

            $path = "profiles/{$user->id}/{$filename}";
            $file->move(storage_path('app/public/profiles/' . $user->id), $filename);

            $user->update(['image' => $path]);

            return response()->json([
                'status'    => true,
                'message'   => 'You have successfully updated your profile.',
                'image_url' => asset('storage/' . $path),
            ]);
        }

        return response()->json([
            'status'    => false,
            'message'   => 'No changes were made.',
            'image_url' => $user->image ? asset('storage/' . $user->image) : null,
        ]);
    }

    public function profileUpdate(ProfileUpdateRequest $request)
    {
        $user = Auth::user();
        $status = false;
        $message = "No changes were made.";

        $updated = false;


        if ($user->name !== $request->name) {
            $user->name = $request->name;
            $updated = true;
        }
        if ($user->email !== $request->email) {
            $user->email = $request->email;
            $updated = true;
        }
        if ($user->username !== $request->username) {
            $user->username = $request->username;
            $updated = true;
        }


        if ($updated) {
            $user->save();
            $status = true;
            $message = "Profile updated successfully.";
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
            ],
        ]);
    }

    public function changePassword(PasswordChangeRequest $request)
    {
        if (!Hash::check($request->get('old_password'), Auth::user()->password)) {
            return response()->json([
                "status" => false,
                "message" => 'Old password incorrect',
            ]);
        }

        DB::transaction(function () use ($request) {
            $user = User::find(Auth::id());
            $user->password = bcrypt($request->get('new_password'));
            $user->save();
        });

        return response()->json([
            "status" => true,
            "message" => 'The password has been changed successfully',
        ]);
    }
}
