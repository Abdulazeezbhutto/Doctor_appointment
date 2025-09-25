<!-- start header -->
<header class="absolute top-0 left-0 w-full z-50">

  <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 shadow-lg z-50">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">

      <!-- Clinic Name -->
      <a href="#" class="text-2xl font-extrabold text-white tracking-wide hover:text-gray-200 transition">
        Dental<span class="text-teal-300">Pro</span>
      </a>

      <!-- Links as Buttons -->
      <div class="hidden md:flex items-center space-x-4">
        <a href="#about" 
           class="px-4 py-2 rounded-lg text-white font-medium hover:bg-teal-500 transition">
          About
        </a>
        <a href="#treatment" 
           class="px-4 py-2 rounded-lg text-white font-medium hover:bg-teal-500 transition">
          Treatments
        </a>
        <a href="#testimonials" 
           class="px-4 py-2 rounded-lg text-white font-medium hover:bg-teal-500 transition">
          Testimonials
        </a>
        <a href="#blogs" 
           class="px-4 py-2 rounded-lg text-white font-medium hover:bg-teal-500 transition">
          Blog
        </a>
        <a href="#contactus" 
           class="px-4 py-2 rounded-lg text-white font-medium hover:bg-teal-500 transition">
          Contact
        </a>

        <!-- Appointment Button -->
        <a href="{{ url('appointment') }}"
           class="ml-6 px-6 py-2 bg-white text-blue-700 font-semibold rounded-full shadow hover:bg-teal-400 hover:text-white transition">
          Book Appointment
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button class="md:hidden text-white focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
  </nav>
</header>
<!-- end header -->
