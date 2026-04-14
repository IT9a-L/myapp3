<x-layout title="Contact Us">
    <h1>Contact Page</h1>
    {{-- <p>{{ $greeting }}, {{ $person }}!</p> --}}

    <ul>
        @if(count($tasks))
            <p>You have {{ count($tasks) }} tasks available.</p>
        @endif

        @unless(count($tasks))
            <p>There are no tasks.</p>
        @endunless

        {{-- @foreach ($tasks as $task)
        <li>{{ $task }}</li>
        @endforeach --}}

        @forelse ($tasks as $task)
            <li>{{ $task }}</li>
        @empty
            <p>There are no task available.</p>
        @endforelse
    </ul>

</x-layout>