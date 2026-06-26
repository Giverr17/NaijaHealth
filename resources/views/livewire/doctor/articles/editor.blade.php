<div>
    @section('title', ($isEdit ? 'Edit Article' : 'New Article') . ' — NaijaHealth')

    @section('topbar')
        <x-topbar title="Article Editor" breadcrumb="Doctor / My Articles / {{ $isEdit ? 'Edit' : 'Create' }}" />
    @endsection

    <div class="px-6 py-8 max-w-5xl">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="font-heading text-2xl font-bold text-brand-dark">{{ $isEdit ? 'Edit Your Article' : 'Write a New Article' }}</h2>
                <p class="text-sm text-brand-mid mt-1">Fill in the details below to share medical insights with the community.</p>
            </div>
            <a href="{{ route('doctor.articles.index') }}" class="text-sm font-semibold text-brand-mid hover:text-primary transition-colors">
                &larr; Back to List
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[14px] border border-brand-border p-6 shadow-sm">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5 uppercase tracking-wider">Article Title</label>
                            <input wire:model="title" type="text" placeholder="e.g. Understanding Malaria Prevention in Nigeria" class="w-full px-4 py-3 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-sans">
                            @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5 uppercase tracking-wider">Featured Image (Optional)</label>
                            <input wire:model="newImage" type="file" accept="image/*" class="w-full px-4 py-2 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-sans file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                            @error('newImage') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            
                            <div wire:loading wire:target="newImage" class="text-xs text-brand-mid mt-2">Uploading image...</div>
                            
                            @if ($newImage)
                                <div class="mt-4">
                                    <span class="block text-xs text-brand-mid mb-2">Image Preview:</span>
                                    <img src="{{ $newImage->temporaryUrl() }}" class="h-48 object-cover rounded-lg border border-brand-border">
                                </div>
                            @elseif ($featured_image)
                                <div class="mt-4">
                                    <span class="block text-xs text-brand-mid mb-2">Current Image:</span>
                                    <img src="{{ Storage::url($featured_image) }}" class="h-48 object-cover rounded-lg border border-brand-border">
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5 uppercase tracking-wider">Content</label>
                            <textarea wire:model="content" rows="15" placeholder="Write your full article here..." class="w-full px-4 py-3 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-sans leading-relaxed"></textarea>
                            @error('content') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-[10px] text-brand-mid mt-2 italic">Tip: Use clear headings and bullet points to make your article readable.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Controls -->
            <div class="space-y-6">
                <div class="bg-white rounded-[14px] border border-brand-border p-6 shadow-sm">
                    <h3 class="font-bold text-brand-dark mb-4 text-sm">Publishing Options</h3>
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5 uppercase tracking-wider">Category</label>
                            <select wire:model="category" class="w-full px-4 py-3 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-sans">
                                <option value="">Select Category...</option>
                                <option value="General Health">General Health</option>
                                <option value="Nutrition">Nutrition</option>
                                <option value="Child Care">Child Care</option>
                                <option value="Maternal Health">Maternal Health</option>
                                <option value="Disease Prevention">Disease Prevention</option>
                                <option value="Mental Health">Mental Health</option>
                            </select>
                            @error('category') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5 uppercase tracking-wider">Short Excerpt</label>
                            <textarea wire:model="excerpt" rows="4" placeholder="Brief summary for the library list..." class="w-full px-4 py-3 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-sans text-xs"></textarea>
                            @error('excerpt') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5 uppercase tracking-wider">Publishing Status</label>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" wire:click="$set('status', 'draft')" class="px-3 py-2 rounded-lg border text-xs font-bold transition-all {{ $status === 'draft' ? 'bg-brand-bg3 border-brand-dark text-brand-dark' : 'bg-white border-brand-border text-brand-mid' }}">
                                    Draft
                                </button>
                                <button type="button" wire:click="$set('status', 'published')" class="px-3 py-2 rounded-lg border text-xs font-bold transition-all {{ $status === 'published' ? 'bg-green-100 border-green-600 text-green-700' : 'bg-white border-brand-border text-brand-mid' }}">
                                    Published
                                </button>
                            </div>
                        </div>

                        <hr class="border-brand-border">

                        <button wire:click="save" class="w-full bg-primary hover:bg-primary-light text-white px-5 py-3 rounded-lg text-sm font-bold transition-all shadow-md flex justify-center items-center gap-2">
                            <span wire:loading.remove wire:target="save">{{ $isEdit ? 'Update Article' : 'Save & Publish' }}</span>
                            <span wire:loading wire:target="save">Saving...</span>
                        </button>
                    </div>
                </div>

                <div class="bg-brand-bg/50 rounded-[14px] border border-brand-border p-5">
                    <h4 class="text-xs font-bold text-brand-dark mb-2">Note:</h4>
                    <p class="text-[11px] text-brand-mid leading-relaxed">
                        All published articles are visible to the NaijaHealth community. Please ensure your information is accurate and provides value to patients.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
