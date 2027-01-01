<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">{{ __('Time') }}</th>
                <th scope="col">{{ __('Who') }}</th>
                <th scope="col">{{ __('What') }}</th>
                <th scope="col">{{ __('Details') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($entries as $entry)
                <tr>
                    <td class="text-nowrap">{{ $entry['time'] }}</td>
                    <td>{{ $entry['causer'] }}</td>
                    <td>{{ $entry['title'] }}</td>
                    <td class="text-break">
                        @foreach ($entry['changes'] as $change)
                            <div>
                                {{ $change['label'] }}:
                                @isset($change['new'])
                                    @isset($change['old'])
                                        {{ $change['old'] }} <span aria-hidden="true">&rarr;</span><span class="visually-hidden">{{ __('changed to') }}</span>
                                    @endisset
                                    <strong>{{ $change['new'] }}</strong>
                                @else
                                    {{ __('changed') }}
                                @endisset
                            </div>
                        @endforeach
                        @foreach ($entry['details'] as $label => $value)
                            <div>{{ $label }}: {{ $value }}</div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">{{ __('No history yet') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $activities->links() }}
