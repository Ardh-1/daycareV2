<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Events\CareSessionUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarkInvoicePaidRequest;
use App\Models\Invoice;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->string('status', 'all');
        $dateFrom = (string) $request->string('from', '');
        $dateTo = (string) $request->string('to', '');

        $query = Invoice::query()
            ->with(['careSession.child', 'confirmedByUser']);

        if (in_array($status, [InvoiceStatus::Unpaid->value, InvoiceStatus::Paid->value], true)) {
            $query->where('status', $status);
        }

        if ($dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $invoices = $query->latest()->get();

        $totals = [
            'paid' => $invoices->where('status', InvoiceStatus::Paid)->sum('total_amount'),
            'unpaid' => $invoices->where('status', InvoiceStatus::Unpaid)->sum('total_amount'),
            'count' => $invoices->count(),
        ];

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'totals' => $totals,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['careSession.child.guardians', 'careSession.caregiver', 'confirmedByUser']);

        return view('admin.invoices.show', [
            'invoice' => $invoice,
        ]);
    }

    public function markPaid(MarkInvoicePaidRequest $request, Invoice $invoice): RedirectResponse
    {
        if ($invoice->isPaid()) {
            return back()->with('success', 'Tagihan ini sudah ditandai lunas sebelumnya.');
        }

        $invoice->update([
            'status' => InvoiceStatus::Paid,
            'payment_method' => $request->validated('payment_method'),
            'paid_at' => now(),
            'confirmed_by' => $request->user()->id,
        ]);

        $session = $invoice->careSession;
        if ($session !== null) {
            RealtimeBroadcaster::dispatch(new CareSessionUpdated(
                sessionId: $session->id,
                childId: $session->child_id,
                caregiverId: $session->caregiver_id,
                tokenHash: $session->access_token_hash,
                action: 'invoice_paid',
            ));
        }

        return back()->with('success', 'Tagihan berhasil ditandai Lunas.');
    }
}
