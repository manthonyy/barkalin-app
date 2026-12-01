<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientPartner;
use App\Models\CompanyContact;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'partner_search' => ['nullable', 'string', 'max:255'],
        ]);
        $partnerSearch = trim($validated['partner_search'] ?? '');

        $facilities = Facility::orderBy('number')->get();
        $partnerQuery = ClientPartner::query()->orderBy('id');

        if ($partnerSearch !== '') {
            $partnerQuery->where(function (Builder $query) use ($partnerSearch): void {
                $query->where('name', 'like', '%' . $partnerSearch . '%')
                    ->orWhere('industry', 'like', '%' . $partnerSearch . '%');
            });
        }

        $partners = $partnerQuery->paginate(4)->withQueryString();
        $contact = CompanyContact::first();

        return view('admin.dashboard', compact('facilities', 'partners', 'contact', 'partnerSearch'));
    }

    // ─── OPERATIONS / SERVICES ─────────────────────────────────────────────

    public function storeOperation(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:1024',
        ], [
            'image.required' => 'Foto wajib diunggah untuk tahap baru!',
            'image.max'      => 'Ukuran gambar operasional maksimal 1 MB!',
            'image.image'    => 'File harus berupa gambar (jpeg, png, jpg, webp)!',
        ]);

        $image = $request->file('image');
        if ($image === null) {
            throw new \LogicException('A new operation stage must include an image.');
        }

        $lastNumber = Facility::query()
            ->get(['number'])
            ->max(static fn (Facility $facility): int => (int) $facility->number);

        $data['number'] = str_pad((string) (($lastNumber ?? 0) + 1), 2, '0', STR_PAD_LEFT);
        $data['image'] = $image->store('operations', 'public');
        $data['active'] = true;

        $facility = Facility::create($data);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Tahap ' . $facility->number . ' berhasil ditambahkan!');
    }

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
        $localPhoneRule = static function (string $attribute, mixed $value, \Closure $fail): void {
            if (!is_string($value)) {
                return;
            }

            $digits = preg_replace('/\D+/', '', $value);
            if (
                preg_match('/^0[0-9\s().\-–—]{7,49}$/u', $value) !== 1
                || $digits === null
                || preg_match('/^0[0-9]{7,14}$/', $digits) !== 1
            ) {
                $fail('Nomor telepon harus menggunakan format lokal, contoh 08123456789.');
            }
        };

        $data = $request->validate([
            'office_address'    => 'required|string|max:255',
            'stockpile_address' => 'required|string|max:255',
            'phone'             => ['required', 'string', 'max:50', $localPhoneRule],
            'fax'               => 'nullable|string|max:50',
            'email'             => 'required|email|max:150',
        ]);

        $phoneDigits = preg_replace('/\D+/', '', $data['phone']);
        if ($phoneDigits === null) {
            throw new \RuntimeException('Unable to normalize the validated phone number.');
        }

        $data['phone_tel'] = '+62' . substr($phoneDigits, 1);

        $contact = CompanyContact::first();
        if ($contact) {
            $contact->update($data);
        } else {
            CompanyContact::create($data);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Informasi kontak perusahaan berhasil diperbarui!');
    }
}
