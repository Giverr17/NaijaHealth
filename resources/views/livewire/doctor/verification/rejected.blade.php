<div>
    @section('title', 'Application Rejected — NaijaHealth')
    @section('container_width', 'max-w-xl')

    <div class="max-w-lg mx-auto w-full text-center">
        
        <!-- Top illustration -->
        <div class="bg-red-50 border border-red-200 rounded-full w-24 h-24 mx-auto mb-6 flex items-center justify-center shadow-sm">
            <span class="text-5xl">❌</span>
        </div>

        <!-- Heading -->
        <h2 class="font-heading text-2xl font-bold text-brand-dark mb-3">
            Verification Unsuccessful
        </h2>

        <!-- Subtext -->
        <p class="text-brand-mid text-sm mb-8 leading-relaxed">
            Unfortunately, we were unable to verify your credentials at this time. Please review the reason below and resubmit your application.
        </p>

        <!-- Rejection reason card -->
        <div class="bg-red-50 border border-red-200 rounded-[14px] p-5 mb-5 text-left shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-lg">⚠️</span>
                <h3 class="text-red-700 font-bold text-sm">Reason for Rejection</h3>
            </div>
            
            <div class="border-t border-red-200 my-3"></div>
            
            <p class="text-sm text-red-700 leading-relaxed mb-4">
                {{ $verification->rejection_reason ?? 'Your application did not meet the verification criteria. Please ensure all details and documents match your MDCN registration exactly.' }}
            </p>
            
            <div class="text-xs text-red-500 font-medium">
                Reviewed by NaijaHealth Admin &middot; {{ $verification->reviewed_at ? $verification->reviewed_at->format('j M Y') : '' }}
            </div>
        </div>

        <!-- What to do next card -->
        <div class="bg-white border border-brand-border rounded-[14px] p-5 mb-6 text-left shadow-sm">
            <h3 class="font-bold text-brand-dark text-sm mb-4">What to do next</h3>
            
            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-brand-dark shrink-0">1</div>
                    <div class="text-sm text-brand-dark leading-snug pt-0.5">Review the rejection reason carefully above</div>
                </div>
                
                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-brand-dark shrink-0">2</div>
                    <div class="text-sm text-brand-dark leading-snug pt-0.5">Prepare the correct documents that match your MDCN registration</div>
                </div>
                
                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-brand-dark shrink-0">3</div>
                    <div class="text-sm text-brand-dark leading-snug pt-0.5">Click "Resubmit Application" below to try again</div>
                </div>
            </div>
        </div>

        <!-- Support box -->
        <div class="bg-brand-bg3 border border-brand-border rounded-lg p-4 text-sm text-brand-mid mb-8 text-left leading-relaxed shadow-sm">
            <strong>Need help?</strong> If you believe this rejection was made in error, contact our support team at <a href="mailto:support@naijahealth.ng" class="text-primary hover:underline font-semibold">support@naijahealth.ng</a>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col gap-3">
            <button type="button" wire:click="resubmit" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                Resubmit Application
            </button>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="block w-full border border-primary text-primary hover:bg-brand-bg3 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors text-center">
                    Logout
                </button>
            </form>
        </div>

    </div>
</div>
