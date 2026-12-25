<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.facilities.index', [
            'facilities' => Facility::query()->latest()->get(),
            'editing' => null,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.facilities.index');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Facility::query()->create($request->validated());

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('pages.admin.facilities.index', [
            'facilities' => Facility::query()->latest()->get(),
            'editing' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($request->validated());

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
