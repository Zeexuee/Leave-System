<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeaveRequest;
use Illuminate\Http\Response;

class ExportController extends Controller
{
    public function exportReport()
    {
        // Get all employees with their leave data
        $employees = User::all();
        
        // Prepare CSV data
        $csvData = [];
        
        // Header row
        $csvData[] = [
            'No.',
            'Nama Karyawan',
            'Email',
            'Nomor Telepon',
            'Role',
            'Status Cuti Bulan Ini',
            'Tanggal Laporan'
        ];
        
        // Data rows
        $no = 1;
        foreach ($employees as $employee) {
            $remaining = 1 - $employee->leave_quota_used_this_month;
            $quotaStatus = $remaining <= 0 ? 'Sudah Digunakan' : "Tersedia ($remaining hari)";
            
            $csvData[] = [
                $no++,
                $employee->name,
                $employee->email,
                $employee->phone_number ?? '-',
                ucfirst($employee->role),
                $quotaStatus,
                now()->format('d M Y H:i')
            ];
        }
        
        // Add summary section
        $csvData[] = [];
        $csvData[] = ['RINGKASAN'];
        $csvData[] = ['Total Karyawan', User::count()];
        $csvData[] = ['Karyawan Sudah Ambil Cuti Bulan Ini', User::where('leave_quota_used_this_month', 1)->count()];
        $csvData[] = ['Karyawan Belum Ambil Cuti Bulan Ini', User::where('leave_quota_used_this_month', 0)->count()];
        
        // Generate CSV
        $fileName = 'laporan_cuti_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $callback = function () use ($csvData) {
            $file = fopen('php://output', 'w');
            
            // Set encoding for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->streamDownload($callback, $fileName, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
