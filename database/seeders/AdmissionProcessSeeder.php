<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdmissionProcess;

class AdmissionProcessSeeder extends Seeder
{
    public function run()
    {
        $steps = [

            [
                'step_order' => 1,
                'title' => 'Purchase or Collection of Admission Form',
                'description' => 'Parents or guardians may obtain the admission form from the school administrative office or through the official school website.',
                'icon' => 'fa-file-signature',
                'status' => 'active',
            ],

            [
                'step_order' => 2,
                'title' => 'Completion of Application Form',
                'description' => 'Applicants are required to complete the admission form accurately, providing student details, previous school information, class applied for, and parent or guardian information.',
                'icon' => 'fa-pen-to-square',
                'status' => 'active',
            ],

            [
                'step_order' => 3,
                'title' => 'Submission of Required Documents',
                'description' => 'Completed forms must be submitted together with birth certificate, passport photographs, previous school results, testimonial and medical report where applicable.',
                'icon' => 'fa-folder-open',
                'status' => 'active',
            ],

            [
                'step_order' => 4,
                'title' => 'Entrance Examination',
                'description' => 'Applicants will be informed of the examination schedule. The examination is conducted to assess academic readiness for admission.',
                'icon' => 'fa-clipboard-check',
                'status' => 'active',
            ],

            [
                'step_order' => 5,
                'title' => 'Oral Interview',
                'description' => 'Prospective students and their parents or guardians may be invited for an interview to evaluate communication skills, behaviour and readiness for admission.',
                'icon' => 'fa-comments',
                'status' => 'active',
            ],

            [
                'step_order' => 6,
                'title' => 'Screening and Verification',
                'description' => 'All submitted documents and examination records are carefully reviewed to confirm the applicant’s eligibility for admission.',
                'icon' => 'fa-user-check',
                'status' => 'active',
            ],

            [
                'step_order' => 7,
                'title' => 'Admission Offer',
                'description' => 'Successful candidates are notified through admission letters, emails, text messages or published admission lists.',
                'icon' => 'fa-envelope-open-text',
                'status' => 'active',
            ],

            [
                'step_order' => 8,
                'title' => 'Payment of School Fees',
                'description' => 'Parents or guardians are required to pay the prescribed school fees and other approved charges within the stipulated period.',
                'icon' => 'fa-money-bill-wave',
                'status' => 'active',
            ],

            [
                'step_order' => 9,
                'title' => 'Registration and Documentation',
                'description' => 'Upon payment, the student is formally registered and issued essential materials including student identification details, school uniform, timetable and handbook.',
                'icon' => 'fa-id-card',
                'status' => 'active',
            ],

            [
                'step_order' => 10,
                'title' => 'Resumption of Academic Activities',
                'description' => 'Admitted students resume classes on the official school reopening date and begin full participation in academic and co-curricular activities.',
                'icon' => 'fa-user-graduate',
                'status' => 'active',
            ],

        ];

        foreach ($steps as $step) {

            AdmissionProcess::updateOrCreate(
                [
                    'step_order' => $step['step_order']
                ],
                $step
            );

        }
    }
}