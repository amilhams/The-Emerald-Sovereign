<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Services\CancellationService;
use App\Services\RescheduleService;
use App\Services\EmailNotificationService;
use App\Mail\CancellationRequestedMail;
use App\Mail\RescheduleApprovedMail;
use Carbon\Carbon;

class ReservationActionController extends Controller
{
    public function __construct(
        protected CancellationService      $cancellationService,
        protected RescheduleService        $rescheduleService,
        protected EmailNotificationService $emailService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Pembatalan & Refund
    |--------------------------------------------------------------------------
    */

    public function showCancellation($code)
    {
        $booking = Booking::where('booking_code', $code)
            ->with(['room.roomType', 'guest', 'successfulPayment', 'cancellations', 'refunds'])
            ->firstOrFail();

        $canCancel = $this->cancellationService->canCancel($booking);
        $policy = $this->cancellationService->calculateRefundPolicy($booking);

        return view('user.cancellation', compact('booking', 'canCancel', 'policy'));
    }

    public function submitCancellation(Request $request, $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        $request->validate([
            'reason'              => 'nullable|string|max:500',
            'refund_method'       => 'required|in:bank_transfer,ewallet',
            'bank_name'           => 'required_if:refund_method,bank_transfer|nullable|string|max:100',
            'ewallet_name'        => 'required_if:refund_method,ewallet|nullable|string|max:100',
            'account_number'      => 'required|string|max:50',
            'account_holder_name' => 'required|string|max:100',
            'user_notes'          => 'nullable|string|max:500',
            'agree_terms'         => 'accepted',
        ]);

        try {
            $payload = $request->all();
            if ($request->refund_method === 'ewallet' && !empty($request->ewallet_name)) {
                $payload['bank_name'] = $request->ewallet_name;
            }

            $result = $this->cancellationService->requestCancellation($booking, $payload);

            // Kirim email pengajuan cancellation ke customer
            $this->emailService->send(
                $booking->load(['room.roomType', 'guest']),
                'cancellation_update',
                new CancellationRequestedMail($booking, $result['cancellation'], $result['refund'] ?? null)
            );

            return redirect()->route('booking.status', $booking->booking_code)
                ->with('success', 'Pengajuan pembatalan & refund Anda berhasil dikirim dan sedang dalam review otorisasi tim hotel.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Perubahan Jadwal (Reschedule)
    |--------------------------------------------------------------------------
    */

    public function showReschedule($code)
    {
        $booking = Booking::where('booking_code', $code)
            ->with(['room.roomType', 'guest', 'successfulPayment', 'reschedules'])
            ->firstOrFail();

        $checkEligibility = $this->rescheduleService->canReschedule($booking);
        $dateRange = $this->rescheduleService->getAllowedDateRange($booking);

        return view('user.reschedule', compact('booking', 'checkEligibility', 'dateRange'));
    }

    /**
     * AJAX endpoint: cek ketersediaan kamar pada tanggal baru
     */
    public function checkRescheduleAvailability(Request $request, $code)
    {
        $booking = Booking::where('booking_code', $code)->with('room.roomType')->firstOrFail();
        $newCheckIn = $request->query('check_in');

        if (!$newCheckIn) {
            return response()->json(['available' => false, 'message' => 'Silakan pilih tanggal check-in baru.']);
        }

        $result = $this->rescheduleService->checkAvailability($booking, $newCheckIn);
        return response()->json($result);
    }

    public function submitReschedule(Request $request, $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        $request->validate([
            'new_check_in' => 'required|date',
            'reason'       => 'required|string|max:255',
            'notes'        => 'nullable|string|max:500',
            'agree_terms'  => 'accepted',
        ]);

        try {
            $reasonText = $request->reason . ($request->notes ? " - Catatan: " . $request->notes : '');
            $result = $this->rescheduleService->applyReschedule($booking, $request->new_check_in, $reasonText);

            // Kirim email konfirmasi perubahan jadwal (reschedule approved)
            $this->emailService->send(
                $booking->load(['room.roomType', 'guest']),
                'reschedule_update',
                new RescheduleApprovedMail($result['booking'], $result['reschedule'])
            );

            return redirect()->route('booking.status', $booking->booking_code)
                ->with('success', 'Jadwal menginap Anda berhasil diperbarui ke tanggal baru!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}

