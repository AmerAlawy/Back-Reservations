<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Shaleh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // إرسال طلب حجز بمجرد الضغط على زر احجز الآن
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shaleh_id' => 'required|exists:shalehs,id',
        ]);

        // البحث عن الشاليه
        $shaleh = Shaleh::findOrFail($validated['shaleh_id']);

        // التأكد من أن الشاليه معتمد
        if ($shaleh->status !== 'approved') {
            return response()->json([
                'message' => 'هذا الشاليه غير متاح للحجز حالياً.',
            ], 422);
        }

        // منع المستخدم من إرسال طلب متكرر للشاليه نفسه
        $existingBooking = Booking::where('user_id', Auth::id())
            ->where('shaleh_id', $shaleh->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingBooking) {
            return response()->json([
                'message' => 'لديك طلب حجز سابق لهذا الشاليه.',
            ], 422);
        }

        // إنشاء طلب الحجز
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'shaleh_id' => $shaleh->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'تم إرسال طلب الحجز بنجاح، وهو بانتظار موافقة الإدارة.',
            'booking' => $booking,
        ], 201);
    }

    // عرض حجوزات المستخدم الحالي
    public function myBookings()
    {
        $bookings = Booking::with('shaleh')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return response()->json([
            'message' => 'تم جلب حجوزاتك بنجاح.',
            'bookings' => $bookings,
        ], 200);
    }

    // عرض طلبات الحجز المعلقة للمدير
    public function pendingBookings()
    {
        $bookings = Booking::with(['user', 'shaleh'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'تم جلب طلبات الحجز المعلقة بنجاح.',
            'bookings' => $bookings,
        ], 200);
    }

    // موافقة المدير على طلب الحجز
    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);

        // التأكد من أن الطلب ما زال معلقاً
        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'هذا الطلب تمت معالجته مسبقاً.',
            ], 422);
        }

        // تأكيد الحجز
        $booking->update([
            'status' => 'confirmed',
        ]);

        return response()->json([
            'message' => 'تمت الموافقة على الحجز بنجاح.',
            'booking' => $booking,
        ], 200);
    }

    // رفض المدير لطلب الحجز
    public function rejectBooking($id)
    {
        $booking = Booking::findOrFail($id);

        // التأكد من أن الطلب ما زال معلقاً
        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'هذا الطلب تمت معالجته مسبقاً.',
            ], 422);
        }

        // رفض الحجز
        $booking->update([
            'status' => 'rejected',
        ]);

        return response()->json([
            'message' => 'تم رفض طلب الحجز.',
            'booking' => $booking,
        ], 200);
    }

}
