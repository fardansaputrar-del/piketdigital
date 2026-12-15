<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Fine;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FineController extends Controller
{
    /**
     * Display a listing of fines and financial penalty summaries.
     */
    public function index(Request $request): View
    {
        $query = Fine::with(['member', 'dutyLog.schedule']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('payment_note', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhereHas('member', function ($mq) use ($search) {
                        $mq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Status filter
        if ($request->filled('status') && in_array($request->input('status'), [Fine::STATUS_UNPAID, Fine::STATUS_PAID], true)) {
            $query->where('status', $request->input('status'));
        }

        // Payment Method filter
        if ($request->filled('payment_method') && in_array($request->input('payment_method'), [Fine::METHOD_CASH, Fine::METHOD_TRANSFER], true)) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        // Member filter
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->input('member_id'));
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('fine_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('fine_date', '<=', $request->input('date_to'));
        }

        $fines = $query->orderBy('fine_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Financial Statistics
        $totalFinesCount = Fine::count();
        $unpaidFinesCount = Fine::unpaid()->count();
        $paidFinesCount = Fine::paid()->count();

        $totalUnpaidAmount = (int) Fine::unpaid()->sum('amount');
        $totalPaidAmount = (int) Fine::paid()->sum('amount');
        $totalOverallAmount = (int) Fine::sum('amount');
        $totalTransferAmount = (int) Fine::paid()->where('payment_method', Fine::METHOD_TRANSFER)->sum('amount');
        $totalCashAmount = (int) Fine::paid()->where('payment_method', Fine::METHOD_CASH)->sum('amount');

        // DANA Payment info & Barcode
        $danaSettings = AppSetting::allSettings();
        $danaQrUrl = AppSetting::getDanaQrUrl();

        // Members with unpaid fines ranking
        $debtorMembers = Member::whereHas('fines', function ($q) {
            $q->where('status', Fine::STATUS_UNPAID);
        })
            ->withCount(['fines as unpaid_count' => function ($q) {
                $q->where('status', Fine::STATUS_UNPAID);
            }])
            ->withSum(['fines as unpaid_total' => function ($q) {
                $q->where('status', Fine::STATUS_UNPAID);
            }], 'amount')
            ->orderByDesc('unpaid_total')
            ->limit(5)
            ->get();

        $allMembers = Member::active()->orderBy('name')->get();

        return view('fines.index', compact(
            'fines',
            'totalFinesCount',
            'unpaidFinesCount',
            'paidFinesCount',
            'totalUnpaidAmount',
            'totalPaidAmount',
            'totalOverallAmount',
            'totalTransferAmount',
            'totalCashAmount',
            'danaSettings',
            'danaQrUrl',
            'debtorMembers',
            'allMembers'
        ));
    }

    /**
     * Store a newly created fine in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'amount' => ['required', 'integer', 'min:500'],
            'reason' => ['required', 'string', 'max:255'],
            'fine_date' => ['required', 'date'],
            'status' => ['required', 'in:unpaid,paid'],
            'payment_method' => ['nullable', 'in:cash,transfer'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_note' => ['nullable', 'string', 'max:255'],
        ]);

        $paidAt = ($validated['status'] === Fine::STATUS_PAID) ? Carbon::now() : null;
        $paymentMethod = ($validated['status'] === Fine::STATUS_PAID) ? ($validated['payment_method'] ?? Fine::METHOD_CASH) : Fine::METHOD_CASH;

        $fine = Fine::create([
            'member_id' => $validated['member_id'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'],
            'fine_date' => $validated['fine_date'],
            'status' => $validated['status'],
            'payment_method' => $paymentMethod,
            'paid_at' => $paidAt,
            'payment_note' => $validated['payment_note'] ?? ($validated['status'] === Fine::STATUS_PAID ? ($paymentMethod === Fine::METHOD_TRANSFER ? 'Lunas via Transfer (TF)' : 'Lunas saat dicatat.') : null),
            'notes' => $validated['notes'] ?? null,
        ]);

        $memberName = $fine->member->name;

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Denda untuk {$memberName} sebesar {$fine->formatted_amount} berhasil dicatat!",
        ]);
    }

    /**
     * Update the specified fine in storage.
     */
    public function update(Request $request, Fine $fine): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'amount' => ['required', 'integer', 'min:500'],
            'reason' => ['required', 'string', 'max:255'],
            'fine_date' => ['required', 'date'],
            'status' => ['required', 'in:unpaid,paid'],
            'payment_method' => ['nullable', 'in:cash,transfer'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_note' => ['nullable', 'string', 'max:255'],
        ]);

        $paidAt = $fine->paid_at;
        $paymentMethod = $fine->payment_method ?? Fine::METHOD_CASH;

        if ($validated['status'] === Fine::STATUS_PAID) {
            if (! $paidAt) {
                $paidAt = Carbon::now();
            }
            if (! empty($validated['payment_method'])) {
                $paymentMethod = $validated['payment_method'];
            }
        } elseif ($validated['status'] === Fine::STATUS_UNPAID) {
            $paidAt = null;
            $paymentMethod = Fine::METHOD_CASH;
        }

        $fine->update([
            'member_id' => $validated['member_id'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'],
            'fine_date' => $validated['fine_date'],
            'status' => $validated['status'],
            'payment_method' => $paymentMethod,
            'paid_at' => $paidAt,
            'payment_note' => $validated['payment_note'] ?? $fine->payment_note,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Data denda {$fine->member->name} berhasil diperbarui.",
        ]);
    }

    /**
     * Toggle payment status of a fine (unpaid <-> paid).
     */
    public function togglePay(Request $request, Fine $fine): JsonResponse|RedirectResponse
    {
        if ($fine->status === Fine::STATUS_UNPAID) {
            $method = $request->input('payment_method', Fine::METHOD_CASH);
            $defaultNote = ($method === Fine::METHOD_TRANSFER) ? 'Lunas via Transfer (TF) / DANA.' : 'Dibayar tunai ke bendahara piket.';
            $note = $request->input('payment_note') ?: $defaultNote;
            $fine->markAsPaid($note, $method);
            $message = "Denda {$fine->member->name} ({$fine->formatted_amount}) berhasil ditandai Lunas via {$fine->payment_method_label}!";
            $newStatus = Fine::STATUS_PAID;
        } else {
            $fine->markAsUnpaid();
            $message = "Status denda {$fine->member->name} diubah kembali menjadi Belum Lunas.";
            $newStatus = Fine::STATUS_UNPAID;
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $newStatus,
                'payment_method' => $fine->payment_method,
                'payment_method_label' => $fine->payment_method_label,
                'payment_note' => $fine->payment_note,
                'paid_at' => $fine->formatted_paid_at,
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    /**
     * Remove the specified fine from storage.
     */
    public function destroy(Fine $fine): RedirectResponse
    {
        $memberName = $fine->member->name;
        $amount = $fine->formatted_amount;
        $fine->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Catatan denda {$memberName} ({$amount}) berhasil dihapus.",
        ]);
    }

    /**
     * Display printable report of fines and roster kas.
     */
    public function print(Request $request): View
    {
        $query = Fine::with(['member', 'dutyLog.schedule']);

        if ($request->filled('status') && in_array($request->input('status'), [Fine::STATUS_UNPAID, Fine::STATUS_PAID], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('fine_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('fine_date', '<=', $request->input('date_to'));
        }

        $fines = $query->orderBy('fine_date', 'asc')->get();

        $totalAmount = (int) $fines->sum('amount');
        $paidAmount = (int) $fines->where('status', Fine::STATUS_PAID)->sum('amount');
        $unpaidAmount = (int) $fines->where('status', Fine::STATUS_UNPAID)->sum('amount');

        return view('fines.print', compact('fines', 'totalAmount', 'paidAmount', 'unpaidAmount'));
    }
}
