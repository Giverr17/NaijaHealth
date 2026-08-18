<?php

namespace App\Http\Middleware;

use App\Enums\DoctorVerificationStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDoctorIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Let admins bypass this check if they are acting as doctors for testing
        if ($user && $user->isAdmin()) {
            return $next($request);
        }

        if ($user && $user->isDoctor() && !$user->isAdmin()) {
            $verification = $user->doctorVerification;

            if (!$verification) {
                return redirect()->route('doctor.verify');
            }

            if ($verification->status === DoctorVerificationStatus::Pending) {
                return redirect()->route('doctor.verification.pending');
            }

            if ($verification->status === DoctorVerificationStatus::Rejected) {
                return redirect()->route('doctor.verification.rejected');
            }
            
            // If approved, pass through
        }

        return $next($request);
    }
}
