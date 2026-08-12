<?php

namespace App\Http\Controllers;

use App\Models\VehicleScan;
use App\Services\OpenAIVisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class VehicleScanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        return view('vehicle-scans.index', [
            // Each user only sees their own uploads
            'scans' => VehicleScan::where('user_id', auth()->id())
                ->when($search !== '', fn ($query) => $query->where('plate_number', 'like', "%{$search}%"))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('vehicle-scans.create');
    }

    public function store(Request $request, OpenAIVisionService $vision)
    {
        $request->validate([
            'image' => 'required|image|max:10240', // 10MB
        ]);

        // 1. Skip duplicate images (saves API calls on re-uploads).
        // Scoped globally (not per-user) so two users uploading the same
        // camera frame still only trigger one paid API call.
        $hash = hash_file('sha256', $request->file('image')->getRealPath());
        $existing = VehicleScan::where('image_hash', $hash)
            ->where('status', 'processed')
            ->first();

        if ($existing) {
            return redirect()->route('vehicle-scans.show', $existing)
                ->with('success', 'This image was already processed earlier.');
        }

        // 2. Self-imposed daily cap (app-wide) so a bug/loop can't burn your API balance
        $todayCount = VehicleScan::whereDate('created_at', today())->count();
        if ($todayCount >= config('services.openai.daily_limit', 20)) {
            return back()->withErrors(['image' => 'Daily API limit reached. Try again tomorrow.']);
        }

        $path = $request->file('image')->store('vehicle-scans', 'public');

        // 3. Resize before sending — cuts token cost significantly
    //    $this->resizeImage(Storage::path($path));

        $scan = VehicleScan::create([
            'user_id' => auth()->id(),
            'image_path' => $path,
            'image_hash' => $hash,
            'status' => 'pending',
        ]);

        try {
            // 4. Cheap call first
            $result = $vision->extractGreenBoxedPlate($path, 'high');
            $data = $result['parsed'];

            // 5. Only escalate to high-detail if genuinely needed
            if (empty($data['plate_number']) || ($data['confidence'] ?? '') === 'low') {
                $result = $vision->extractGreenBoxedPlate($path, 'high');
                $data = $result['parsed'];
            }

            $scan->update([
                'plate_number' => $data['plate_number'] ?? null,
                'vehicle_type' => $data['vehicle_type'] ?? null,
                'confidence'   => $data['confidence'] ?? null,
                'address'      => $data['address'] ?? null,
                'speed'        => $data['speed'] ?? null,
                'captured_at'  => !empty($data['captured_at'])
                    ? \Carbon\Carbon::parse($data['captured_at'])
                    : null,
                'raw_response' => $result['raw'],
                'status'       => empty($data['plate_number']) ? 'failed' : 'processed',
            ]);
        } catch (\Throwable $e) {
            $scan->update(['status' => 'failed']);
            return back()->withErrors(['image' => 'Failed to process image: ' . $e->getMessage()]);
        }

        return redirect()->route('vehicle-scans.show', $scan)
            ->with('success', 'Plate extracted: ' . ($scan->plate_number ?? 'not found'));
    }

    public function show(VehicleScan $scan)
    {
        abort_unless($scan->user_id === auth()->id(), 403);

        return view('vehicle-scans.show', compact('scan'));
    }

    public function update(Request $request, VehicleScan $scan)
    {
        abort_unless($scan->user_id === auth()->id(), 403);

        $data = $request->validate([
            'plate_number' => 'nullable|string|max:255',
            'vehicle_type' => 'nullable|string|max:255',
            'confidence' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'speed' => 'nullable|string|max:255',
            'captured_at' => 'nullable|date',
        ]);

        $scan->update($data);

        return redirect()->route('vehicle-scans.show', $scan)->with('success', 'Scan details updated.');
    }

    public function destroy(VehicleScan $scan)
    {
        abort_unless($scan->user_id === auth()->id(), 403);

        Storage::disk('public')->delete($scan->image_path);
        $scan->delete();

        return redirect()->route('vehicle-scans.index')->with('success', 'Scan deleted.');
    }

    protected function resizeImage(string $fullPath): void
    {
        $img = Image::read($fullPath);
        $img->scale(width: 1024);
        $img->save($fullPath, quality: 80);
    }
}
