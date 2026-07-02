<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Issue;
use Illuminate\Support\Facades\Validator;

class IssueController extends Controller
{
    public function store(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|digits:10',
            'complaint_details' => 'required|string',
            'complaint_date' => 'required|date',
            'zone' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('complaint_images', 'public');
        }

        // Store complaint
        $issue = Issue::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'complaint_details' => $request->complaint_details,
            'complaint_date' => $request->complaint_date,
            'zone' => $request->zone,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'image' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Complaint registered successfully!',
            'issue' => $issue
        ], 201);
    }
    // New index method to show all complaints for a user
    public function index($userId)
    {
        // Fetch complaints for the specified user
        $complaints = Issue::where('user_id', $userId)->get();

        // Check if complaints exist
        if ($complaints->isEmpty()) {
            return response()->json(['message' => 'No complaints found for this user.'], 404);
        }

        // Return the complaints as a JSON response
        return response()->json($complaints);
    }
}