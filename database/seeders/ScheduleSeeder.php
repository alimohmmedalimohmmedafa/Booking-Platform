<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Generate schedules for the next 30 days
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(30);
        
        // Time slots for each day
        $timeSlots = [
            ['09:00', '09:30'],
            ['09:30', '10:00'],
            ['10:00', '10:30'],
            ['10:30', '11:00'],
            ['11:00', '11:30'],
            ['11:30', '12:00'],
            ['12:00', '12:30'],
            ['12:30', '13:00'],
            ['14:00', '14:30'],
            ['14:30', '15:00'],
            ['15:00', '15:30'],
            ['15:30', '16:00'],
            ['16:00', '16:30'],
            ['16:30', '17:00'],
        ];
        
        $schedules = [];
        
        // Generate schedules for each day
        while ($startDate->lte($endDate)) {
            // Skip weekends (Saturday and Sunday)
            if ($startDate->dayOfWeek !== Carbon::SATURDAY && $startDate->dayOfWeek !== Carbon::SUNDAY) {
                
                foreach ($timeSlots as $slot) {
                    $status = $this->getRandomStatus();
                    
                    $schedules[] = [
                        'date' => $startDate->format('Y-m-d'),
                        'start_time' => $slot[0],
                        'end_time' => $slot[1],
                        'status' => $status,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            
            $startDate->addDay();
        }
        
        // Insert all schedules in bulk
        DB::table('schedules')->insert($schedules);
        
        $this->command->info('Schedule data seeded successfully!');
        $this->command->info('Total schedules created: ' . count($schedules));
    }
    
    /**
     * Get random status with 70% available and 30% booked
     */
    private function getRandomStatus(): string
    {
        // 70% chance of being available, 30% chance of being booked
        return rand(1, 100) <= 70 ? 'available' : 'booked';
    }
}
