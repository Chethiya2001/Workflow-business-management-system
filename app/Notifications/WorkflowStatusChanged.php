<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\WorkflowInstance;
use App\Models\WorkflowTransition;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkflowStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public WorkflowInstance $instance,
        public WorkflowTransition $transition,
        public User $performer,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Workflow Status Updated')
            ->line("A workflow has been updated by {$this->performer->name}.")
            ->line("Action: {$this->transition->label}")
            ->line("New status: {$this->instance->status}")
            ->action('View Dashboard', url('/dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Workflow Status Updated',
            'message' => "{$this->performer->name} performed: {$this->transition->label}",
            'instance_id' => $this->instance->id,
            'status' => $this->instance->status,
            'action' => $this->transition->action,
        ];
    }
}
