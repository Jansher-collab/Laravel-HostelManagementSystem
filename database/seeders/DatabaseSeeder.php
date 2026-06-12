<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\HostelBlock;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\Student;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@hostel.edu',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // 3 Staff Users
        $staffNames = ['Muhammad Ali', 'Sara Khan', 'Ahmed Raza'];
        foreach ($staffNames as $i => $name) {
            User::create([
                'name'     => $name,
                'email'    => 'staff' . ($i + 1) . '@hostel.edu',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]);
        }

        // 5 Hostel Blocks
        $blocks = [];
        $blockData = [
            ['block_name' => 'Block A', 'description' => 'Ground floor block with garden view'],
            ['block_name' => 'Block B', 'description' => 'Second floor block, north wing'],
            ['block_name' => 'Block C', 'description' => 'South wing block with cafeteria access'],
            ['block_name' => 'Block D', 'description' => 'New block with modern facilities'],
            ['block_name' => 'Block E', 'description' => 'Postgraduate student block'],
        ];
        foreach ($blockData as $bd) {
            $blocks[] = HostelBlock::create($bd);
        }

        // 50 Rooms (10 per block)
        $rooms = [];
        foreach ($blocks as $block) {
            for ($r = 1; $r <= 10; $r++) {
                $roomNumber = $block->block_name . '-' . str_pad($r, 2, '0', STR_PAD_LEFT);
                $capacity = rand(1, 3);
                $statuses = ['available', 'available', 'available', 'full', 'maintenance'];
                $status = $statuses[array_rand($statuses)];
                $occupied = $status === 'full' ? $capacity : ($status === 'available' ? rand(0, $capacity - 1) : 0);

                $rooms[] = Room::create([
                    'hostel_block_id' => $block->id,
                    'room_number'     => $roomNumber,
                    'capacity'        => $capacity,
                    'occupied_beds'   => $occupied,
                    'status'          => $status,
                ]);
            }
        }

        // 20 Students
        $departments = ['Computer Science', 'Electrical Engineering', 'Business Administration', 'Mechanical Engineering', 'Civil Engineering', 'Mathematics', 'Physics', 'Chemistry'];
        $genders = ['male', 'female'];
        $students = [];

        for ($s = 1; $s <= 20; $s++) {
            $gender = $genders[array_rand($genders)];
            $names = $gender === 'male'
                ? ['Ali Hassan', 'Ahmed Khan', 'Usman Raza', 'Bilal Ahmed', 'Hamza Sheikh', 'Fahad Malik', 'Omar Farooq', 'Zain Abbas', 'Saad Iqbal', 'Talha Baig']
                : ['Ayesha Malik', 'Fatima Khan', 'Zara Ahmad', 'Hina Raza', 'Sana Mirza', 'Nadia Hussain', 'Amna Baig', 'Rabia Sheikh', 'Sadia Ali', 'Maria Iqbal'];
            $name = $names[array_rand($names)];

            $students[] = Student::create([
                'registration_no' => 'STU-2024-' . str_pad($s, 4, '0', STR_PAD_LEFT),
                'name'            => $name . ' #' . $s,
                'cnic'            => '42201-' . rand(1000000, 9999999) . '-' . rand(1, 9),
                'gender'          => $gender,
                'phone'           => '03' . rand(10, 49) . rand(1000000, 9999999),
                'email'           => strtolower(str_replace([' ', '#'], ['', ''], $name)) . $s . '@student.edu',
                'address'         => rand(1, 999) . ' Street, Karachi',
                'department'      => $departments[array_rand($departments)],
                'admission_date'  => now()->subMonths(rand(1, 24))->toDateString(),
            ]);
        }

        // Room Allocations for 15 students
        $availableRooms = collect($rooms)->where('status', '!=', 'maintenance')->values();
        $allocatedRooms = [];
        foreach (array_slice($students, 0, 15) as $student) {
            $room = $availableRooms->whereNotIn('id', $allocatedRooms)->first();
            if ($room) {
                RoomAllocation::create([
                    'student_id'      => $student->id,
                    'room_id'         => $room->id,
                    'allocation_date' => now()->subMonths(rand(1, 6))->toDateString(),
                    'status'          => 'active',
                ]);
                $allocatedRooms[] = $room->id;
            }
        }

        // Payments for each student (3 months)
        $months = ['January 2024', 'February 2024', 'March 2024', 'April 2024', 'May 2024'];
        foreach ($students as $student) {
            foreach (array_slice($months, 0, rand(2, 5)) as $month) {
                $statuses = ['paid', 'paid', 'paid', 'pending', 'overdue'];
                Payment::create([
                    'student_id'     => $student->id,
                    'amount'         => rand(5000, 15000),
                    'month'          => $month,
                    'payment_date'   => now()->subMonths(rand(0, 4))->toDateString(),
                    'payment_status' => $statuses[array_rand($statuses)],
                    'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                ]);
            }
        }

        // Complaints
        $complaintTypes = ['Maintenance', 'Noise', 'Cleanliness', 'Water Supply', 'Electricity', 'Security', 'Food'];
        $complaintStatuses = ['pending', 'in_progress', 'resolved', 'rejected'];
        foreach ($students as $i => $student) {
            if ($i % 2 === 0) {
                Complaint::create([
                    'student_id'     => $student->id,
                    'complaint_type' => $complaintTypes[array_rand($complaintTypes)],
                    'description'    => 'The issue needs immediate attention. Please look into this matter.',
                    'complaint_date' => now()->subDays(rand(1, 60))->toDateString(),
                    'status'         => $complaintStatuses[array_rand($complaintStatuses)],
                ]);
            }
        }

        // Visitors
        $relations = ['Father', 'Mother', 'Sibling', 'Friend', 'Uncle', 'Aunt'];
        foreach (array_slice($students, 0, 12) as $student) {
            Visitor::create([
                'student_id'   => $student->id,
                'visitor_name' => 'Visitor of ' . $student->name,
                'cnic'         => '42201-' . rand(1000000, 9999999) . '-' . rand(1, 9),
                'phone'        => '03' . rand(10, 49) . rand(1000000, 9999999),
                'relation'     => $relations[array_rand($relations)],
                'visit_date'   => now()->subDays(rand(1, 30))->toDateString(),
                'check_in'     => now()->subDays(rand(1, 30))->setTime(rand(9, 16), 0),
                'check_out'    => now()->subDays(rand(0, 1))->setTime(rand(17, 20), 0),
                'purpose'      => 'Family visit',
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('   Admin: admin@hostel.edu / password');
        $this->command->info('   Staff: staff1@hostel.edu / password');
    }
}