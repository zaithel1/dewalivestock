<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Livestock;
use App\Models\Category;
use App\Models\Breed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{

    public function index()
    {
        // Counts
        $userCount = User::count();
        $livestockCount = Livestock::count();
        $categoryCount = Category::count();
        $breedCount = Breed::count();

        // Livestock per Category
        $categories = Category::withCount('livestocks')->get();
        $categoriesLabels = $categories->pluck('name');
        $categoriesData = $categories->pluck('livestocks_count');

        // Users per month (last 12 months)
        $months = collect();
        $userCounts = collect();

        for ($i = 1; $i <= 12; $i++) {
            $months->push(Carbon::create()->month($i)->format('F'));
            $userCounts->push(User::whereMonth('created_at', $i)
                ->whereYear('created_at', now()->year)
                ->count());
        }

        return view('dashboard.admin', compact(
            'userCount',
            'livestockCount',
            'categoryCount',
            'breedCount',
            'categoriesLabels',
            'categoriesData',
            'months',
            'userCounts'
        ));
    }
}
