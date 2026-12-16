<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->paginate(10);

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['min_order'] = $data['min_order'] ?? 0;

        Voucher::create($data);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher promo berhasil dibuat.');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $this->validated($request, $voucher->id);
        $data['is_active'] = $request->boolean('is_active');
        $data['min_order'] = $data['min_order'] ?? 0;

        $voucher->update($data);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher promo berhasil diperbarui.');
    }

    public function toggle(Voucher $voucher)
    {
        $voucher->update(['is_active' => ! $voucher->is_active]);

        return back()->with('success', 'Status voucher ' . $voucher->code . ' diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->code))]);

        return $request->validate([
            'code' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('vouchers', 'code')->ignore($ignoreId)],
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => 'required|numeric|min:1',
            'min_order' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'quota' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);
    }
}
