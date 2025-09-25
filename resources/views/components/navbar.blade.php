<!-- start header -->
<header class="absolute top-0 left-0 w-full z-50">
  <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 shadow-lg z-50">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
      
      <!-- Clinic Name -->
      <a href="{{ url("/") }}" class="text-2xl font-extrabold text-white tracking-wide hover:text-gray-200 transition">
        Dental<span class="text-teal-300">Pro</span>
      </a>

      <!-- Desktop Links -->
      <div class="hidden md:flex items-center space-x-6">
        <a href="#about" class="text-white font-medium hover:text-teal-300 transition">About</a>
        <a href="#treatment" class="text-white font-medium hover:text-teal-300 transition">Treatments</a>
        <a href="#testimonials" class="text-white font-medium hover:text-teal-300 transition">Testimonials</a>
        <a href="#blogs" class="text-white font-medium hover:text-teal-300 transition">Blog</a>
        <a href="#contactus" class="text-white font-medium hover:text-teal-300 transition">Contact</a>
        <a href="{{ url('appointment') }}"
           class="ml-4 px-6 py-2 bg-white text-blue-700 font-semibold rounded-full shadow hover:bg-teal-400 transition">
          Book Appointment
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button class="md:hidden text-white focus:outline-none" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 px-6 pb-4">
      <a href="{{ url("/") }}" class="block py-2 text-white font-medium hover:text-teal-300">About</a>
      <a href="#treatment" class="block py-2 text-white font-medium hover:text-teal-300">Treatments</a>
      <a href="#testimonials" class="block py-2 text-white font-medium hover:text-teal-300">Testimonials</a>
      <a href="#blogs" class="block py-2 text-white font-medium hover:text-teal-300">Blog</a>
      <a href="#contactus" class="block py-2 text-white font-medium hover:text-teal-300">Contact</a>
      <a href="{{ url('appointment') }}"
         class="mt-3 block text-center px-6 py-2 bg-white text-blue-700 font-semibold rounded-full shadow hover:bg-teal-400 transition">
        Book Appointment
      </a>
    </div>
  </nav>
</header>
<!-- end header -->
