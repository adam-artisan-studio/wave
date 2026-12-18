<?php
    use function Laravel\Folio\{middleware, name};
	middleware(['auth', 'verified']);
    name('dashboard');
?>

<x-layouts.app>
	<x-app.container x-data class="lg:space-y-6" x-cloak>
        
		

        <x-app.heading
                title="Dashboard"
                description="Your last 30 days at a glance"
                :border="false"
            />

        @php
            $since = now()->subDays(29)->startOfDay();

            $headlines = [
                'Projects' => \App\Models\Project::where('created_at', '>=', $since)->count(),
                'Stories' => \App\Models\Story::where('created_at', '>=', $since)->count(),
                'Users' => \App\Models\User::where('created_at', '>=', $since)->count(),
            ];

            $storiesByDay = \App\Models\Story::where('created_at', '>=', $since)
                ->pluck('created_at')
                ->countBy(fn ($date) => $date->format('Y-m-d'));

            $days = collect(range(0, 29))->mapWithKeys(function ($offset) use ($since, $storiesByDay) {
                $day = $since->copy()->addDays($offset);

                return [$day->format('M j') => $storiesByDay->get($day->format('Y-m-d'), 0)];
            });

            $peak = max(1, $days->max());
        @endphp

        <div class="grid grid-cols-3 gap-3 mt-6 w-full sm:gap-5 lg:mt-0">
            @foreach($headlines as $label => $count)
                <div class="p-4 bg-white rounded-lg border sm:p-5 dark:bg-zinc-800 border-slate-200 dark:border-zinc-700">
                    <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
                    <p class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl text-slate-700 dark:text-white">{{ number_format($count) }}</p>
                </div>
            @endforeach
        </div>

        <div class="p-4 mt-5 w-full bg-white rounded-lg border sm:p-5 dark:bg-zinc-800 border-slate-200 dark:border-zinc-700">
            <h4 class="text-sm font-semibold text-slate-700 dark:text-white">Stories added</h4>
            @if($days->sum() === 0)
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">No stories added in the last 30 days.</p>
            @else
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Busiest day: {{ number_format($peak) }}</p>
            @endif
            <div class="flex items-end mt-4 space-x-px h-48 border-b sm:space-x-1 border-slate-200 dark:border-zinc-700" role="img" aria-label="Stories added per day over the last 30 days">
                @foreach($days as $day => $count)
                    <div class="flex flex-1 items-end h-full" title="{{ $day }}: {{ $count }}">
                        <div class="w-full rounded-t-sm bg-zinc-800 dark:bg-zinc-200" style="height: {{ $count / $peak * 100 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                <span>{{ $days->keys()->first() }}</span>
                <span>{{ $days->keys()->last() }}</span>
            </div>
        </div>

		<div class="mt-5 space-y-5">
			@php($roleName = auth()->user()->roles()->first()?->name)
			@subscriber
				@if($roleName)
					<p>You are a subscribed user with the <strong>{{ $roleName }}</strong> role. Learn <a href="https://devdojo.com/wave/docs/features/roles-permissions" target="_blank" class="underline">more about roles</a> here.</p>
				@else
					<p>You are a subscribed user. Learn <a href="https://devdojo.com/wave/docs/features/roles-permissions" target="_blank" class="underline">more about roles</a> here.</p>
				@endif
				<x-app.message-for-subscriber />
			@else
				@if($roleName)
					<p>This current logged in user has a <strong>{{ $roleName }}</strong> role. To upgrade, <a href="{{ route('settings.subscription') }}" wire:navigate class="underline">subscribe to a plan</a>. Learn <a href="https://devdojo.com/wave/docs/features/roles-permissions" target="_blank" class="underline">more about roles</a> here.</p>
				@else
					<p>This current logged in user doesn't have a role yet. To upgrade, <a href="{{ route('settings.subscription') }}" wire:navigate class="underline">subscribe to a plan</a>. Learn <a href="https://devdojo.com/wave/docs/features/roles-permissions" target="_blank" class="underline">more about roles</a> here.</p>
				@endif
			@endsubscriber
			
			@admin
				<x-app.message-for-admin />
			@endadmin
		</div>
    </x-app.container>
</x-layouts.app>
