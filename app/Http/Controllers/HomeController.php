<?php
 
namespace App\Http\Controllers;
 
use App\Models\Package;
use App\Models\Tent;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
 
class HomeController extends Controller
{
    public function index(): View
    {
        $featuredPackages = Schema::hasTable('packages')
            ? Package::where('is_active', true)->orderBy('category')->orderBy('price')->take(6)->get()
            : collect();
 
        $hasTents = class_exists(Tent::class) && Schema::hasTable('tents');
        $availableTentsCount = $hasTents ? Tent::where('status', Tent::STATUS_KOSONG)->count() : 0;
        $totalTentsCount = $hasTents ? Tent::count() : 0;
 
        return view('public.home', compact('featuredPackages', 'availableTentsCount', 'totalTentsCount'));
    }
 
    public function spots(): View
    {
        return view('public.spots');
    }
 
    public function story(): View
    {
        return view('public.story');
    }
 
    public function contact(): View
    {
        return view('public.contact');
    }
}
