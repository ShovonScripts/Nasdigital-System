<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = [
        'name',          // Name entered in the contact form
        'email',         // Email address entered in the contact form
        'subject',       // Subject line of the message
        'message',       // The message body
        'ip_address',    // IP address of the submitter
        'user_agent',    // Browser user-agent of the submitter
        'is_read',       // Whether an admin has read this submission
        'reply_subject', // Subject used for the admin reply email (null = not replied yet)
        'reply_message', // Body of the admin reply email
        'replied_at',    // When the reply was sent (null = not replied yet)
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'replied_at' => 'datetime',
    ];

    public function hasReplied(): bool
    {
        return $this->replied_at !== null;
    }

    public function defaultReplySubject(): string
    {
        return str_starts_with(strtolower(trim((string) $this->subject)), 're:')
            ? (string) $this->subject
            : 'Re: '.$this->subject;
    }

    public function defaultReplyMessage(): string
    {
        return "Hi {$this->name},\n\n"
            ."Thank you for reaching out to Nas Digital.\n\n\n\n"
            .'Best regards,'."\n"
            .'Mr. Nasir'."\n"
            .'Nas Digital';
    }
}

