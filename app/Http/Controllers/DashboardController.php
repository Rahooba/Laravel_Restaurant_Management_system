<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // عدد الكاتيجوريز
        $categoriesCount = Category::count();

        // عدد الوجبات
        $mealsCount = Meal::count();

        // // عدد اليوزرز الأدمن (لو عندك عمود role في جدول users)
        $usersCount = User::count();

        return view('dashboard', compact('categoriesCount', 'mealsCount', 'usersCount'));
    }
}
