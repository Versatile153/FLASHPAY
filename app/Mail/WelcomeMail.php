<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeEmail extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $roleLabels = [
            'homeowner' => 'Homeowner',
            'supplier' => 'Supplier',
            'professional' => 'Professional',
            'manufacturer' => 'Manufacturer',
        ];
        
        $roleIcons = [
            'homeowner' => '🏠',
            'supplier' => '🏪',
            'professional' => '👷',
            'manufacturer' => '🏭',
        ];
        
        $roleLabel = $roleLabels[$notifiable->role] ?? 'Member';
        $icon = $roleIcons[$notifiable->role] ?? '👋';
        
        $verificationUrl = url('/verify-email/' . $notifiable->id . '/' . sha1($notifiable->email));

        return (new MailMessage)
            ->subject('Welcome to BuildWise Africa, ' . $notifiable->full_name . '!')
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->view('emails.welcome', [
                'user' => $notifiable,
                'roleLabel' => $roleLabel,
                'icon' => $icon,
                'verificationUrl' => $verificationUrl,
            ]);
    }
}