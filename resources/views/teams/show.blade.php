
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Team Settings') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Team Name Section -->
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                    <div class="p-10">
                        @livewire('teams.update-team-name-form', ['team' => $team])
                    </div>
                </div>

                <!-- Delete Team Section -->
                @if (Gate::check('delete', $team) && ! $team->personal_team)
                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                                <!-- Left Column - Title & Description (4 cols) -->
                                <div class="lg:col-span-4">
                                    <h2 class="text-sm font-medium text-gray-900 mb-1.5">
                                        {{ __('Delete Team') }}
                                    </h2>
                                    <p class="text-sm text-gray-500 leading-relaxed">
                                        {{ __('Permanently delete this team.') }}
                                    </p>
                                </div>

                                <!-- Right Column - Form Content (8 cols) -->
                                <div class="lg:col-span-8">
                                    @livewire('teams.delete-team-form', ['team' => $team])
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
