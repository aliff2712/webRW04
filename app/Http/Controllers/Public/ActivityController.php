<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    /**
     * List semua kegiatan
     */
    public function index()
    {
        $activities = Activity::withSum('expenses', 'amount')
            ->latest('date')
            ->paginate(12);

        return view('public.activities.index', compact('activities'));
    }

    /**
     * Detail kegiatan (tanpa raw expense)
     */
    public function show($id)
    {
        $activity = Activity::withSum('expenses', 'amount')
            ->findOrFail($id);

        return view('public.activities.show', compact('activity'));
    }
}
