<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{

    public function index()
    {
        $Profiles = Profile::all();
        return response()->json($Profiles);
    }

    public function store(StoreProfileRequest $request)
    {
        $Profile = Profile::create($request->validated());
        return response()->json($Profile, 201);
    }

    public function update(UpdateProfileRequest $request, $id)
    {

        $Profile = Profile::findOrFail($id);

        $Profile->update($request->validated());
        return response()->json($Profile, 200);
    }
    public function show($id)
    {
        $Profile = Profile::where('user_id',$id)->firstOrFail();

        return response()->json($Profile, 200);
    }

    public function destroy($id)
    {
        $Profile = Profile::findOrFail($id);
        $Profile->delete();
        return response()->json(null, 204);
    }
    }
