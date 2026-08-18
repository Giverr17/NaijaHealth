<div>
    @section('title', 'Doctor Verifications — NaijaHealth')

    <div class="px-6 py-8 w-full max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <div class="text-sm text-brand-mid mb-6 font-semibold">
            Admin &rsaquo; <span class="text-brand-dark">Doctor Verifications</span>
        </div>

        <!-- Top stats row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-orange-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Pending Review</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ \App\Models\DoctorVerification::where('status', \App\Enums\DoctorVerificationStatus::Pending)->count() }}</div>
            </div>
            <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-green-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Total Verified</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ \App\Models\DoctorVerification::where('status', \App\Enums\DoctorVerificationStatus::Approved)->count() }}</div>
            </div>
            <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-red-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Rejected</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ \App\Models\DoctorVerification::where('status', \App\Enums\DoctorVerificationStatus::Rejected)->count() }}</div>
            </div>
            <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-blue-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Total Submissions</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ \App\Models\DoctorVerification::count() }}</div>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="bg-white border border-brand-border rounded-[14px] p-4 mb-5 shadow-sm flex flex-col md:flex-row items-center gap-4">
            <div class="flex-1 w-full">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or MDCN number…" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            </div>
            <div class="w-full md:w-auto">
                <select wire:model.live="statusFilter" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans pr-8">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Verified</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <!-- Main card -->
        <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg/50">
                <h3 class="font-bold text-brand-dark">Verification Requests</h3>
                <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">{{ $verifications->total() }} Records</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-brand-border text-xs uppercase tracking-wider text-brand-mid font-semibold">
                            <th class="px-5 py-3">Doctor</th>
                            <th class="px-5 py-3">MDCN Number</th>
                            <th class="px-5 py-3">Specialty</th>
                            <th class="px-5 py-3">Submitted</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border text-sm">
                        @forelse($verifications as $verification)
                        <tr class="hover:bg-brand-bg3/50 transition-colors {{ $verification->status !== \App\Enums\DoctorVerificationStatus::Pending ? 'bg-gray-50/50 opacity-75' : '' }}">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-bg3 text-primary flex items-center justify-center font-bold font-heading text-sm shrink-0">
                                        {{ substr($verification->legal_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-brand-dark">{{ $verification->legal_name }}</div>
                                        <div class="text-xs text-brand-mid">{{ $verification->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-medium text-brand-dark">{{ $verification->mdcn_number }}</td>
                            <td class="px-5 py-4 text-brand-mid">{{ $verification->specialty }}</td>
                            <td class="px-5 py-4">
                                <div class="text-brand-dark">{{ $verification->created_at->format('j M Y') }}</div>
                                <div class="text-xs text-brand-mid">{{ $verification->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-5 py-4">
                                @if($verification->status === \App\Enums\DoctorVerificationStatus::Pending)
                                    <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Pending</span>
                                @elseif($verification->status === \App\Enums\DoctorVerificationStatus::Approved)
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Verified</span>
                                @else
                                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Rejected</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.doctors.review', $verification->id) }}" class="inline-block {{ $verification->status === \App\Enums\DoctorVerificationStatus::Pending ? 'bg-primary hover:bg-primary-light text-white border-transparent' : 'border-primary text-primary hover:bg-brand-bg3 bg-white' }} border px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                                    {{ $verification->status === \App\Enums\DoctorVerificationStatus::Pending ? 'Review' : 'View' }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-brand-mid">
                                No verification requests found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-5 py-4 border-t border-brand-border bg-gray-50 flex items-center justify-between text-sm">
                {{ $verifications->links() }}
            </div>
        </div>
    </div>
</div>
