<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:50',
            'penerima' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:30',
            'alamat' => 'required|string|max:500',
            'catatan' => 'nullable|string|max:255',
            'is_default' => 'nullable|boolean',
        ]);

        $user = auth()->user();
        $isDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'label' => $data['label'],
            'penerima' => $data['penerima'] ?? $user->name,
            'telepon' => $data['telepon'] ?? null,
            'alamat' => $data['alamat'],
            'catatan' => $data['catatan'] ?? null,
            'is_default' => $isDefault,
        ]);

        return back()->with('success', 'Alamat "' . $data['label'] . '" berhasil disimpan.');
    }

    public function setDefault(Address $address)
    {
        abort_unless($address->user_id === auth()->id(), 403);

        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Alamat utama berhasil diubah.');
    }

    public function destroy(Address $address)
    {
        abort_unless($address->user_id === auth()->id(), 403);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $replacement = auth()->user()->addresses()->latest()->first();
            if ($replacement) {
                $replacement->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Alamat dihapus.');
    }
}
