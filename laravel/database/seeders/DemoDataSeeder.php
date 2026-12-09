<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $today = today()->toDateString();
            $tomorrow = today()->addDay()->toDateString();
            $yesterday = today()->subDay()->toDateString();

            $roleIds = DB::table('roles')->pluck('id', 'name')->all();

            foreach ([
                'Supervisor',
                'Doctor',
                'Caregiver',
                'Patient',
                'Family Member',
            ] as $role) {
                if (! isset($roleIds[$role])) {
                    throw new RuntimeException("Missing role: {$role}. Run DatabaseSeeder first.");
                }
            }

            // Create a record only when its unique key does not exist.
            // Existing records are never overwritten.
            $ensureId = function (
                string $table,
                array $unique,
                array $values = [],
                bool $timestamps = true
            ): int {
                $query = DB::table($table);

                foreach ($unique as $column => $value) {
                    $query->where($column, $value);
                }

                $existing = $query->value('id');

                if ($existing !== null) {
                    return (int) $existing;
                }

                $record = array_merge($unique, $values);

                if ($timestamps) {
                    $record['created_at'] = now();
                    $record['updated_at'] = now();
                }

                return (int) DB::table($table)->insertGetId($record);
            };

            // Create demo users without changing existing accounts.
            $ensureUser = function (
                string $role,
                string $firstName,
                string $lastName,
                string $email,
                ?string $phone = null,
                ?string $dateOfBirth = null
            ) use ($roleIds): int {
                $existing = DB::table('users')
                    ->where('email', $email)
                    ->first();

                if ($existing) {
                    if ((int) $existing->role_id !== (int) $roleIds[$role]) {
                        throw new RuntimeException(
                            "The email {$email} already belongs to a different role."
                        );
                    }

                    return (int) $existing->id;
                }

                return (int) DB::table('users')->insertGetId([
                    'role_id' => $roleIds[$role],
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'date_of_birth' => $dateOfBirth,
                    'password' => Hash::make('DemoPass123!'),
                    'is_approved' => true,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            };

            // -------------------------------------------------
            // STAFF
            // -------------------------------------------------

            $supervisor = $ensureUser(
                'Supervisor',
                'Maria',
                'Bennett',
                'demo.supervisor@everwell.test',
                '717-555-0101'
            );

            $doctor1 = $ensureUser(
                'Doctor',
                'James',
                'Wilson',
                'dr.wilson@everwell.test',
                '717-555-0102'
            );

            $doctor2 = $ensureUser(
                'Doctor',
                'Lily',
                'Chen',
                'dr.chen@everwell.test',
                '717-555-0103'
            );

            $caregiver1 = $ensureUser(
                'Caregiver',
                'Alice',
                'Morgan',
                'caregiver.morgan@everwell.test',
                '717-555-0104'
            );

            $caregiver2 = $ensureUser(
                'Caregiver',
                'Robert',
                'Davis',
                'caregiver.davis@everwell.test',
                '717-555-0105'
            );

            $caregiver3 = $ensureUser(
                'Caregiver',
                'Sofia',
                'Patel',
                'caregiver.patel@everwell.test',
                '717-555-0106'
            );

            $staff = [
                [$supervisor, 'DEMO-SUP-001'],
                [$doctor1, 'DEMO-DOC-001'],
                [$doctor2, 'DEMO-DOC-002'],
                [$caregiver1, 'DEMO-CAR-001'],
                [$caregiver2, 'DEMO-CAR-002'],
                [$caregiver3, 'DEMO-CAR-003'],
            ];

            foreach ($staff as [$userId, $employeeNumber]) {
                $ensureId(
                    'employees',
                    ['user_id' => $userId],
                    [
                        'employee_number' => $employeeNumber,
                        'hire_date' => $today,
                    ]
                );
            }

            // -------------------------------------------------
            // PATIENT GROUPS
            // -------------------------------------------------

            $group1 = $ensureId(
                'patient_groups',
                ['name' => 'Everwell Demo - North Wing'],
                ['description' => 'Demo patient group for testing']
            );

            $group2 = $ensureId(
                'patient_groups',
                ['name' => 'Everwell Demo - South Wing'],
                ['description' => 'Demo patient group for testing']
            );

            // -------------------------------------------------
            // PATIENTS
            // -------------------------------------------------

            $patientUsers = [
                [
                    'Eleanor', 'Brooks',
                    'patient.eleanor@everwell.test',
                    $group1, 'Emily Brooks'
                ],
                [
                    'Harold', 'Jenkins',
                    'patient.harold@everwell.test',
                    $group1, 'Daniel Jenkins'
                ],
                [
                    'Margaret', 'Ellis',
                    'patient.margaret@everwell.test',
                    $group2, 'Claire Ellis'
                ],
                [
                    'Walter', 'Thompson',
                    'patient.walter@everwell.test',
                    $group2, 'Michael Thompson'
                ],
            ];

            $patients = [];

            foreach ($patientUsers as $index => $data) {
                [$first, $last, $email, $groupId, $emergencyContact] = $data;

                $userId = $ensureUser(
                    'Patient',
                    $first,
                    $last,
                    $email,
                    '717-555-02' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    '1940-01-15'
                );

                $patientId = $ensureId(
                    'patients',
                    ['user_id' => $userId],
                    [
                        'group_id' => $groupId,
                        'admission_date' => today()->subMonths(6)->toDateString(),
                        'emergency_contact_name' => $emergencyContact,
                        'emergency_contact_relationship' => 'Family Member',
                        'emergency_contact_phone' => '717-555-030' . ($index + 1),
                    ]
                );

                $patients[] = [
                    'id' => $patientId,
                    'group_id' => $groupId,
                ];
            }

            // --------------
            // FAMILY MEMBERS
            // --------------

            $familyUsers = [
                ['Emily', 'Brooks', 'family.emily@everwell.test'],
                ['Daniel', 'Jenkins', 'family.daniel@everwell.test'],
                ['Claire', 'Ellis', 'family.claire@everwell.test'],
                ['Michael', 'Thompson', 'family.michael@everwell.test'],
            ];

            foreach ($familyUsers as $index => $family) {
                [$first, $last, $email] = $family;

                $familyUserId = $ensureUser(
                    'Family Member',
                    $first,
                    $last,
                    $email
                );

                $ensureId(
                    'patient_family_members',
                    [
                        'patient_id' => $patients[$index]['id'],
                        'family_user_id' => $familyUserId,
                    ],
                    [
                        'family_code_hash' => Hash::make(Str::random(40)),
                        'relationship_to_patient' => 'Family Member',
                    ]
                );
            }

            // ----------------------------------------------
            // ROSTERS, CAREGIVER ASSIGNMENTS, AND DAILY CARE
            // ----------------------------------------------

            $createRoster = function (
                int $groupId,
                int $doctorId,
                array $caregiverIds,
                string $date,
                array $activitySchedule
            ) use (
                $supervisor,
                $patients,
                $ensureId
            ): void {
                // Never change an existing roster.
                $existingRoster = DB::table('rosters')
                    ->where('group_id', $groupId)
                    ->where('roster_date', $date)
                    ->first();

                if ($existingRoster) {
                    return;
                }

                $rosterId = DB::table('rosters')->insertGetId([
                    'group_id' => $groupId,
                    'supervisor_user_id' => $supervisor,
                    'roster_date' => $date,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $ensureId(
                    'roster_doctors',
                    [
                        'roster_id' => $rosterId,
                        'doctor_user_id' => $doctorId,
                    ],
                    [
                        'available_from' => '08:00:00',
                        'available_until' => '17:00:00',
                    ],
                    false
                );

                foreach ($caregiverIds as $index => $caregiverId) {
                    $ensureId(
                        'roster_caregivers',
                        [
                            'roster_id' => $rosterId,
                            'caregiver_user_id' => $caregiverId,
                        ],
                        [
                            'caregiver_slot' => $index + 1,
                        ],
                        false
                    );
                }

                $groupPatients = array_values(array_filter(
                    $patients,
                    fn ($patient) => $patient['group_id'] === $groupId
                ));

                foreach ($groupPatients as $index => $patient) {
                    $caregiverId = $caregiverIds[$index % count($caregiverIds)];

                    $ensureId(
                        'roster_patient_assignments',
                        [
                            'roster_id' => $rosterId,
                            'patient_id' => $patient['id'],
                        ],
                        [
                            'caregiver_user_id' => $caregiverId,
                        ],
                        false
                    );

                    $careRecordId = $ensureId(
                        'daily_care_records',
                        [
                            'patient_id' => $patient['id'],
                            'care_date' => $date,
                        ],
                        [
                            'status' => 'Scheduled',
                            'completed_by_user_id' => null,
                            'completed_at' => null,
                            'notes' => 'Demo daily care record',
                        ]
                    );

                    foreach ($activitySchedule as $activity) {
                        [$type, $time, $status] = $activity;

                        $ensureId(
                            'activity_records',
                            [
                                'care_record_id' => $careRecordId,
                                'activity_type' => $type,
                            ],
                            [
                                'status' => $status,
                                'scheduled_at' => $date . ' ' . $time,
                                'completed_at' => null,
                                'completed_by_user_id' => null,
                                'notes' => 'Demo activity',
                            ]
                        );
                    }
                }
            };

            $todayActivities = [
                ['Morning Wellness Check', '05:00:00', 'Missed'],
                ['Medication Assistance', '06:00:00', 'Missed'],
                ['Evening Wellness Check', '07:00:00', 'Missed'],
            ];

            $tomorrowActivities = [
                ['Morning Wellness Check', '08:00:00', 'Pending'],
                ['Medication Assistance', '12:00:00', 'Pending'],
                ['Evening Wellness Check', '16:00:00', 'Pending'],
            ];

            $createRoster(
                $group1,
                $doctor1,
                [$caregiver1, $caregiver2],
                $today,
                $todayActivities
            );

            $createRoster(
                $group2,
                $doctor2,
                [$caregiver2, $caregiver3],
                $today,
                $todayActivities
            );

            $createRoster(
                $group1,
                $doctor1,
                [$caregiver1, $caregiver2],
                $tomorrow,
                $tomorrowActivities
            );

            $createRoster(
                $group2,
                $doctor2,
                [$caregiver2, $caregiver3],
                $tomorrow,
                $tomorrowActivities
            );

            // -------------------
            // FUTURE APPOINTMENTS
            // -------------------

            foreach ($patients as $index => $patient) {
                $doctorId = $patient['group_id'] === $group1
                    ? $doctor1
                    : $doctor2;

                $appointmentTime = $index % 2 === 0
                    ? '10:00:00'
                    : '11:00:00';

                $ensureId(
                    'appointments',
                    [
                        'patient_id' => $patient['id'],
                        'appointment_date' => $tomorrow,
                    ],
                    [
                        'doctor_user_id' => $doctorId,
                        'appointment_time' => $appointmentTime,
                        'status' => 'Scheduled',
                        'meeting_confirmed' => false,
                        'notes' => 'Demo appointment',
                    ]
                );
            }

            // ---------------------------------------------------
            // HISTORICAL COMPLETED APPOINTMENTS AND PRESCRIPTIONS
            // ---------------------------------------------------

            foreach ($patients as $index => $patient) {
                $doctorId = $patient['group_id'] === $group1
                    ? $doctor1
                    : $doctor2;

                $appointmentId = $ensureId(
                    'appointments',
                    [
                        'patient_id' => $patient['id'],
                        'appointment_date' => $yesterday,
                    ],
                    [
                        'doctor_user_id' => $doctorId,
                        'appointment_time' => '10:00:00',
                        'status' => 'Completed',
                        'meeting_confirmed' => true,
                        'notes' => 'Demo completed appointment',
                    ]
                );

                $appointment = DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->first();

                // Do not create an approved prescription for an
                // appointment that was not completed and confirmed.
                if (
                    $appointment->status !== 'Completed'
                    || ! $appointment->meeting_confirmed
                ) {
                    continue;
                }

                $prescriptionId = $ensureId(
                    'prescriptions',
                    ['appointment_id' => $appointmentId],
                    [
                        'patient_id' => $patient['id'],
                        'prescribed_by_user_id' => $doctorId,
                        'status' => 'Approved',
                        'doctor_comments' => 'Demo approved prescription',
                        'approved_at' => now()->subDay(),
                    ]
                );

                $prescriptionStatus = DB::table('prescriptions')
                    ->where('id', $prescriptionId)
                    ->value('status');

                if ($prescriptionStatus !== 'Approved') {
                    continue;
                }

                $medications = [
                    [
                        'name' => 'Demo Morning Medication',
                        'dosage' => 'One tablet',
                        'slot' => 'Morning',
                    ],
                    [
                        'name' => 'Demo Evening Medication',
                        'dosage' => 'One tablet',
                        'slot' => 'Evening',
                    ],
                ];

                foreach ($medications as $medication) {
                    $ensureId(
                        'prescription_medications',
                        [
                            'prescription_id' => $prescriptionId,
                            'time_slot' => $medication['slot'],
                        ],
                        [
                            'medication_name' => $medication['name'],
                            'dosage' => $medication['dosage'],
                            'instructions' => 'Demo medication for testing',
                            'active_from' => $yesterday,
                            'active_until' => null,
                            'is_active' => true,
                        ]
                    );
                }
            }
        });

        $this->command?->info('Demo data seeded successfully.');
        $this->command?->info('Demo account password: DemoPass123!');
    }
}