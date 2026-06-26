<div>
    @section('title', 'Application Pending — NaijaHealth')
    @section('container_width', 'max-w-xl')

    <div class="max-w-lg mx-auto w-full text-center">
        
        <!-- Top illustration area -->
        <div class="bg-orange-50 border border-orange-200 rounded-full w-24 h-24 mx-auto mb-6 flex items-center justify-center shadow-sm">
            <span class="text-5xl">⏳</span>
        </div>

        <!-- Heading -->
        <h2 class="font-heading text-2xl font-bold text-brand-dark mb-3">
            Your Application is Under Review
        </h2>

        <!-- Subtext -->
        <p class="text-brand-mid text-sm leading-relaxed mb-8">
            Thank you, {{ auth()->user()->name }}. Your credentials have been submitted successfully. Our team is reviewing your MDCN registration and documents. This typically takes 24–48 hours.
        </p>

        <!-- Status card -->
        <div class="bg-white border border-brand-border rounded-[14px] p-5 mb-5 text-left shadow-sm">
            <h3 class="font-bold text-brand-dark text-sm mb-4">Submission Summary</h3>
            
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <span class="text-lg">📋</span>
                    <div class="flex-1">
                        <div class="text-xs text-brand-mid font-semibold">MDCN Number</div>
                        <div class="text-sm font-medium text-brand-dark">{{ $verification->mdcn_number }}</div>
                    </div>
                </div>
                
                <div class="flex items-start gap-3">
                    <span class="text-lg">🏥</span>
                    <div class="flex-1">
                        <div class="text-xs text-brand-mid font-semibold">Specialty</div>
                        <div class="text-sm font-medium text-brand-dark">{{ $verification->specialty }}</div>
                    </div>
                </div>
                
                <div class="flex items-start gap-3">
                    <span class="text-lg">📅</span>
                    <div class="flex-1">
                        <div class="text-xs text-brand-mid font-semibold">Submitted</div>
                        <div class="text-sm font-medium text-brand-dark">{{ $verification->created_at->format('j M Y, g:i A') }}</div>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 items-center">
                    <span class="text-lg">🔄</span>
                    <div class="flex-1 flex justify-between items-center">
                        <div class="text-xs text-brand-mid font-semibold">Status</div>
                        <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Under Review</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress indicator -->
        <div class="bg-white border border-brand-border rounded-[14px] p-5 mb-6 text-left shadow-sm">
            <h3 class="font-bold text-brand-dark text-sm mb-4">Verification Progress</h3>
            
            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <span class="text-lg mt-0.5">✅</span>
                    <div>
                        <div class="text-sm font-bold text-green-700">Step 1: Application Submitted</div>
                    </div>
                </div>
                
                <div class="flex items-start gap-3">
                    <span class="text-lg mt-0.5">🔄</span>
                    <div>
                        <div class="text-sm font-bold text-orange-600">Step 2: Document Review</div>
                        <div class="text-xs text-brand-mid mt-0.5">Our team is verifying your MDCN credentials</div>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 opacity-50">
                    <span class="text-lg mt-0.5">⬜</span>
                    <div>
                        <div class="text-sm font-bold text-gray-500">Step 3: Decision</div>
                        <div class="text-xs text-brand-mid mt-0.5">You will be notified by email</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info box -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700 mb-8 text-left leading-relaxed">
            📧 You will receive an email at <strong>{{ auth()->user()->email }}</strong> once your verification is complete. Check your spam folder if you don't hear from us within 48 hours.
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col gap-4">
            <button type="button" wire:click="refreshStatus" wire:loading.attr="disabled" class="w-full border border-primary text-primary hover:bg-brand-bg3 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors flex justify-center items-center gap-2">
                <span wire:loading.remove wire:target="refreshStatus">Refresh Status</span>
                <span wire:loading wire:target="refreshStatus">Refreshing...</span>
            </button>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="text-xs text-brand-mid hover:text-primary transition-colors underline text-center">
                    Logout
                </button>
            </form>
        </div>

    </div>
</div>
