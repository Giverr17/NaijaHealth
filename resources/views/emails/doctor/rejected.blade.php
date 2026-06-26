<x-mail::message>
# Verification Update

Hello Dr. {{ $name }},

Thank you for your interest in joining NaijaHealth. We have reviewed your credential verification application.

Unfortunately, we were unable to approve your verification at this time for the following reason:

**{{ $reason }}**

Please log in to your account to review the details and resubmit your application with the correct documents or information.

<x-mail::button :url="route('doctor.verify')">
Resubmit Application
</x-mail::button>

If you have any questions, please reply to this email or contact our support team at support@naijahealth.ng.

Best regards,<br>
The NaijaHealth Team
</x-mail::message>
