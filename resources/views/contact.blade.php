<x-layout title="Contact">
    <x-slot:heading>
        Contact Us
    </x-slot:heading>

    <p class="text-lg text-gray-700">
        Feel free to reach out to us at 
        <a href="jarrend@gmail.com" class="text-blue-600 underline">jawend@gmail.com</a>.
    </p>

    <form action="#" method="POST" class="mt-6 space-y-4">
        <input type="text" placeholder="Your Name" class="w-full border rounded px-3 py-2">
        <input type="email" placeholder="Your Email" class="w-full border rounded px-3 py-2">
        <textarea placeholder="Your Message" class="w-full border rounded px-3 py-2"></textarea>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Send Message
        </button>
    </form>
</x-layout>
