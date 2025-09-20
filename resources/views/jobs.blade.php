<x-layout>
    <x-slot:heading>
        Jobs Page
    </x-slot:heading>

    <ul class="space-y-4">
        @foreach ($jobs as $job)
            <li class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                <a href="/jobs/{{ $job->id }}" class="text-red-600 hover:underline text-lg font-semibold">
                    {{ $job->title }}
                </a>
                <p class="text-gray-600">Employer: {{ $job->employer->name ?? '—' }} • Salary: {{ $job->salary }}</p>
            </li>
        @endforeach
    </ul>
</x-layout>
