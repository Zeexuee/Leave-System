<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send WhatsApp message to employee
     * Using Fonnte (Indonesia-based WhatsApp provider)
     */
    public static function sendApprovalNotification($employee, $leaveRequest)
    {
        if (!$employee->phone_number) {
            Log::warning("Cannot send WhatsApp: Employee {$employee->id} has no phone number");
            return false;
        }

        $message = self::buildApprovalMessage($employee, $leaveRequest);

        try {
            return self::sendViaFonnte($employee->phone_number, $message);
        } catch (\Exception $e) {
            Log::error("WhatsApp send error: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Build approval notification message
     */
    private static function buildApprovalMessage($employee, $leaveRequest)
    {
        $startDate = $leaveRequest->start_date->format('d-m-Y');
        $endDate = $leaveRequest->end_date->format('d-m-Y');
        $type = $leaveRequest->type === 'monthly' ? 'Cuti Bulanan' : 'Cuti Tambahan';

        return "Halo {$employee->name},\n\n" .
               "Permohonan {$type} Anda telah disetujui! ✓\n\n" .
               "Periode: {$startDate} s/d {$endDate}\n" .
               "Durasi: {$leaveRequest->days_count} hari\n\n" .
               "Terimakasih.";
    }

    /**
     * Send via Fonnte API (Indonesia-based WhatsApp provider)
     * Requires: WHATSAPP_FONNTE_TOKEN in .env
     */
    private static function sendViaFonnte($phoneNumber, $message)
    {
        $token = config('services.whatsapp.fonnte_token');
        
        if (!$token) {
            Log::warning("Fonnte token not configured");
            return false;
        }

        // Format phone number for Fonnte (must start with country code)
        $phoneNumber = self::formatPhoneNumber($phoneNumber);

        try {
            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->post('https://api.fonnte.com/send', [
                    'target' => $phoneNumber,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                Log::info("WhatsApp sent to {$phoneNumber} via Fonnte");
                return true;
            }

            Log::error("Fonnte API error: {$response->body()}");
            return false;
        } catch (\Exception $e) {
            Log::error("Fonnte send error: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Format phone number to international format
     * Handles common Indonesian phone number formats
     */
    private static function formatPhoneNumber($phone)
    {
        // Remove common non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // If starts with 0 (local format), replace with country code 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // If doesn't start with 62, add it
        if (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }

        return $phone;
    }

    /**
     * Send rejection notification
     */
    public static function sendRejectionNotification($employee, $leaveRequest, $reason)
    {
        if (!$employee->phone_number) {
            Log::warning("Cannot send WhatsApp: Employee {$employee->id} has no phone number");
            return false;
        }

        $message = "Halo {$employee->name},\n\n" .
                   "Sayangnya, permohonan cuti Anda ditolak.\n\n" .
                   "Alasan: {$reason}\n\n" .
                   "Silakan hubungi HR untuk informasi lebih lanjut.";

        try {
            return self::sendViaFonnte($employee->phone_number, $message);
        } catch (\Exception $e) {
            Log::error("WhatsApp send error: {$e->getMessage()}");
            return false;
        }
    }
}
