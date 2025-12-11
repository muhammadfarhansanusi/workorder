<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkOrder;
use App\Models\User;
use App\Models\WorkOrderHistory;
use App\Models\Setting;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WorkOrdersHistoryExport;

class WorkOrderController extends Controller
{
    // ===============================
    // Daftar Work Order (Admin & Technician)
    // ===============================
    public function index(Request $request)
    {
        $start = $request->start_date;
        $end   = $request->end_date;

        if (auth()->user()->role === 'admin') {
            $workOrders = WorkOrder::with('technicians')
                ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
                ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
                ->latest()->get();

            $pendingCount = WorkOrder::whereNotNull('pending_status')->count();

            return view('workorders.index_admin', compact('workOrders', 'pendingCount'));
        }

        $assignedWorkOrders = WorkOrder::whereHas('technicians', fn($q) => $q->where('users.id', auth()->id()))
            ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
            ->latest()->get();

        return view('workorders.index_technician', compact('assignedWorkOrders'));
    }

    // ===============================
    // History Work Order + Filter + Pagination
    // ===============================
    public function history(Request $request)
    {
        $start = $request->start_date;
        $end   = $request->end_date;
        $search = $request->q;

        $query = WorkOrderHistory::with(['workOrder', 'user'])
            ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
            ->when($search, fn($q) => $q->where(fn($sub) => 
                $sub->where('status', 'LIKE', "%{$search}%")
                    ->orWhere('note', 'LIKE', "%{$search}%")
                    ->orWhereHas('workOrder', fn($w) => $w->where('title', 'LIKE', "%{$search}%"))
            ))
            ->latest();

        $histories = $query->paginate(15)->appends($request->query());

        return view('workorders.history', compact('histories'));
    }

    // ===============================
    // EXPORT HISTORY WORK ORDERS (FILTERED)
    // ===============================
    public function exportHistory(Request $request)
    {
        // 🚨 PENTING: Tingkatkan batas waktu dan memori untuk mengantisipasi data besar
        ini_set('max_execution_time', 300); // 5 menit
        ini_set('memory_limit', '512M');    // 512 MB

        $start = $request->start_date;
        $end   = $request->end_date;
        $search = $request->q;

        // Pastikan Anda meneruskan parameter yang benar ke class Export
        return Excel::download(
            new WorkOrdersHistoryExport($start, $end, $search), 
            'workorders_history_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    // ===============================
    // Form Create Work Order
    // ===============================
    public function create()
    {
        $technicians = User::where('role', 'technician')
            ->with(['workOrders' => fn($q) => $q->where('status', 'In Progress')])
            ->get();

        $year = date('Y');
        $month = date('m');

        $lastWO = WorkOrder::where('id', 'LIKE', "WO-$year-$month-%")->orderBy('id', 'desc')->first();
        $nextNumber = $lastWO ? (int) substr($lastWO->id, -4) + 1 : 1;
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        $nextId = "WO-{$year}-{$month}-{$formattedNumber}";

        $categories = Setting::where('key', 'kategori')->pluck('value');

        return view('workorders.create', compact('technicians', 'nextId', 'categories'));
    }

    // ===============================
    // Store Work Order
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|string',
            'priority'    => 'required|in:Low,Medium,High',
            'created_at'  => 'nullable|date',
            'due_date'    => 'required|date',
            'technicians' => 'required|array',
            'technicians.*' => 'exists:users,id'
        ]);

        $wo = WorkOrder::create([
            'id' => $request->id,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'priority' => $request->priority,
            'created_at' => $request->created_at ?? now(),
            'due_date' => $request->due_date,
            'status' => 'Open',
        ]);

        $wo->technicians()->sync($request->technicians);

