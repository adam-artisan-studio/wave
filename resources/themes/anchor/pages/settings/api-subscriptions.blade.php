<?php
    use Livewire\Volt\Component;
    use function Laravel\Folio\{middleware, name};
    use Filament\Notifications\Notification;
    use Wave\ActivityLog;
    
    middleware(['auth', 'verified']);
    name('settings.api-subscriptions');

	new class extends Component
	{
        public array $connected = [];

        public ?string $sheetProvider = null;

        public string $sheetState = 'idle';

        public string $sheetError = '';

        public function mount(): void
        {
            $stored = auth()->user()->api_providers ?? [];

            foreach (array_keys($this->providers()) as $slug) {
                $this->connected[$slug] = ! empty($stored[$slug]) && $this->checkProvider($slug);
            }

            if ($this->connected !== array_intersect_key($stored, $this->connected)) {
                $this->persist();
            }
        }

        public function openSheet(string $slug): void
        {
            if (! array_key_exists($slug, $this->providers()) || ! empty($this->connected[$slug])) {
                return;
            }

            $this->sheetProvider = $slug;
            $this->sheetState = 'connecting';
            $this->sheetError = '';
        }

        public function startConnection(): void
        {
            if ($this->sheetProvider === null) {
                return;
            }

            $this->sheetState = 'connecting';

            if ($this->performConnection($this->sheetProvider)) {
                $slug = $this->sheetProvider;
                $this->connected[$slug] = true;
                $this->persist();

                ActivityLog::log('api_provider_connected', 'Connected API provider: ' . $this->providers()[$slug], [
                    'provider' => $slug
                ]);

                Notification::make()
                    ->title('Connected to ' . $this->providers()[$slug])
                    ->success()
                    ->send();

                $this->closeSheet();

                return;
            }

            $this->sheetState = 'error';
            $this->sheetError = 'We could not connect to ' . $this->providers()[$this->sheetProvider] . '. Please try again.';
        }

        public function closeSheet(): void
        {
            $this->sheetProvider = null;
            $this->sheetState = 'idle';
            $this->sheetError = '';
        }

        public function providers(): array
        {
            return [
                'claude' => 'Claude',
                'codex' => 'Codex',
                'google' => 'Google',
            ];
        }

        private function persist(): void
        {
            auth()->user()->forceFill([
                'api_providers' => $this->connected
            ])->save();
        }

        // Re-check a stored connection. Replace with a real token check.
        private function checkProvider(string $slug): bool
        {
            return true;
        }

        // Start the provider's standard browser sign-in. Replace with the real flow.
        private function performConnection(string $slug): bool
        {
            return false;
        }

	}

?>

<x-layouts.app>
    @volt('settings.api-subscriptions') 
        <div class="relative">
            <x-app.settings-layout
                title="API Subscriptions"
                description="Connect your AI provider accounts to use their subscriptions."
            >
                <div class="w-full max-w-lg space-y-4">
                    <h4 class="text-sm font-medium text-zinc-900 dark:text-zinc-100">API Providers</h4>

                    <div class="space-y-3">
                        @foreach ($this->providers() as $slug => $label)
                            <div wire:key="provider-{{ $slug }}" class="flex items-center justify-between gap-4 p-4 border rounded-lg border-zinc-200 dark:border-zinc-700">
                                <div class="min-w-0 flex-1">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $label }}</div>
                                    <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">{{ ! empty($connected[$slug]) ? 'Connected' : 'Not connected' }}</p>
                                </div>
                                <div class="flex-shrink-0">
                                    @if (! empty($connected[$slug]))
                                        <span class="inline-flex items-center gap-1 text-sm font-medium text-green-600 dark:text-green-400">
                                            <x-phosphor-check-circle-duotone class="w-5 h-5" />
                                            Connected
                                        </span>
                                    @else
                                        <x-button type="button" wire:click="openSheet('{{ $slug }}')" :disabled="$sheetProvider === $slug">Connect</x-button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($sheetProvider)
                    <div class="fixed inset-0 z-50 flex items-end justify-center p-4 bg-black/30 sm:items-center" wire:init="startConnection">
                        <div class="w-full max-w-sm p-5 space-y-4 bg-white border rounded-lg shadow-lg dark:bg-zinc-800 border-zinc-200 dark:border-zinc-700">
                            <h4 class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Connect {{ $this->providers()[$sheetProvider] }}</h4>

                            @if ($sheetState === 'error')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $sheetError }}</p>
                            @else
                                <div class="flex items-center gap-3 text-sm text-zinc-600 dark:text-zinc-300">
                                    <svg class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                    <span>Connecting...</span>
                                </div>
                            @endif

                            <div class="flex justify-end gap-2 pt-2">
                                <x-button type="button" color="gray" wire:click="closeSheet">Cancel</x-button>
                                @if ($sheetState === 'error')
                                    <x-button type="button" wire:click="startConnection">Try again</x-button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

            </x-app.settings-layout>
        </div>
    @endvolt
</x-layouts.app>
