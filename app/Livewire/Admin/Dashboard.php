<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Enums\DoctorVerificationStatus;
use App\Models\User;
use App\Models\DoctorVerification;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function generateReport()
    {
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=naijahealth_system_report_" . date('Ymd_His') . ".csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // System Stats Summary
            fputcsv($file, ['NaijaHealth System Report']);
            fputcsv($file, ['Generated At', date('Y-m-d H:i:s')]);
            fputcsv($file, []);
            
            fputcsv($file, ['Metric', 'Count']);
            fputcsv($file, ['Total Registered Users', User::count()]);
            fputcsv($file, ['Verified Doctors', DoctorVerification::where('status', DoctorVerificationStatus::Approved)->count()]);
            fputcsv($file, ['Pending Reviews', DoctorVerification::where('status', DoctorVerificationStatus::Pending)->count()]);
            fputcsv($file, ['Total Health Articles', Article::count()]);
            fputcsv($file, []);

            // User breakdown
            fputcsv($file, ['User Role Breakdown']);
            fputcsv($file, ['Role', 'Count']);
            foreach (User::select('role', DB::raw('count(*) as count'))->groupBy('role')->get() as $row) {
                fputcsv($file, [ucfirst($row->role?->value ?? ''), $row->count]);
            }
            fputcsv($file, []);

            // Last 10 Registrations
            fputcsv($file, ['Recent Registered Users']);
            fputcsv($file, ['Name', 'Email', 'Role', 'State', 'Joined At']);
            foreach (User::latest()->take(10)->get() as $u) {
                fputcsv($file, [$u->name, $u->email, ucfirst($u->role?->value ?? ''), $u->state ?? 'N/A', $u->created_at]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $totalUsers = User::count();
        $verifiedDoctors = DoctorVerification::where('status', DoctorVerificationStatus::Approved)->count();
        $pendingReviews = DoctorVerification::where('status', DoctorVerificationStatus::Pending)->count();
        $totalArticles = Article::count();

        // Recent registrations (limit to 5)
        $recentUsers = User::latest()->take(5)->get();

        // System health checks
        $geminiConfigured = !empty(config('prism.providers.gemini.api_key'));
        
        $dbOnline = false;
        try {
            DB::connection()->getPdo();
            $dbOnline = true;
        } catch (\Exception $e) {}

        return view('livewire.admin.dashboard', [
            'totalUsers' => $totalUsers,
            'verifiedDoctors' => $verifiedDoctors,
            'pendingReviews' => $pendingReviews,
            'totalArticles' => $totalArticles,
            'recentUsers' => $recentUsers,
            'geminiConfigured' => $geminiConfigured,
            'dbOnline' => $dbOnline
        ]);
    }
}