        return redirect()->route('workorders.index')
            ->with('success', 'Work Order berhasil dibuat.');
    }

    // ===============================
    // Show Work Order
    // ===============================
    public function show($id)
    {
        $workOrder = WorkOrder::with('technicians')->findOrFail($id);

        if (auth()->user()->role !== 'admin' &&
            !$workOrder->technicians->contains(auth()->id())) abort(403);

        return view('workorders.show', compact('workOrder'));
    }

    // ===============================
    /**
     * Form Edit Work Order (admin).
     */
    public function edit(WorkOrder $workOrder)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $technicians = User::where('role', 'technician')
            ->with(['workOrders' => function ($q) {
                $q->where('status', 'In Progress');
            }])
            ->get();

        return view('workorders.edit', compact('workOrder', 'technicians'));
    }

    /**
     * Update Work Order (admin).
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:Low,Medium,High',
            'due_date'    => 'required|date',
            'technicians' => 'required|array',
            'technicians.*' => 'exists:users,id'
        ]);

        $wo = WorkOrder::findOrFail($id);

        $wo->update([
            'title'       => $request->title,
            'description' => $request->description,
            'priority'    => $request->priority,
            'due_date'    => $request->due_date,
        ]);

        $wo->technicians()->sync($request->technicians);

        return redirect()->route('workorders.index')
            ->with('success', 'Work Order berhasil diperbarui.');
    }

    /**
     * Update status langsung oleh admin.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Open,In Progress,Done']);

        if (auth()->user()->role !== 'admin') abort(403);

        $wo = WorkOrder::findOrFail($id);
        $wo->update(['status' => $request->status]);

        return back()->with('success', 'Status diperbarui menjadi ' . $request->status);
    }

    /**
     * Teknisi request perubahan status.
     */
    public function requestStatus(Request $request, $id)
    {
        $request->validate([
            'pending_status' => 'required|in:Open,In Progress,Done',
            'status_note'    => 'nullable|string'
        ]);

        $workOrder = WorkOrder::findOrFail($id);

        if (!$workOrder->technicians->contains(auth()->id())) {
            abort(403);
        }

        $workOrder->pending_status = $request->pending_status;
        $workOrder->status_note = $request->status_note;
        $workOrder->requested_by_technician = auth()->id();
        $workOrder->save();

        return back()->with('success', 'Permintaan perubahan status dikirim.');
    }

    /**
     * Admin menyetujui perubahan status.
     */
    public function approveStatus($id)
    {
        $workOrder = WorkOrder::findOrFail($id);

        $workOrder->status = $workOrder->pending_status;
        $workOrder->resolution_note = $workOrder->status_note;

        $workOrder->pending_status = null;
        $workOrder->status_note = null;
        $workOrder->requested_by_technician = null;
        $workOrder->save();

        return back()->with('success', 'Status disetujui dan catatan tersimpan.');
    }

    /**
     * Admin menolak permintaan teknisi.
     */
    public function rejectStatus($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $workOrder = WorkOrder::findOrFail($id);
        $workOrder->pending_status = null;
        $workOrder->status_note = null;
        $workOrder->requested_by_technician = null;
        $workOrder->save();

        return back()->with('success', 'Permintaan status ditolak.');
    }

    /**
     * Hapus Work Order.
     */
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $wo = WorkOrder::findOrFail($id);

        // FIX: Buat history SEBELUM WO dihapus
        WorkOrderHistory::create([
            'work_order_id' => $wo->id,
            'status' => 'Deleted',
            'note' => 'Work Order dihapus',
            'changed_by' => auth()->id(),
        ]);

        $wo->delete();

        return redirect()->route('workorders.index')
            ->with('success', 'Work Order berhasil dihapus.');
    }

    /**
     * EXPORT CSV
     */
    public function export($id)
    {
        $workOrder = WorkOrder::with('technicians')->findOrFail($id);

        // (kode export CSV tetap sama milikmu)
    }

    /**
     * FINISH WORK ORDER (DONE)
     */
    public function finish($id)
    {
        $workOrder = WorkOrder::findOrFail($id);

        $workOrder->update([
            'status' => 'Done',
            'completed_at' => now()
        ]);

        WorkOrderHistory::create([
            'work_order_id' => $workOrder->id,
            'status' => 'Done',
            'note' => 'Ditandai selesai oleh ' . auth()->user()->name,
            'changed_by' => auth()->id(),
        ]);

        return redirect()->route('workorders.history')->with('success', 'Work Order ditandai selesai.');
    }
}
