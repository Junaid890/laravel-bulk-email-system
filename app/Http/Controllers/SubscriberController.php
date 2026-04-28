<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(20);
        return view('subscribers.index', compact('subscribers'));
    }

    public function create()
    {
        return view('subscribers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:subscribers,email',
        ]);

        Subscriber::create($validated);

        return redirect()->route('subscribers.index')
            ->with('success', 'Subscriber added successfully!');
    }

    public function edit(Subscriber $subscriber)
    {
        return view('subscribers.edit', compact('subscriber'));
    }

    public function update(Request $request, Subscriber $subscriber)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:subscribers,email,' . $subscriber->id,
        ]);

        $subscriber->update($validated);

        return redirect()->route('subscribers.index')
            ->with('success', 'Subscriber updated successfully!');
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('subscribers.index')
            ->with('success', 'Subscriber deleted successfully!');
    }

    public function toggleStatus(Subscriber $subscriber)
    {
        $subscriber->update([
            'is_active' => !$subscriber->is_active,
            'unsubscribed_at' => $subscriber->is_active ? now() : null,
        ]);

        $status = $subscriber->is_active ? 'activated' : 'deactivated';
        return redirect()->route('subscribers.index')
            ->with('success', "Subscriber {$status} successfully!");
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');

        $header = fgetcsv($handle);
        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 2) {
                $email = trim($row[1]);
                $name = trim($row[0]);

                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Subscriber::firstOrCreate(
                        ['email' => $email],
                        ['name' => $name]
                    );
                    $imported++;
                } else {
                    $skipped++;
                }
            }
        }

        fclose($handle);

        return redirect()->route('subscribers.index')
            ->with('success', "Imported {$imported} subscribers. Skipped {$skipped}.");
    }
}
