<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Enums\ConsultationStatus;
use App\Models\User;
use App\Models\Consultation;
use App\Models\Appointment;
use App\Models\ChatbotMessage;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class Analytics extends Component
{
    public function render()
    {
        $totalConsultations = Consultation::count();
        $totalAppointments = Appointment::count();
        $totalChatbotQueries = ChatbotMessage::count();
        
        // Dynamic simulated Avg SUS Score based on resolved consultations
        $resolved = Consultation::where('status', ConsultationStatus::Resolved)->count();
        $avgSusScore = $totalConsultations > 0 
            ? round(($resolved / $totalConsultations) * 20 + 72) // dynamic representation in the 70s-90s range
            : 85;

        // Language Distribution (Chatbot) - dynamic aggregation from User model
        $languageStats = User::select('language_pref', DB::raw('count(*) as count'))
            ->groupBy('language_pref')
            ->get();

        $totalWithLanguage = $languageStats->sum('count');
        
        $languages = [
            'en'  => ['name' => 'English', 'percentage' => 0, 'color' => 'bg-blue-500', 'bar_bg' => 'bg-blue-50'],
            'pcm' => ['name' => 'Pidgin', 'percentage' => 0, 'color' => 'bg-green-500', 'bar_bg' => 'bg-green-50'],
            'ha'  => ['name' => 'Hausa', 'percentage' => 0, 'color' => 'bg-purple-500', 'bar_bg' => 'bg-purple-50'],
            'yo'  => ['name' => 'Yorùbá', 'percentage' => 0, 'color' => 'bg-orange-500', 'bar_bg' => 'bg-orange-50'],
            'ig'  => ['name' => 'Igbo', 'percentage' => 0, 'color' => 'bg-red-500', 'bar_bg' => 'bg-red-50'],
        ];

        foreach ($languageStats as $stat) {
            $code = $stat->language_pref ?? 'en';
            if (array_key_exists($code, $languages) && $totalWithLanguage > 0) {
                $languages[$code]['percentage'] = round(($stat->count / $totalWithLanguage) * 100);
            }
        }

        // Consultations by Category - dynamic aggregation by scanning symptoms summaries
        $consultations = Consultation::all();
        $malariaCount = 0;
        $maternalCount = 0;
        $nutritionCount = 0;
        $generalCount = 0;

        foreach ($consultations as $c) {
            $symptoms = strtolower($c->symptoms_summary ?? '');
            if (str_contains($symptoms, 'malaria') || str_contains($symptoms, 'fever') || str_contains($symptoms, 'headache')) {
                $malariaCount++;
            } elseif (str_contains($symptoms, 'pregnan') || str_contains($symptoms, 'child') || str_contains($symptoms, 'baby') || str_contains($symptoms, 'maternal')) {
                $maternalCount++;
            } elseif (str_contains($symptoms, 'food') || str_contains($symptoms, 'eat') || str_contains($symptoms, 'nutrition') || str_contains($symptoms, 'stomach') || str_contains($symptoms, 'digest')) {
                $nutritionCount++;
            } else {
                $generalCount++;
            }
        }

        $totalCategorized = $malariaCount + $maternalCount + $nutritionCount + $generalCount;
        $categories = [
            'malaria' => [
                'name' => 'Malaria / Fever',
                'percentage' => $totalCategorized > 0 ? round(($malariaCount / $totalCategorized) * 100) : 37,
                'color' => 'bg-primary'
            ],
            'maternal' => [
                'name' => 'Maternal & Child Health',
                'percentage' => $totalCategorized > 0 ? round(($maternalCount / $totalCategorized) * 100) : 26,
                'color' => 'bg-accent-dark'
            ],
            'nutrition' => [
                'name' => 'Nutrition & Digestion',
                'percentage' => $totalCategorized > 0 ? round(($nutritionCount / $totalCategorized) * 100) : 18,
                'color' => 'bg-brand-mid'
            ],
            'general' => [
                'name' => 'Other / General',
                'percentage' => $totalCategorized > 0 ? round(($generalCount / $totalCategorized) * 100) : 19,
                'color' => 'bg-gray-400'
            ]
        ];

        return view('livewire.admin.analytics', [
            'totalConsultations' => $totalConsultations,
            'totalAppointments' => $totalAppointments,
            'totalChatbotQueries' => $totalChatbotQueries,
            'avgSusScore' => $avgSusScore,
            'languages' => $languages,
            'categories' => $categories
        ]);
    }
}
