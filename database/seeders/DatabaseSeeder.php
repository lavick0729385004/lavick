<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientVital;
use App\Models\MedicalHistory;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create departments
        $departments = [
            ['name' => 'General Medicine', 'code' => 'GM', 'description' => 'General medical care'],
            ['name' => 'Surgery', 'code' => 'SG', 'description' => 'Surgical procedures'],
            ['name' => 'Pediatrics', 'code' => 'PD', 'description' => 'Child health care'],
            ['name' => 'Cardiology', 'code' => 'CD', 'description' => 'Heart and cardiovascular'],
            ['name' => 'Orthopedics', 'code' => 'OR', 'description' => 'Bones and joints'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // Create doctors
        $doctorUsers = User::factory(5)->create();
        foreach ($doctorUsers as $index => $user) {
            Doctor::create([
                'user_id' => $user->id,
                'employee_id' => 'DOC-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'specialization' => collect(['Cardiologist', 'Surgeon', 'Pediatrician', 'Orthopedist', 'General Practitioner'])->get($index),
                'qualification' => 'MBBS, MD',
                'license_number' => 'LIC-' . str_random(8),
                'consultation_fee' => 50,
                'status' => 'active',
            ]);
        }

        // Create wards and beds
        $departmentIds = Department::pluck('id')->toArray();
        foreach ($departmentIds as $deptId) {
            for ($i = 1; $i <= 3; $i++) {
                $ward = Ward::create([
                    'name' => "Ward {$i}",
                    'department_id' => $deptId,
                    'ward_type' => collect(['general', 'private', 'icu'])->get($i - 1),
                    'total_beds' => 20,
                    'available_beds' => 15,
                    'daily_rate' => 50,
                ]);

                // Create beds for ward
                for ($b = 1; $b <= 20; $b++) {
                    Bed::create([
                        'ward_id' => $ward->id,
                        'bed_number' => 'B' . $b,
                        'status' => $b <= 5 ? 'occupied' : 'available',
                    ]);
                }
            }
        }

        // Create patients
        $adminUser = User::first();
        for ($i = 1; $i <= 10; $i++) {
            Patient::create([
                'first_name' => "John",
                'last_name' => "Doe {$i}",
                'date_of_birth' => now()->subYears(rand(18, 80)),
                'gender' => collect(['male', 'female'])->random(),
                'blood_group' => collect(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])->random(),
                'national_id' => '00' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'phone' => '+254712' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'email' => "patient{$i}@example.com",
                'emergency_contact_name' => "Family Member {$i}",
                'emergency_contact_phone' => '+254712' . str_pad($i + 100, 6, '0', STR_PAD_LEFT),
                'address' => "{$i} Main Street",
                'city' => 'Nairobi',
                'county' => 'Nairobi',
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]);
        }

        // Create medical histories
        $patients = Patient::all();
        $conditions = [
            ['type' => 'allergy', 'name' => 'Penicillin', 'severity' => 'severe'],
            ['type' => 'chronic', 'name' => 'Diabetes', 'severity' => 'moderate'],
            ['type' => 'chronic', 'name' => 'Hypertension', 'severity' => 'mild'],
            ['type' => 'surgery', 'name' => 'Appendectomy', 'severity' => null],
            ['type' => 'family', 'name' => 'Heart Disease', 'severity' => null],
        ];

        foreach ($patients as $patient) {
            for ($i = 0; $i < rand(1, 3); $i++) {
                $condition = $conditions[rand(0, count($conditions) - 1)];
                MedicalHistory::create([
                    'patient_id' => $patient->id,
                    'condition_type' => $condition['type'],
                    'condition_name' => $condition['name'],
                    'severity' => $condition['severity'],
                    'is_active' => true,
                ]);
            }
        }

        // Create appointments
        $doctors = Doctor::all();
        foreach ($patients->take(5) as $patient) {
            for ($i = 1; $i <= 3; $i++) {
                Appointment::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctors->random()->id,
                    'department_id' => $departmentIds[array_rand($departmentIds)],
                    'appointment_date' => now()->addDays(rand(1, 30)),
                    'appointment_time' => collect(['09:00', '10:00', '11:00', '14:00', '15:00'])->random(),
                    'duration_minutes' => 30,
                    'type' => collect(['consultation', 'follow_up', 'emergency'])->random(),
                    'status' => 'scheduled',
                    'reason' => 'Regular checkup',
                ]);
            }
        }

        // Create patient vitals
        foreach ($patients as $patient) {
            for ($i = 1; $i <= 3; $i++) {
                PatientVital::create([
                    'patient_id' => $patient->id,
                    'blood_pressure_systolic' => rand(110, 140),
                    'blood_pressure_diastolic' => rand(70, 90),
                    'pulse_rate' => rand(60, 100),
                    'temperature' => 37.0 + (rand(-10, 20) / 10),
                    'respiratory_rate' => rand(12, 20),
                    'oxygen_saturation' => rand(95, 100),
                    'weight' => rand(60, 100),
                    'height' => rand(160, 190),
                    'recorded_by' => $doctors->random()->user_id,
                    'recorded_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}
