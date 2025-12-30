<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\NightTransfer;

class NightTransferController extends Controller
{
    public function index()
    {
        $transfers = NightTransfer::with(['sender', 'receiver'])
            ->latest()
            ->paginate(20);

        return view('superadmin.transfers.index', compact('transfers'));
    }
}
