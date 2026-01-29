<div class="max-w-4xl mx-auto p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <span class="text-sm text-gray-600">Dashboard</span>
        </div>
        <button class="p-2 hover:bg-gray-100 rounded-lg">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Team Settings</h1>

    <!-- Team Name Section -->
    <form wire:submit.prevent="updateTeamName" class="bg-white border border-gray-200 rounded-lg mb-6">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div>
                    <h2 class="text-base font-medium text-gray-900 mb-1">Team Name</h2>
                    <p class="text-sm text-gray-500">The team's name and owner information.</p>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <!-- Team Owner -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-5">Team Owner</label>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-medium">
                                HS
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">Fathin Wafiq Shahillah</div>
                                <div class="text-sm text-gray-500">fathin@gmail.com</div>
                            </div>
                        </div>
                    </div>

                    <!-- Team Name Input -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Team Name</label>
                        <input
                            id="name"
                            type="text"
                            wire:model.defer="state.name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                            placeholder="Herald's Team"
                        />
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg flex justify-end">
            <div class="flex items-center space-x-3">
                @if (session('saved'))
                    <span class="text-sm text-gray-600">Saved.</span>
                @endif
                <button
                    type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    SAVE
                </button>
            </div>
        </div>
    </form>

    <!-- Add Team Member Section -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div>
                    <h2 class="text-base font-medium text-gray-900 mb-1">Add Team Member</h2>
                    <p class="text-sm text-gray-500">Add a new team member to your team, allowing them to collaborate with you.</p>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <p class="text-sm text-gray-600">
                        Please provide the email address of the person you would like to add to this team. The email address must be associated with an existing account.
                    </p>

                    <!-- Email Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input
                            type="email"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                            placeholder="email@example.com"
                        />
                    </div>

                    <!-- Role Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <div class="space-y-3">
                            <label class="flex items-start cursor-pointer">
                                <input type="radio" name="role" value="admin" class="mt-1 mr-3">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Administrator</div>
                                    <div class="text-sm text-gray-500">Administrator users can perform any action.</div>
                                </div>
                            </label>
                            <label class="flex items-start cursor-pointer">
                                <input type="radio" name="role" value="editor" class="mt-1 mr-3">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Editor</div>
                                    <div class="text-sm text-gray-500">Editor users have the ability to read, create, and update.</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg flex justify-end">
            <button
                type="button"
                class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
                ADD
            </button>
        </div>
    </div>
</div>
