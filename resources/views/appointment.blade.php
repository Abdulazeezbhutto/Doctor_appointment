<x-page_layout>
    <x-slot name="title">Make Appointment</x-slot>
    <x-slot name="main">
        <x-navbar />

        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-blue-500 to-teal-400 py-16 mt-16 text-white text-center">
            <h1 class="text-4xl md:text-5xl font-bold">Book Your Appointment</h1>
            <p class="mt-4 text-blue">We care about your smile and health. Fill out the form below to schedule an appointment.</p>
        </section>

        <!-- Appointment Form -->
        <section class="py-16 bg-gray-100">
            <div class="container mx-auto px-6 md:px-12 lg:px-20">
                <div class="bg-white shadow-xl rounded-2xl p-8 md:p-12">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Appointment Form</h2>

                    <form action="{{ url('appointments.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <!-- Patient Name -->
                        <div>
                            <label class="block text-gray-700 font-semibold">Full Name</label>
                            <input type="text" name="name" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Enter your full name" required>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-gray-700 font-semibold">Email</label>
                            <input type="email" name="email" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Enter your email" required>
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-gray-700 font-semibold">Phone</label>
                            <input type="text" name="phone" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Enter your phone number" required>
                        </div>

                        <!-- Department -->
                        <div>
                            <label class="block text-gray-700 font-semibold">Select Department</label>
                            <select name="department" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <option value="Dentistry">Dentistry</option>
                                <option value="Cardiology">Cardiology</option>
                                <option value="Neurology">Neurology</option>
                                <option value="Orthopedics">Orthopedics</option>
                            </select>
                        </div>

                        <!-- Date -->
                        <div>
                            <label class="block text-gray-700 font-semibold">Preferred Date</label>
                            <input type="date" name="appointment_date" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-gray-700 font-semibold">Message</label>
                            <textarea name="message" rows="4" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Additional details (optional)"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold shadow-md transition duration-300">
                                Book Appointment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <x-footer />

    </x-slot>
</x-page_layout>
