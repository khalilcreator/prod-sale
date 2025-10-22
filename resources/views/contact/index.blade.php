<!-- resources/views/contact/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Contact Us</h1>
        
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="name">Name</label>
                    <input type="text" name="name" id="name" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="email">Email</label>
                    <input type="email" name="email" id="email" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="message">Message</label>
                    <textarea name="message" id="message" rows="5" class="w-full px-3 py-2 border rounded" required></textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Send Message</button>
            </form>
        </div>

        <h2 class="text-2xl font-semibold mb-4">Contact Information</h2>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">Customer Support</td>
                        <td class="px-6 py-4 whitespace-nowrap">support@example.com</td>
                        <td class="px-6 py-4 whitespace-nowrap">+1 (555) 123-4567</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">Sales</td>
                        <td class="px-6 py-4 whitespace-nowrap">sales@example.com</td>
                        <td class="px-6 py-4 whitespace-nowrap">+1 (555) 987-6543</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">General Inquiries</td>
                        <td class="px-6 py-4 whitespace-nowrap">info@example.com</td>
                        <td class="px-6 py-4 whitespace-nowrap">+1 (555) 789-0123</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection