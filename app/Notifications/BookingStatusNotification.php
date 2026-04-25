<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        private Booking $booking,
        private string $status
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statusText = $this->status === Booking::STATUS_CONFIRMED ? 'confirmed' : 'rejected';
        $statusColor = $this->status === Booking::STATUS_CONFIRMED ? 'success' : 'danger';
        $statusIcon = $this->status === Booking::STATUS_CONFIRMED ? '✅' : '❌';

        return (new MailMessage)
            ->subject("Booking #{$this->booking->id} Status Update")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your booking status has been updated.")
            ->line("Booking Details:")
            ->line("- Booking ID: #{$this->booking->id}")
            ->line("- Date: {$this->booking->schedule->date->format('M d, Y')}")
            ->line("- Time: {$this->booking->schedule->start_time->format('h:i A')} - {$this->booking->schedule->end_time->format('h:i A')}")
            ->line("- Status: {$statusIcon} " . ucfirst($statusText))
            ->line($this->status === Booking::STATUS_CONFIRMED 
                ? 'Your appointment has been confirmed. Please arrive on time.'
                : 'Your appointment has been rejected. Please contact us for more information.')
            ->action('View Booking Details', route('my.bookings.show', $this->booking->id))
            ->line('Thank you for using our appointment booking system!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $statusText = $this->status === Booking::STATUS_CONFIRMED ? 'confirmed' : 'rejected';
        
        return [
            'message' => "Your booking #{$this->booking->id} has been {$statusText}",
            'booking_id' => $this->booking->id,
            'status' => $this->status,
            'booking_date' => $this->booking->schedule->date->format('Y-m-d'),
            'booking_time' => $this->booking->schedule->start_time->format('H:i'),
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Get the notification's database type.
     */
    public function databaseType(): string
    {
        return 'booking_status';
    }

    /**
     * Get the notification's icon for UI display.
     */
    public function getIcon(): string
    {
        return $this->status === Booking::STATUS_CONFIRMED ? 'fas fa-check-circle' : 'fas fa-times-circle';
    }

    /**
     * Get the notification's color for UI display.
     */
    public function getColor(): string
    {
        return $this->status === Booking::STATUS_CONFIRMED ? 'success' : 'danger';
    }
}
