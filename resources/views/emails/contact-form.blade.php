<!-- resources/views/emails/contact-form-submitted.blade.php -->
@component('mail::message')
# New Contact Form Submission

**Name:** {{ $contact->name }}  
**Email:** {{ $contact->email }}  
**Subject:** {{ $contact->subject }}  

**Message:**  
{{ $contact->message }}

Thanks,  
{{ config('app.name') }}
@endcomponent