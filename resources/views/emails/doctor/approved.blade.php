<x-mail::message>
# Verification Approved!

Hello Dr. {{ $name }},

Great news! Your medical credentials have been successfully verified by the NaijaHealth administration team.

Your MDCN registration (**{{ $mdcn_number }}**) is now active on our platform. You can now access all doctor features, including consultations, appointments, and the medical community.

<x-mail::button :url="route('doctor.dashboard')">
Go to Dashboard
</x-mail::button>

Thank you for joining our mission to improve healthcare accessibility in Nigeria.

Best regards,<br>
The NaijaHealth Team
</x-mail::message>
