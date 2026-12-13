<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\Tent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
 
class PackageController extends Controller
{
    /**
     * Publik: Katalog Paket Wisata (Camping Ground & Outbound Gathering)
     */
    public function catalog(Request $request): View
    {
        $category = $request->query('category', 'all');
        $search = $request->query('q');
 
        $query = Package::where('is_active', true);
 
        if (in_array($category, [Package::CATEGORY_CAMPING, Package::CATEGORY_OUTBOUND], true)) {
            $query->where('category', $category);
        }
 
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
 
        $packages = $query->orderBy('category')->orderBy('price')->get();
 
        return view('packages.catalog', compact('packages', 'category', 'search'));
    }
 
    /**
     * Publik: Detail Paket & Cek Ketersediaan Tanggal
     */
    public function show(Request $request, Package $package): View
    {
        $checkDate = $request->query('date', now()->addDay()->toDateString());
 
        $totalUsableTents = Tent::where('status', '!=', Tent::STATUS_MAINTENANCE)->count();
 
        $bookingQuery = Reservation::whereIn('status', [
            Reservation::STATUS_MENUNGGU_VERIFIKASI,
            Reservation::STATUS_DISETUJUI,
            Reservation::STATUS_CHECK_IN,
        ])
            ->whereHas('package', function ($q) use ($package) {
                $q->where('category', $package->category);
            });
 
        if ($package->isOutbound()) {
            $bookingQuery->whereDate('check_in_date', $checkDate);
        } else {
            // Camping Ground: tenda terpakai bila tanggal cek berada di antara check-in (inklusif) s/d sebelum check-out
            $bookingQuery->whereDate('check_in_date', '<=', $checkDate)
                ->where(function ($q) use ($checkDate) {
                    $q->whereDate('check_out_date', '>', $checkDate)
                        ->orWhere(function ($fallback) use ($checkDate) {
                            $fallback->whereNull('check_out_date')
                                ->whereDate('check_in_date', $checkDate);
                        });
                });
        }
 
        $activeBookingsOnDate = $bookingQuery->count();
 
        if ($package->isOutbound()) {
            $maxDailyOutbound = 5; // Maksimal 5 rombongan kunjungan harian per hari
            $remainingSlots = max(0, $maxDailyOutbound - $activeBookingsOnDate);
            $availabilityLabel = $remainingSlots > 0
                ? "Tersedia ({$remainingSlots} kuota rombongan harian tersisa, tanpa lahan tenda)"
                : 'Kuota rombongan untuk tanggal ini penuh';
        } else {
            $remainingSlots = max(0, $totalUsableTents - $activeBookingsOnDate);
            $availabilityLabel = $remainingSlots > 0
                ? "Tersedia ({$remainingSlots} dari {$totalUsableTents} lahan tenda siap pakai)"
                : 'Semua lahan tenda penuh pada tanggal ini';
        }
 
        $isAvailable = $remainingSlots > 0;
 
        $relatedPackages = Package::where('is_active', true)
            ->where('id', '!=', $package->id)
            ->where('category', $package->category)
            ->take(3)
            ->get();
 
        return view('packages.show', compact(
            'package',
            'checkDate',
            'remainingSlots',
            'availabilityLabel',
            'isAvailable',
            'relatedPackages'
        ));
    }
 
    /**
     * Internal (Admin/Management): Manajemen Paket Wisata
     */
    public function index(Request $request): View
    {
        $category = $request->query('category', 'all');
        $query = Package::withCount('reservations')->latest();
 
        if (in_array($category, [Package::CATEGORY_CAMPING, Package::CATEGORY_OUTBOUND], true)) {
            $query->where('category', $category);
        }
 
        $packages = $query->get();
 
        return view('packages.index', compact('packages', 'category'));
    }
 
    public function create(): View
    {
        return view('packages.create');
    }
 
    public function store(StorePackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
 
        $facilities = collect(preg_split('/\r\n|\r|\n/', (string) ($data['facilities_text'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
 
        $imagePath = $data['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $stored = $request->file('image_file')->store('packages', 'public');
            $imagePath = asset('storage/' . $stored);
        }
 
        Package::create([
            'name' => $data['name'],
            'category' => $data['category'],
            'description' => $data['description'],
            'facilities' => $facilities,
            'price' => $data['price'],
            'duration' => $data['duration'],
            'min_capacity' => $data['min_capacity'],
            'max_capacity' => $data['max_capacity'],
            'check_in_time' => $data['check_in_time'],
            'check_out_time' => $data['check_out_time'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);
 
        return redirect()->route('internal.packages.index')
            ->with('success', 'Paket wisata baru berhasil ditambahkan.');
    }
 
    public function edit(Package $package): View
    {
        return view('packages.edit', compact('package'));
    }
 
    public function update(UpdatePackageRequest $request, Package $package): RedirectResponse
    {
        $data = $request->validated();
 
        $facilities = collect(preg_split('/\r\n|\r|\n/', (string) ($data['facilities_text'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
 
        $imagePath = $package->image;
        if ($request->hasFile('image_file')) {
            $stored = $request->file('image_file')->store('packages', 'public');
            $imagePath = asset('storage/' . $stored);
        } elseif (! empty($data['image_url'])) {
            $imagePath = $data['image_url'];
        }
 
        $package->update([
            'name' => $data['name'],
            'category' => $data['category'],
            'description' => $data['description'],
            'facilities' => $facilities,
            'price' => $data['price'],
            'duration' => $data['duration'],
            'min_capacity' => $data['min_capacity'],
            'max_capacity' => $data['max_capacity'],
            'check_in_time' => $data['check_in_time'],
            'check_out_time' => $data['check_out_time'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);
 
        return redirect()->route('internal.packages.index')
            ->with('success', 'Data paket wisata berhasil diperbarui.');
    }
 
    public function destroy(Package $package): RedirectResponse
    {
        if ($package->reservations()->exists()) {
            $package->update(['is_active' => false]);
 
            return redirect()->route('internal.packages.index')
                ->with('warning', 'Paket memiliki riwayat reservasi sehingga tidak dihapus permanen, melainkan dinonaktifkan dari katalog.');
        }
 
        $package->delete();
 
        return redirect()->route('internal.packages.index')
            ->with('success', 'Paket wisata berhasil dihapus.');
    }
}
