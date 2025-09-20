<x-layout>
    <x-slot:heading>
        Job Details
    </x-slot:heading>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold text-red-700">{{ $job->title }}</h2>
        <p class="text-gray-700 mt-2">Employer: <strong>{{ $job->employer->name ?? '—' }}</strong></p>
        <p class="mt-2">This job pays <span class="font-semibold">{{ $job->salary }}</span> per year.</p>
        <a href="/jobs" class="text-red-600 hover:underline mt-4 inline-block">← Back to Jobs</a>
    </div>
</x-layout>
