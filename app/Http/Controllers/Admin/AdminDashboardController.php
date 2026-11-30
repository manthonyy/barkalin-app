<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientPartner;
use App\Models\CompanyContact;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $facilities = Facility::orderBy('number')->get();
        $partners = ClientPartner::orderBy('id')->paginate(4);
        $contact = CompanyContact::first();

        return view('admin.dashboard', compact('facilities', 'partners', 'contact'));
    }

    // ─── OPERATIONS / SERVICES ─────────────────────────────────────────────

    public function updateOperation(Request $request, Facility $facility)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ], [
            'image.max'   => 'Ukuran gambar operasional maksimal 1 MB!',
            'image.image' => 'File harus berupa gambar (jpeg, png, jpg, webp)!',
        ]);

        $facility->title = $request->input('title');
        $facility->description = $request->input('description');

        if ($request->hasFile('image')) {
            $old = $facility->image;
            $newPath = $request->file('image')->store('operations', 'public');
            $facility->image = $newPath;

            if ($old && str_starts_with($old, 'operations/') && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }

        $facility->save();

        return redirect()->route('admin.dashboard')->with('success', 'Operasi/Layanan ' . $facility->title . ' berhasil diperbarui!');
    }

    // ─── COMPANY PARTNERS ──────────────────────────────────────────────────

    public function storePartner(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'logo'     => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:1024',
        ], [
            'logo.required' => 'Logo partner wajib diunggah!',
            'logo.max'      => 'Ukuran logo partner maksimal 1 MB!',
            'logo.image'    => 'File harus berupa gambar!',
        ]);

        $data['logo'] = $request->file('logo')->store('partners', 'public');
        $data['sort_order'] = ClientPartner::max('sort_order') + 1;
        $data['active'] = true;

        ClientPartner::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Partner baru berhasil ditambahkan!');
    }

    public function destroyPartner(ClientPartner $partner)
    {
        if ($partner->logo && str_starts_with($partner->logo, 'partners/') && Storage::disk('public')->exists($partner->logo)) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Partner berhasil dihapus!');
    }

    // ─── CONTACT INFORMATION ───────────────────────────────────────────────

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'office_address'    => 'required|string|max:255',
            'stockpile_address' => 'required|string|max:255',
            'phone'             => 'required|string|max:50',
            'phone_tel'         => 'required|string|max:50',
            'fax'               => 'nullable|string|max:50',
            'email'             => 'required|email|max:150',
        ]);

        $contact = CompanyContact::first();
        if ($contact) {
            $contact->update($data);
        } else {
            CompanyContact::create($data);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Informasi kontak perusahaan berhasil diperbarui!');
    }
}
