<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cancellation;
use App\Models\Refund;
use App\Models\Reschedule;
use App\Models\NotificationLog;
use App\Services\CancellationService;
use App\Services\EmailNotificationService;
use App\Mail\CancellationApprovedMail;
use Illuminate\Support\Facades\Auth;

class OperationsAdminController extends Controller
{
    public function __construct(
        protected CancellationService      $cancellationService,
        protected EmailNotificationService $emailService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Cancellations Management
    |--------------------------------------------------------------------------
    */

    public function cancellations()
    {
        $cancellations = Cancellation::with(['booking.room.roomType', 'booking.guest', 'refunds', 'decidedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.cancellations', compact('cancellations'));
    }

    public function approveCancellation(Request $request, $id)
    {
        $cancellation = Cancellation::with(['booking.room.roomType', 'booking.guest', 'refunds'])->findOrFail($id);

        try {
            $updatedCancellation = $this->cancellationService->approveCancellation(
                $cancellation,
                Auth::id() ?? 1,
                $request->input('decision_reason', 'Disetujui oleh Administrator')
            );

            // Kirim notifikasi email persetujuan pembatalan
            $this->emailService->send(
                $cancellation->booking,
                'cancellation_update',
                new CancellationApprovedMail($cancellation->booking, $updatedCancellation, $cancellation->refunds->first()),
                null,
                true // forceSend true karena ini status update disetujui
            );

            return back()->with('success', "Permohonan pembatalan reservasi #{$cancellation->booking->booking_code} telah disetujui (Success). Kamar telah dilepas.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Refunds Management (Disbursement Manual)
    |--------------------------------------------------------------------------
    */

    public function refunds()
    {
        $refunds = Refund::with(['cancellation.booking.room.roomType', 'payment', 'processedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.refunds', compact('refunds'));
    }

    public function approveRefund(Request $request, $id)
    {
        $refund = Refund::with('cancellation.booking')->findOrFail($id);

        $refund->update([
            'status'         => 'success',
            'processed_by'   => Auth::id() ?? 1,
            'processed_at'   => now(),
        ]);

        return back()->with('success', "Pencairan refund sebesar Rp " . number_format($refund->amount, 0, ',', '.') . " berhasil dikonfirmasi selesai.");
    }

    public function rejectRefund(Request $request, $id)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);
        $refund = Refund::findOrFail($id);

        $refund->update([
            'status'           => 'rejected',
            'processed_by'     => Auth::id() ?? 1,
            'processed_at'     => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        return back()->with('success', 'Refund telah ditolak.');
    }

    /*
    |--------------------------------------------------------------------------
    | Reschedules Audit Log
    |--------------------------------------------------------------------------
    */

    public function reschedules()
    {
        $reschedules = Reschedule::with(['booking.room.roomType', 'booking.guest'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.reschedules', compact('reschedules'));
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Pengiriman Email (Notification Logs)
    |--------------------------------------------------------------------------
    */

    public function emailLogs(Request $request)
    {
        $query = NotificationLog::with(['booking.guest', 'booking.room.roomType'])
            ->orderBy('created_at', 'desc');

        // Filter status: pending, sent, failed
        if ($request->filled('status')) {
            $query->where('delivery_status', $request->status);
        }

        // Filter tipe email
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Pencarian (email penerima / kode booking / subject)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('recipient_email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('booking', function ($bq) use ($search) {
                      $bq->where('booking_code', 'like', "%{$search}%");
                  });
            });
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $logs = $query->paginate(15)->withQueryString();

        // Statistik ringkas
        $stats = [
            'total'   => NotificationLog::count(),
            'sent'    => NotificationLog::where('delivery_status', 'sent')->count(),
            'failed'  => NotificationLog::where('delivery_status', 'failed')->count(),
            'pending' => NotificationLog::where('delivery_status', 'pending')->count(),
        ];

        return view('admin.notification_logs', compact('logs', 'stats'));
    }
}
