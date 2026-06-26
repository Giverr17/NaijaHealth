@extends('layouts.app')
@section('title', 'Pending Doctor Verifications — NaijaHealth')

@section('content')
<div class="px-6 py-8 w-full max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <div class="text-sm text-brand-mid mb-6 font-semibold">
        Admin &rsaquo; <span class="text-brand-dark">Doctor Verifications</span>
    </div>

    <!-- Top stats row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-orange-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Pending Review</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">8</div>
        </div>
        <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-green-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Total Verified</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">42</div>
        </div>
        <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-red-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Rejected</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">3</div>
        </div>
        <div class="bg-white border border-brand-border rounded-[14px] p-5 shadow-sm border-l-4 border-l-blue-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Avg Review Time</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">48<span class="text-xl">h</span></div>
        </div>
    </div>

    <!-- Filter bar -->
    <div class="bg-white border border-brand-border rounded-[14px] p-4 mb-5 shadow-sm flex flex-col md:flex-row items-center gap-4">
        <div class="flex-1 w-full">
            <input type="text" placeholder="Search by name or MDCN number…" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
        </div>
        <div class="w-full md:w-auto">
            <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans pr-8">
                <option>All Statuses</option>
                <option selected>Pending</option>
                <option>Verified</option>
                <option>Rejected</option>
            </select>
        </div>
        <div class="w-full md:w-auto">
            <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans pr-8">
                <option>All Specialties</option>
                <option>General Practice</option>
                <option>Paediatrics</option>
                <option>Obstetrics & Gynaecology</option>
            </select>
        </div>
        <div class="w-full md:w-auto">
            <button class="w-full border border-primary text-primary hover:bg-brand-bg3 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                Export List
            </button>
        </div>
    </div>

    <!-- Main card -->
    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg/50">
            <h3 class="font-bold text-brand-dark">Pending Verification Requests</h3>
            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">8 Awaiting Review</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-brand-border text-xs uppercase tracking-wider text-brand-mid font-semibold">
                        <th class="px-5 py-3">Doctor</th>
                        <th class="px-5 py-3">MDCN Number</th>
                        <th class="px-5 py-3">Specialty</th>
                        <th class="px-5 py-3">Submitted</th>
                        <th class="px-5 py-3">Documents</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border text-sm">
                    
                    <!-- Row 1 -->
                    <tr class="hover:bg-brand-bg3/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-bg3 text-primary flex items-center justify-center font-bold font-heading text-sm shrink-0">EN</div>
                                <div>
                                    <div class="font-bold text-brand-dark">Dr. Emeka Nwosu</div>
                                    <div class="text-xs text-brand-mid">emeka.dr@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-medium text-brand-dark">MD/2020/12345</td>
                        <td class="px-5 py-4 text-brand-mid">General Practice</td>
                        <td class="px-5 py-4">
                            <div class="text-brand-dark">14 May 2026</div>
                            <div class="text-xs text-brand-mid">2 hours ago</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 text-green-600 text-xs font-bold">
                                <span>✓ License</span>
                                <span>✓ ID</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Pending</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="#" class="inline-block bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Review</a>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr class="hover:bg-brand-bg3/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold font-heading text-sm shrink-0">FB</div>
                                <div>
                                    <div class="font-bold text-brand-dark">Dr. Fatima Bello</div>
                                    <div class="text-xs text-brand-mid">fatima.b@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-medium text-brand-dark">MD/2018/08921</td>
                        <td class="px-5 py-4 text-brand-mid">Obstetrics & Gynaecology</td>
                        <td class="px-5 py-4">
                            <div class="text-brand-dark">13 May 2026</div>
                            <div class="text-xs text-brand-mid">1 day ago</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 text-green-600 text-xs font-bold">
                                <span>✓ License</span>
                                <span>✓ ID</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Pending</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="#" class="inline-block bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Review</a>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="hover:bg-brand-bg3/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center font-bold font-heading text-sm shrink-0">SM</div>
                                <div>
                                    <div class="font-bold text-brand-dark">Dr. Sule Musa</div>
                                    <div class="text-xs text-brand-mid">sule.m@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-medium text-brand-dark">MD/2015/04532</td>
                        <td class="px-5 py-4 text-brand-mid">Cardiology</td>
                        <td class="px-5 py-4">
                            <div class="text-brand-dark">12 May 2026</div>
                            <div class="text-xs text-brand-mid">2 days ago</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 text-xs font-bold">
                                <span class="text-green-600">✓ License</span>
                                <span class="text-red-600">✗ ID</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Pending</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="#" class="inline-block bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Review</a>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr class="bg-gray-50/50 hover:bg-gray-50 transition-colors opacity-75">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold font-heading text-sm shrink-0">CE</div>
                                <div>
                                    <div class="font-bold text-brand-dark">Dr. Chidi Eze</div>
                                    <div class="text-xs text-brand-mid">chidi.e@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-medium text-brand-dark">MD/2019/07741</td>
                        <td class="px-5 py-4 text-brand-mid">Paediatrics</td>
                        <td class="px-5 py-4">
                            <div class="text-brand-dark">10 May 2026</div>
                            <div class="text-xs text-brand-mid">Verified 3 days ago</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 text-green-600 text-xs font-bold">
                                <span>✓ License</span>
                                <span>✓ ID</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Verified</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="#" class="inline-block border border-primary text-primary hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white">View</a>
                        </td>
                    </tr>

                    <!-- Row 5 -->
                    <tr class="bg-gray-50/50 hover:bg-gray-50 transition-colors opacity-75">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold font-heading text-sm shrink-0">AY</div>
                                <div>
                                    <div class="font-bold text-brand-dark">Dr. Aisha Yusuf</div>
                                    <div class="text-xs text-brand-mid">aisha.y@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-medium text-brand-dark">MD/2021/09234</td>
                        <td class="px-5 py-4 text-brand-mid">Dermatology</td>
                        <td class="px-5 py-4">
                            <div class="text-brand-dark">9 May 2026</div>
                            <div class="text-xs text-brand-mid">Rejected 5 days ago</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 text-green-600 text-xs font-bold">
                                <span>✓ License</span>
                                <span>✓ ID</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap">Rejected</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="#" class="inline-block border border-primary text-primary hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white">View</a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
        
        <div class="px-5 py-4 border-t border-brand-border bg-gray-50 flex items-center justify-between text-sm">
            <span class="text-brand-mid">Showing 1 to 5 of 42 entries</span>
            <div class="flex gap-2">
                <button class="px-3 py-1 border border-brand-border rounded text-brand-mid opacity-50 cursor-not-allowed bg-white">Previous</button>
                <button class="px-3 py-1 border border-brand-border rounded text-brand-dark hover:bg-gray-100 bg-white">Next</button>
            </div>
        </div>
    </div>
</div>
@endsection
