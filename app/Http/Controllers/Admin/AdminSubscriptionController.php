<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;

class AdminSubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with('user')
            ->latest('created_at')
            ->paginate(15);
        $totalRevenue = Subscription::sum('amount');

        return view('admin.subscriptions.index', compact('subscriptions', 'totalRevenue'));
    }
}
