<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Event;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Payment;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user if it doesn't exist
        if (!User::where('email', 'admin@eventease.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@eventease.com',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]);
        }

        // Create regular user if it doesn't exist
        if (!User::where('email', 'user@eventease.com')->exists()) {
            User::create([
                'name' => 'Regular User',
                'email' => 'user@eventease.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]);
        }

        // Create events
        $events = [
            [
                'name' => 'Halfday Meeting',
                'description' => 'A half-day meeting package including coffee break and lunch.',
                'price' => 500000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Full Day Meeting',
                'description' => 'A full-day meeting package including two coffee breaks and lunch.',
                'price' => 850000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Wedding Reception',
                'description' => 'Complete wedding reception package with catering and decoration.',
                'price' => 25000000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Birthday Party',
                'description' => 'Birthday celebration package with entertainment and catering.',
                'price' => 7500000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Corporate Gala',
                'description' => 'Formal corporate event with dinner and entertainment.',
                'price' => 15000000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Product Launch',
                'description' => 'Event package for product launches including AV equipment and catering.',
                'price' => 12000000,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        // Create rooms
        $rooms = [
            [
                'name' => 'Grand Ballroom',
                'description' => 'Our largest venue suitable for weddings and large corporate events.',
                'capacity' => 500,
                'price_per_hour' => 5000000,
                'image' => null,
                'is_available' => true,
            ],
            [
                'name' => 'Executive Meeting Room',
                'description' => 'Professional meeting room with state-of-the-art AV equipment.',
                'capacity' => 20,
                'price_per_hour' => 750000,
                'image' => null,
                'is_available' => true,
            ],
            [
                'name' => 'Conference Hall',
                'description' => 'Medium-sized venue perfect for conferences and seminars.',
                'capacity' => 150,
                'price_per_hour' => 2000000,
                'image' => null,
                'is_available' => true,
            ],
            [
                'name' => 'Garden Terrace',
                'description' => 'Beautiful outdoor venue for receptions and casual events.',
                'capacity' => 100,
                'price_per_hour' => 1500000,
                'image' => null,
                'is_available' => true,
            ],
            [
                'name' => 'VIP Lounge',
                'description' => 'Exclusive space for small gatherings and important meetings.',
                'capacity' => 30,
                'price_per_hour' => 1000000,
                'image' => null,
                'is_available' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }

        // Create guests
        $guests = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '081234567890',
                'company' => 'Pertamina',
                'address' => 'Jl. Sudirman No. 1, Jakarta',
                'notes' => 'VIP client',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '082345678901',
                'company' => 'Bank Mandiri',
                'address' => 'Jl. Gatot Subroto No. 10, Jakarta',
                'notes' => 'Repeat customer',
            ],
            [
                'name' => 'Ahmad Rizal',
                'email' => 'ahmad.rizal@example.com',
                'phone' => '083456789012',
                'company' => 'Telkom Indonesia',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta',
                'notes' => null,
            ],
            [
                'name' => 'Siti Nuraini',
                'email' => 'siti.nuraini@example.com',
                'phone' => '084567890123',
                'company' => 'Personal',
                'address' => 'Jl. Kemang Raya No. 15, Jakarta Selatan',
                'notes' => 'Wedding client',
            ],
            [
                'name' => 'David Wong',
                'email' => 'david.wong@example.com',
                'phone' => '085678901234',
                'company' => 'BCA',
                'address' => 'Jl. M.H. Thamrin No. 1, Jakarta',
                'notes' => null,
            ],
        ];

        foreach ($guests as $guest) {
            Guest::create($guest);
        }

        // Create reservations
        $statuses = ['confirmed', 'completed', 'cancelled'];
        $now = Carbon::now();

        for ($i = 0; $i < 20; $i++) {
            $eventId = rand(1, 6);
            $roomId = rand(1, 5);
            $guestId = rand(1, 5);
            $status = $statuses[rand(0, 2)];

            // Random dates
            $reservationDate = $now->copy()->addDays(rand(-30, 30));
            $arrivalDate = $reservationDate->copy()->addHours(rand(1, 5));
            $departureDate = $arrivalDate->copy()->addHours(rand(3, 8));

            // Get event price
            $event = Event::find($eventId);
            $totalAttendance = rand(10, 50);
            $pricePerPax = $event->price / 100; // Reduced price for sample data
            $totalAmount = $pricePerPax * $totalAttendance;

            // Determine if checked in based on dates and status
            $isCheckedIn = false;
            if ($status !== 'cancelled' && $arrivalDate->isPast() && !$departureDate->isPast()) {
                $isCheckedIn = true;
            }

            // Create reservation
            $reservation = Reservation::create([
                'guest_id' => $guestId,
                'event_id' => $eventId,
                'room_id' => $roomId,
                'reservation_date' => $reservationDate,
                'arrival_date' => $arrivalDate,
                'departure_date' => $departureDate,
                'total_attendance' => $totalAttendance,
                'price_per_pax' => $pricePerPax,
                'total_amount' => $totalAmount,
                'paid_amount' => $status === 'completed' ? $totalAmount : ($status === 'confirmed' ? $totalAmount * 0.5 : 0),
                'company' => Guest::find($guestId)->company,
                'status' => $status,
                'is_checked_in' => $isCheckedIn,
                'notes' => null,
            ]);

            // Create payments for the reservation
            if ($status !== 'cancelled') {
                $paymentMethods = ['cash', 'credit_card', 'bank_transfer', 'check'];
                $paymentAmount = $status === 'completed' ? $totalAmount : $totalAmount * 0.5;

                Payment::create([
                    'reservation_id' => $reservation->id,
                    'amount' => $paymentAmount,
                    'payment_method' => $paymentMethods[rand(0, 3)],
                    'transaction_id' => 'TRX' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                    'status' => 'completed',
                    'notes' => 'Initial payment',
                    'created_at' => $reservationDate->copy()->addHours(rand(1, 24)),
                ]);

                // Add second payment for completed reservations
                if ($status === 'completed' && rand(0, 1)) {
                    Payment::create([
                        'reservation_id' => $reservation->id,
                        'amount' => $totalAmount * 0.5,
                        'payment_method' => $paymentMethods[rand(0, 3)],
                        'transaction_id' => 'TRX' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                        'status' => 'completed',
                        'notes' => 'Final payment',
                        'created_at' => $arrivalDate->copy()->addHours(rand(1, 5)),
                    ]);
                }
            }
        }

        $this->call(RoomConfigurationSeeder::class);
    }
}
