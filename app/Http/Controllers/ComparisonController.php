<?php

namespace App\Http\Controllers;

use App\Models\ComparisonSession;
use App\Models\ComparisonImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComparisonController extends Controller
{
    /**
     * Display a listing of comparison sessions.
     */
    public function index()
    {
        $sessions = ComparisonSession::where('user_id', Auth::id())
            ->with('images')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('comparison.index', compact('sessions'));
    }

    /**
     * Show the form for creating a new comparison session.
     */
    public function create()
    {
        return view('comparison.create');
    }

    /**
     * Store a newly created comparison session.
     */
    public function store(Request $request)
    {
        $request->validate([
            'session_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'product_names.*' => 'nullable|string|max:255',
            'alt_texts.*' => 'nullable|string|max:255',
        ]);

        // Create comparison session
        $session = ComparisonSession::create([
            'user_id' => Auth::id(),
            'session_name' => $request->session_name,
            'notes' => $request->notes,
            'status' => 'active'
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                if ($image && $image->isValid()) {
                    $path = $image->store('comparison-images', 'public');
                    
                    ComparisonImage::create([
                        'comparison_session_id' => $session->id,
                        'image_path' => $path,
                        'position' => $index,
                        'product_name' => $request->product_names[$index] ?? null,
                        'alt_text' => $request->alt_texts[$index] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('comparison.show', $session)
            ->with('success', 'Comparison session created successfully!');
    }

    /**
     * Display the specified comparison session.
     */
    public function show(ComparisonSession $comparison)
    {
        // Check if user owns this session or is admin
        if ($comparison->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Access denied.');
        }

        $comparison->load('images');
        $images = $comparison->images->sortBy('position');

        return view('comparison.show', compact('comparison', 'images'));
    }

    /**
     * Show the form for editing the specified comparison session.
     */
    public function edit(ComparisonSession $comparison)
    {
        // Check if user owns this session or is admin
        if ($comparison->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Access denied.');
        }

        $comparison->load('images');
        $images = $comparison->images->sortBy('position');

        return view('comparison.edit', compact('comparison', 'images'));
    }

    /**
     * Update the specified comparison session.
     */
    public function update(Request $request, ComparisonSession $comparison)
    {
        // Check if user owns this session or is admin
        if ($comparison->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'session_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'product_names.*' => 'nullable|string|max:255',
            'alt_texts.*' => 'nullable|string|max:255',
            'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update session details
        $comparison->update([
            'session_name' => $request->session_name,
            'notes' => $request->notes,
        ]);

        // Update existing images
        if ($request->has('image_ids')) {
            foreach ($request->image_ids as $index => $imageId) {
                $image = ComparisonImage::find($imageId);
                if ($image && $image->comparison_session_id === $comparison->id) {
                    $image->update([
                        'product_name' => $request->product_names[$index] ?? null,
                        'alt_text' => $request->alt_texts[$index] ?? null,
                    ]);
                }
            }
        }

        // Handle new image uploads
        if ($request->hasFile('new_images')) {
            $currentPosition = $comparison->images()->max('position') ?? -1;
            
            foreach ($request->file('new_images') as $index => $image) {
                if ($image && $image->isValid()) {
                    $path = $image->store('comparison-images', 'public');
                    $currentPosition++;
                    
                    ComparisonImage::create([
                        'comparison_session_id' => $comparison->id,
                        'image_path' => $path,
                        'position' => $currentPosition,
                        'product_name' => $request->new_product_names[$index] ?? null,
                        'alt_text' => $request->new_alt_texts[$index] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('comparison.show', $comparison)
            ->with('success', 'Comparison session updated successfully!');
    }

    /**
     * Remove the specified comparison session.
     */
    public function destroy(ComparisonSession $comparison)
    {
        // Check if user owns this session or is admin
        if ($comparison->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Access denied.');
        }

        // Delete associated images from storage
        foreach ($comparison->images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $comparison->delete();

        return redirect()->route('comparison.index')
            ->with('success', 'Comparison session deleted successfully!');
    }

    /**
     * Delete a specific image from comparison session.
     */
    public function deleteImage(ComparisonSession $comparison, ComparisonImage $image)
    {
        // Check if user owns this session or is admin
        if ($comparison->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Access denied.');
        }

        // Check if image belongs to this session
        if ($image->comparison_session_id !== $comparison->id) {
            abort(404, 'Image not found.');
        }

        // Delete image from storage
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()->route('comparison.edit', $comparison)
            ->with('success', 'Image deleted successfully!');
    }

    /**
     * Reorder images in comparison session.
     */
    public function reorderImages(Request $request, ComparisonSession $comparison)
    {
        // Check if user owns this session or is admin
        if ($comparison->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'image_order' => 'required|array',
            'image_order.*' => 'required|integer|exists:comparison_images,id'
        ]);

        foreach ($request->image_order as $position => $imageId) {
            ComparisonImage::where('id', $imageId)
                ->where('comparison_session_id', $comparison->id)
                ->update(['position' => $position]);
        }

        return response()->json(['success' => true]);
    }
}
