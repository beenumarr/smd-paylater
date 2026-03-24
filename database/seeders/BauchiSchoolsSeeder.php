<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class BauchiSchoolsSeeder extends Seeder
{
    /**
     * Seed 3 real schools in Bauchi State with 5 teachers each.
     */
    public function run(): void
    {
        $schools = [
            [
                'school' => [
                    'name' => 'Abubakar Tafawa Balewa University International Secondary School',
                    'code' => 'BAU-ATBU-ISS',
                    'contact_person' => 'Musa Adamu',
                    'contact_phone' => '+2348031000101',
                    'contact_email' => 'admin@atbuissbauchi.edu.ng',
                    'address' => 'Yelwa Campus Road, Bauchi, Bauchi State, Nigeria',
                    'notes' => 'Seeded sample school from Bauchi State.',
                ],
                'teachers' => [
                    [
                        'external_id' => 'BAU-ATBU-T001',
                        'name' => 'Amina Ibrahim',
                        'staff_id' => 'ATBU/TCH/001',
                        'phone' => '+2348032000101',
                        'email' => 'amina.ibrahim@atbuissbauchi.edu.ng',
                        'notes' => 'Mathematics teacher.',
                    ],
                    [
                        'external_id' => 'BAU-ATBU-T002',
                        'name' => 'Sani Muhammad',
                        'staff_id' => 'ATBU/TCH/002',
                        'phone' => '+2348032000102',
                        'email' => 'sani.muhammad@atbuissbauchi.edu.ng',
                        'notes' => 'English language teacher.',
                    ],
                    [
                        'external_id' => 'BAU-ATBU-T003',
                        'name' => 'Maryam Usman',
                        'staff_id' => 'ATBU/TCH/003',
                        'phone' => '+2348032000103',
                        'email' => 'maryam.usman@atbuissbauchi.edu.ng',
                        'notes' => 'Biology teacher.',
                    ],
                    [
                        'external_id' => 'BAU-ATBU-T004',
                        'name' => 'Yakubu Aliyu',
                        'staff_id' => 'ATBU/TCH/004',
                        'phone' => '+2348032000104',
                        'email' => 'yakubu.aliyu@atbuissbauchi.edu.ng',
                        'notes' => 'Physics teacher.',
                    ],
                    [
                        'external_id' => 'BAU-ATBU-T005',
                        'name' => 'Zainab Suleiman',
                        'staff_id' => 'ATBU/TCH/005',
                        'phone' => '+2348032000105',
                        'email' => 'zainab.suleiman@atbuissbauchi.edu.ng',
                        'notes' => 'Civic education teacher.',
                    ],
                ],
            ],
            [
                'school' => [
                    'name' => 'Government Girls College, Bauchi',
                    'code' => 'BAU-GGC-BAUCHI',
                    'contact_person' => 'Fatima Bello',
                    'contact_phone' => '+2348031000201',
                    'contact_email' => 'info@ggcbauchi.edu.ng',
                    'address' => 'Railway Road, Bauchi, Bauchi State, Nigeria',
                    'notes' => 'Seeded sample school from Bauchi State.',
                ],
                'teachers' => [
                    [
                        'external_id' => 'BAU-GGC-T001',
                        'name' => 'Halima Garba',
                        'staff_id' => 'GGC/TCH/001',
                        'phone' => '+2348032000201',
                        'email' => 'halima.garba@ggcbauchi.edu.ng',
                        'notes' => 'Economics teacher.',
                    ],
                    [
                        'external_id' => 'BAU-GGC-T002',
                        'name' => 'Rahila Abubakar',
                        'staff_id' => 'GGC/TCH/002',
                        'phone' => '+2348032000202',
                        'email' => 'rahila.abubakar@ggcbauchi.edu.ng',
                        'notes' => 'Literature teacher.',
                    ],
                    [
                        'external_id' => 'BAU-GGC-T003',
                        'name' => 'Nafisa Ahmed',
                        'staff_id' => 'GGC/TCH/003',
                        'phone' => '+2348032000203',
                        'email' => 'nafisa.ahmed@ggcbauchi.edu.ng',
                        'notes' => 'Chemistry teacher.',
                    ],
                    [
                        'external_id' => 'BAU-GGC-T004',
                        'name' => 'Bilkisu Idris',
                        'staff_id' => 'GGC/TCH/004',
                        'phone' => '+2348032000204',
                        'email' => 'bilkisu.idris@ggcbauchi.edu.ng',
                        'notes' => 'Government teacher.',
                    ],
                    [
                        'external_id' => 'BAU-GGC-T005',
                        'name' => 'Khadija Lawal',
                        'staff_id' => 'GGC/TCH/005',
                        'phone' => '+2348032000205',
                        'email' => 'khadija.lawal@ggcbauchi.edu.ng',
                        'notes' => 'Home economics teacher.',
                    ],
                ],
            ],
            [
                'school' => [
                    'name' => 'Federal Government Girls College, Azare',
                    'code' => 'BAU-FGGC-AZARE',
                    'contact_person' => 'Aishatu Shehu',
                    'contact_phone' => '+2348031000301',
                    'contact_email' => 'principal@fggcazare.edu.ng',
                    'address' => 'Azare, Katagum LGA, Bauchi State, Nigeria',
                    'notes' => 'Seeded sample school from Bauchi State.',
                ],
                'teachers' => [
                    [
                        'external_id' => 'BAU-FGGC-T001',
                        'name' => 'Joseph Daniel',
                        'staff_id' => 'FGGC/TCH/001',
                        'phone' => '+2348032000301',
                        'email' => 'joseph.daniel@fggcazare.edu.ng',
                        'notes' => 'Agricultural science teacher.',
                    ],
                    [
                        'external_id' => 'BAU-FGGC-T002',
                        'name' => 'Rukayya Maina',
                        'staff_id' => 'FGGC/TCH/002',
                        'phone' => '+2348032000302',
                        'email' => 'rukayya.maina@fggcazare.edu.ng',
                        'notes' => 'Geography teacher.',
                    ],
                    [
                        'external_id' => 'BAU-FGGC-T003',
                        'name' => 'Ibrahim Saleh',
                        'staff_id' => 'FGGC/TCH/003',
                        'phone' => '+2348032000303',
                        'email' => 'ibrahim.saleh@fggcazare.edu.ng',
                        'notes' => 'Further mathematics teacher.',
                    ],
                    [
                        'external_id' => 'BAU-FGGC-T004',
                        'name' => 'Grace Peter',
                        'staff_id' => 'FGGC/TCH/004',
                        'phone' => '+2348032000304',
                        'email' => 'grace.peter@fggcazare.edu.ng',
                        'notes' => 'Computer studies teacher.',
                    ],
                    [
                        'external_id' => 'BAU-FGGC-T005',
                        'name' => 'Maimuna Yakubu',
                        'staff_id' => 'FGGC/TCH/005',
                        'phone' => '+2348032000305',
                        'email' => 'maimuna.yakubu@fggcazare.edu.ng',
                        'notes' => 'Islamic studies teacher.',
                    ],
                ],
            ],
        ];

        foreach ($schools as $entry) {
            $school = School::updateOrCreate(
                ['code' => $entry['school']['code']],
                $entry['school']
            );

            foreach ($entry['teachers'] as $teacherData) {
                Teacher::updateOrCreate(
                    ['staff_id' => $teacherData['staff_id']],
                    [
                        ...$teacherData,
                        'school_id' => $school->id,
                    ]
                );
            }
        }
    }
}
