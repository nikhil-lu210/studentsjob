<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.students') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All students') }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $profile->user?->name ?: '—' }}</h1>
                @if ($profile->user?->banned_at)
                    <x-ui.badge tone="subtle">{{ __('Banned') }}</x-ui.badge>
                @endif
            </div>
            <p class="mt-1.5 text-sm text-muted">{{ $profile->user?->email ?: '—' }}</p>
        </div>
        @if ($profile->user)
            @if ($profile->user->banned_at)
                <button type="button" wire:click="unbanStudent" class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Unban') }}</button>
            @else
                <button type="button" wire:click="openBan" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban') }}</button>
            @endif
        @endif
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Study') }}</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Institute') }}</dt>
                    <dd class="mt-1 text-sm text-ink">
                        @if ($profile->institution)
                            <x-ui.entity-link :href="route('admin.institutes.show', $profile->institution)">{{ $profile->institution->name }}</x-ui.entity-link>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Student ID') }}</dt>
                    <dd class="mt-1 font-mono text-sm text-ink">{{ $profile->student_id ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Programme') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $study['programme'] }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Semester') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $study['semester'] }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hours') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $study['hours'] }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Documents') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ ucfirst((string) ($profile->documents_status?->value ?? 'pending')) }}</dd>
                </div>
            </dl>
        </x-ui.card>
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
            @if ($applications->isEmpty())
                <p class="mt-3 text-sm text-muted">{{ __('No applications yet.') }}</p>
            @else
                <ul class="mt-3 divide-y divide-hairline">
                    @foreach ($applications as $application)
                        <li class="flex items-center justify-between gap-3 py-2">
                            <div class="min-w-0">
                                @if ($application->jobListing)
                                    <x-ui.entity-link :href="route('admin.jobs.show', app(\App\Support\Jobs\JobIdEncoder::class)->encode($application->jobListing->id))" class="truncate text-sm font-medium">{{ $application->jobListing->title }}</x-ui.entity-link>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">—</p>
                                @endif
                                @if ($application->jobListing?->employer)
                                    <x-ui.entity-link :href="route('admin.employers.show', $application->jobListing->employer)" class="text-xs">{{ $application->jobListing->company_name ?: $application->jobListing->employer->company_name }}</x-ui.entity-link>
                                @else
                                    <p class="truncate text-xs text-muted">{{ $application->jobListing?->company_name ?: '—' }}</p>
                                @endif
                            </div>
                            <x-ui.badge tone="subtle">{{ $application->status?->label() }}</x-ui.badge>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    </div>

    <x-portal.modal wire:model="banOpen" :title="__('Ban student')" maxWidth="max-w-lg">
        <form wire:submit="banStudent" class="space-y-4">
            <p class="text-sm text-muted">{{ __('They are signed out and cannot sign in until you restore the account.') }}</p>
            <div>
                <x-form.label for="student-ban-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="student-ban-reason" wire:model="banReason" rows="4" class="mt-1" />
                @error('banReason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban student') }}</button>
        </form>
    </x-portal.modal>
</div>
