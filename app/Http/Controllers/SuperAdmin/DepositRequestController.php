<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\DepositRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DepositRequestController extends Controller
{
    public function index(): View
    {
        $requests = Schema::hasTable('deposit_requests')
            ? DepositRequest::with(['wallet.owner'])
                ->where('status', 'PENDING')
                ->latest()
                ->get()
            : collect();

        return view('super_admin.deposits.index', compact('requests'));
    }

    public function approve(DepositRequest $depositRequest): RedirectResponse
    {
        $depositRequest->update([
            'status' => 'APPROVED',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        if ($depositRequest->wallet) {
            $depositRequest->wallet->increment('balance', $depositRequest->amount);
        }

        return redirect()->route('super_admin.deposits.index')->with('success', 'Demande de dépôt approuvée.');
    }

    public function reject(Request $request, DepositRequest $depositRequest): RedirectResponse
    {
        $request->validate([
            'motif_rejet' => ['required', 'string', 'max:1000'],
        ]);

        $depositRequest->update([
            'status' => 'REJECTED',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
            'rejection_reason' => $request->motif_rejet,
        ]);

        return redirect()->route('super_admin.deposits.index')->with('success', 'Demande de dépôt rejetée.');
    }
}
