<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['NEET Achiever', 'CRS-NEET-01', 'NEET', 'Class XI', '2 Years', 60000, 30000, 5000, 'Morning & Evening', 65, 58, 'bi-clipboard2-pulse', 'Two-year integrated classroom coaching for NEET UG medical aspirants with NCERT mastery and mock tests.'],
            ['NEET Target', 'CRS-NEET-02', 'NEET', 'Class XII', '1 Year', 65000, 35000, 5000, 'Morning & Afternoon', 70, 64, 'bi-diagram-3', 'Focused one-year classroom and test series programme for Class XII NEET UG candidates.'],
            ['NEET Repeater', 'CRS-NEET-03', 'NEET', 'Class XII Passed', '1 Year', 75000, 40000, 5000, 'Morning Full-Day', 85, 70, 'bi-bullseye', 'Intensive rank-booster repeater batch with daily practice papers and doubt clearing.'],
            ['JEE Achiever', 'CRS-JEE-01', 'JEE', 'Class XI', '2 Years', 60000, 30000, 5000, 'Morning & Evening', 60, 52, 'bi-atom', 'Comprehensive two-year Physics, Chemistry and Maths programme for JEE Main and Advanced.'],
            ['JEE Target', 'CRS-JEE-02', 'JEE', 'Class XII', '1 Year', 65000, 35000, 5000, 'Afternoon Batch', 60, 49, 'bi-calculator', 'Accelerated one-year JEE preparation aligned with the Class XII board syllabus.'],
            ['JEE Repeater', 'CRS-JEE-03', 'JEE', 'Class XII Passed', '1 Year', 75000, 40000, 5000, 'Morning Full-Day', 60, 45, 'bi-lightning-charge', 'Dedicated problem-solving and rank improvement programme for JEE dropper students.'],
            ['Foundation', 'CRS-FND-01', 'Foundation', 'Classes VII–X', '1 Year', 18000, 12000, 3000, 'Weekend & Evening', 140, 98, 'bi-book', 'Early foundation builder strengthening Science and Maths concepts for future NEET and JEE success.'],
            ['Board Excellence', 'CRS-BRD-01', 'Board', 'Classes IX–XII', '1 Year', 16000, 8000, 2500, 'Evening Batch', 50, 34, 'bi-mortarboard', 'Subject-focused CBSE, ICSE and WBCHSE board preparation with sample paper drills.'],
            ['Olympiad Excellence', 'CRS-OLY-01', 'Foundation', 'Classes VII–X', '1 Year', 15000, 10000, 2500, 'Weekend Batch', 30, 16, 'bi-trophy', 'Special analytical training for NSO, IMO, NTSE and national science olympiad exams.'],
        ];

        foreach ($courses as [$name, $code, $category, $targetClass, $duration, $offlineFee, $onlineFee, $admissionFee, $batchSlot, $totalSeats, $enrolledSeats, $icon, $description]) {
            Course::firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'category' => $category,
                    'target_class' => $targetClass,
                    'duration' => $duration,
                    'delivery_mode' => 'Both Offline & Online',
                    'description' => $description,
                    'offline_fee' => $offlineFee,
                    'online_fee' => $onlineFee,
                    'admission_fee' => $admissionFee,
                    'batch_slot' => $batchSlot,
                    'total_seats' => $totalSeats,
                    'enrolled_seats' => $enrolledSeats,
                    'icon' => $icon,
                    'status' => 'Active',
                    'is_published' => true,
                ]
            );
        }
    }
}
