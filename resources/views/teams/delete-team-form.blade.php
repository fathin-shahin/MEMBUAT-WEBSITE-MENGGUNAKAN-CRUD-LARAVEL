<div>
    <x-danger-button wire:click="$toggle('confirmingTeamDeletion')">
        {{ __('Delete Team') }}
    </x-danger-button>

    <x-confirmation-modal wire:model="confirmingTeamDeletion">
        <x-slot name="title">
            {{ __('Delete Team') }}
        </x-slot>

        <x-slot name="content">
            <div class="max-w-xl text-sm text-gray-600 dark:text-gray-400">
                {{ __('Once a team is deleted, all of its resources and data will be permanently deleted. Before deleting this team, please download any data or information regarding this team that you wish to retain.') }}
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('confirmingTeamDeletion')" wire:loading.attr="disabled">
                {{ __('Nevermind') }}
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="deleteTeam" wire:loading.attr="disabled">
                {{ __('Delete Team') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
