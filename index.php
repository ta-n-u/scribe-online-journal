<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Scribe - Digital Journal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@600&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class'
      }
    </script>
    <style>
      .font-serif {
        font-family: 'Playfair Display', serif;
      }
      .font-sans {
        font-family: 'Inter', sans-serif;
      }
      .animate-fade-up {
        animation: fadeUp 0.6s ease-out forwards;
      }
      @keyframes fadeUp {
        0% {
          opacity: 0;
          transform: translateY(20px);
        }
        100% {
          opacity: 1;
          transform: translateY(0);
        }
      }
    </style>
  </head>
  <body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 font-sans antialiased">

    <?php if (isset($_SESSION['success'])): ?>
  <div class="fixed top-6 left-1/2 transform -translate-x-1/2 
              bg-green-100 text-green-800 px-6 py-3 rounded-lg shadow-lg z-50">
    <?= $_SESSION['success']; ?>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['signup_error'])): ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    openModal("signupModal");
  });
</script>
<?php endif; ?>



    <!-- If there's an error set by login.php, open the signin modal after DOM ready -->
    <?php if (isset($_SESSION['login_error'])): ?>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        // open the correct modal id
        const modal = document.getElementById("signinModal");
        if (modal) {
          modal.classList.remove("hidden");
          // focus email input when modal opens (wait a tick to ensure input exists)
          setTimeout(() => {
            const emailInput = modal.querySelector('input[name="email"]');
            if (emailInput) emailInput.focus();
          }, 50);
        }
      });
    </script>
    <?php endif; ?>

    <!-- Header -->
    <header class="fixed top-0 w-full bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-sm z-50">
      <div class="max-w-7xl mx-auto flex justify-between items-center p-4 lg:px-8">
        <div class="text-2xl md:text-3xl font-bold font-serif text-indigo-700 dark:text-indigo-400">Scribe</div>
        <nav class="hidden md:flex gap-6 items-center">
          <a href="#features" class="hover:text-indigo-700 dark:hover:text-indigo-400 transition">Features</a>
          <?php if ($isLoggedIn): ?>
            <a href="dashboard.php" class="px-5 py-2 text-sm border rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">Dashboard</a>
            <a href="logout.php" class="px-5 py-2 text-sm bg-red-500 text-white rounded-full hover:bg-red-600">Logout</a>
          <?php else: ?>
            <button onclick="openModal('signinModal')" class="px-5 py-2 text-sm border rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">Log in</button>
            <button onclick="openModal('signupModal')" class="px-6 py-2 text-sm bg-indigo-700 text-white rounded-full hover:bg-indigo-800 shadow-md hover:scale-105 transition">Sign up</button>
          <?php endif; ?>
          <!-- Dark Mode Toggle -->
          <button id="themeToggle" class="ml-4 p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 transition">
            🌙
          </button>
        </nav>
        <!-- Mobile Menu Button -->
        <button class="md:hidden text-gray-700 dark:text-gray-200" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
          ☰
        </button>
      </div>
      <div id="mobileMenu" class="hidden md:hidden bg-white dark:bg-gray-800 shadow-md px-6 py-4 space-y-4">
        <a href="#features" class="block">Features</a>
        <?php if ($isLoggedIn): ?>
          <a href="dashboard.php" class="block">Dashboard</a>
          <a href="logout.php" class="block text-red-500">Logout</a>
        <?php else: ?>
          <button onclick="openModal('signinModal')" class="block w-full border py-2 rounded-lg">Log in</button>
          <button onclick="openModal('signupModal')" class="block w-full bg-indigo-700 text-white py-2 rounded-lg">Sign up</button>
        <?php endif; ?>
        <button id="themeToggleMobile" class="w-full py-2 rounded-lg bg-gray-100 dark:bg-gray-700">
          🌙
        </button>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="pt-28 md:pt-36 pb-20 bg-gradient-to-r from-indigo-50 via-white to-indigo-50 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800 text-center">
      <div class="max-w-4xl mx-auto animate-fade-up">
        <p class="text-lg md:text-xl text-indigo-600 dark:text-indigo-400 font-semibold">Your Personal Digital Journal</p>
        <h1 class="text-4xl md:text-6xl font-serif font-bold mt-4 leading-tight text-gray-900 dark:text-white">
          Capture Every Thought.
          <span class="text-indigo-700 dark:text-indigo-400">Anywhere.</span>
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-6 max-w-xl mx-auto text-lg">
          Scribe is your safe space to write freely, reflect deeply, and access your thoughts anytime.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
          <button onclick="getStarted()" class="bg-indigo-700 text-white px-8 py-3 rounded-full shadow-lg hover:bg-indigo-800 hover:scale-105 transition">
            Start Writing →
          </button>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-20 bg-white dark:bg-gray-900">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 dark:text-white">Designed for You</h2>
        <p class="mt-4 text-gray-600 dark:text-gray-400">Simple features that make Scribe your perfect journaling companion.</p>
      </div>
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 px-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 hover:-translate-y-2 hover:shadow-xl transition">
          <div class="w-14 h-14 flex items-center justify-center bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300 rounded-full mb-6">🔒</div>
          <h3 class="text-xl font-semibold font-serif">Completely Private</h3>
          <p class="mt-3 text-gray-600 dark:text-gray-400">Your thoughts are encrypted and safe, accessible only to you.</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 hover:-translate-y-2 hover:shadow-xl transition">
          <div class="w-14 h-14 flex items-center justify-center bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 rounded-full mb-6">☁️</div>
          <h3 class="text-xl font-semibold font-serif">Seamless Sync</h3>
          <p class="mt-3 text-gray-600 dark:text-gray-400">Access your journal from any device instantly and securely.</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 hover:-translate-y-2 hover:shadow-xl transition">
          <div class="w-14 h-14 flex items-center justify-center bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300 rounded-full mb-6">✨</div>
          <h3 class="text-xl font-semibold font-serif">Mindful Interface</h3>
          <p class="mt-3 text-gray-600 dark:text-gray-400">Distraction-free design that helps you focus only on your words.</p>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-100 dark:bg-gray-800 py-12 px-6 text-center text-sm text-gray-600 dark:text-gray-400">
      <div class="max-w-5xl mx-auto flex flex-col md:flex-row justify-between items-center">
        <div class="mb-4 md:mb-0">
          <h4 class="text-xl font-bold font-serif text-gray-800 dark:text-white">Scribe</h4>
          <p class="text-gray-500 dark:text-gray-400">Your digital journal.</p>
        </div>
        <div class="flex gap-6">
          <a href="#features" class="hover:text-indigo-700 dark:hover:text-indigo-400">Features</a>
        </div>
      </div>
      <p class="mt-6 text-gray-400">&copy; 2025 Scribe. All rights reserved.</p>
    </footer>

    <!-- Modals -->

    <!-- SIGN IN MODAL -->
    <div id="signinModal" onclick="if(event.target===this) closeModals()" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
      <form method="POST" action="login.php" 
            class="relative bg-white dark:bg-gray-800 p-8 rounded-xl shadow-2xl w-96 animate-fade-up">

        <!-- ❌ CLOSE BUTTON -->
        <button type="button" onclick="closeModals()"
                class="absolute top-3 right-3 text-gray-600 dark:text-gray-300 hover:text-red-500 text-xl">
          ✖
        </button>

        <h2 class="text-2xl font-bold font-serif mb-4 text-center dark:text-white">Log In</h2>

        <!-- 🔴 ERROR MESSAGE PLACED INSIDE THE MODAL -->
        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <?php 
                    echo $_SESSION['login_error']; 
                    // do NOT unset here yet if you want it to be visible again after partial form submission.
                    // but we'll unset it so next load doesn't re-open unnecessarily:
                    unset($_SESSION['login_error']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Email -->
        <label class="text-sm font-semibold dark:text-gray-300">Email</label>
        <input id="signinEmail" type="email" name="email" placeholder="Enter your registered email" required
               class="w-full p-3 mb-4 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />

        <!-- Password + Toggle -->
        <label class="text-sm font-semibold dark:text-gray-300">Password</label>
        <div class="relative mb-6">
          <input type="password" id="loginPassword" name="password"
                 placeholder="Enter your password" required
                 class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />

          <button type="button"
                  onclick="togglePassword('loginPassword', 'loginToggle')"
                  id="loginToggle"
                  class="absolute right-3 top-3 text-sm text-indigo-600 dark:text-indigo-300">
            Show
          </button>
        </div>

        <!-- Submit -->
        <button type="submit" 
                class="w-full bg-indigo-700 text-white py-3 rounded-lg hover:bg-indigo-800">
          Submit
        </button>
        <p class="text-sm text-center mt-4 dark:text-gray-300">
  Not registered?
  <button type="button"
          onclick="closeModals(); openModal('signupModal')"
          class="text-indigo-600 font-semibold hover:underline">
    Sign up
  </button>
</p>
      </form>
    </div>

    <!-- SIGN UP MODAL -->
    <div id="signupModal" onclick="if(event.target===this) closeModals()" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
      <form method="POST" action="register.php" 
            class="relative bg-white dark:bg-gray-800 p-8 rounded-xl shadow-2xl w-96 animate-fade-up">

        <!-- ❌ CLOSE BUTTON -->
        <button type="button" onclick="closeModals()"
                class="absolute top-3 right-3 text-gray-600 dark:text-gray-300 hover:text-red-500 text-xl">
          ✖
        </button>

        <h2 class="text-2xl font-bold font-serif mb-6 text-center dark:text-white">Sign Up</h2>

        <?php if (isset($_SESSION['signup_error'])): ?>
  <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center">
    <?= $_SESSION['signup_error']; ?>
  </div>
  <?php unset($_SESSION['signup_error']); ?>
<?php endif; ?>


        <label class="text-sm font-semibold dark:text-gray-300">Full Name</label>
        <input type="text" name="name" placeholder="Enter your name" required
               class="w-full p-3 mb-4 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />

        <label class="text-sm font-semibold dark:text-gray-300">Email</label>
        <input type="email" name="email" placeholder="Enter your email" required
               class="w-full p-3 mb-4 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />

        <label class="text-sm font-semibold dark:text-gray-300">Password</label>
        <div class="relative mb-6">
          <input type="password" id="signupPassword" name="password"
                 placeholder="Create a password" required
                 class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />

          <button type="button"
                  onclick="togglePassword('signupPassword', 'signupToggle')"
                  id="signupToggle"
                  class="absolute right-3 top-3 text-sm text-indigo-600 dark:text-indigo-300">
            Show
          </button>
        </div>

        <button type="submit" 
                class="w-full bg-indigo-700 text-white py-3 rounded-lg hover:bg-indigo-800">
          Register
        </button>
        <!-- Switch to Login -->
<p class="text-sm text-center mt-4 dark:text-gray-300">
  Already have an account?
  <button type="button"
          onclick="closeModals(); openModal('signinModal')"
          class="text-indigo-600 font-semibold hover:underline">
    Log in
  </button>
</p>

      </form>
    </div>

    <!-- Contact Floating Button -->
    <button onclick="openContactModal()" class="fixed bottom-6 right-6 bg-indigo-700 text-white px-6 py-3 rounded-full shadow-lg hover:bg-indigo-800 hover:scale-110 transition z-50">
      Contact Us
    </button>

    <div id="contactModal" onclick="if(event.target===this) closeContactModal()" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
      <form method="POST" action="contact_submit.php" class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-2xl w-96 animate-fade-up">
        <h2 class="text-2xl font-bold font-serif mb-6 text-center dark:text-white">Contact Us</h2>
        <input type="text" name="name" placeholder="Name" required class="w-full p-3 mb-4 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />
        <input type="email" name="email" placeholder="Email" required class="w-full p-3 mb-4 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />
        <textarea name="message" placeholder="Your message" required class="w-full p-3 mb-6 border rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 min-h-[100px]"></textarea>
        <div class="flex justify-between items-center gap-2">
          <button type="button" onclick="closeContactModal()" class="text-gray-600 dark:text-gray-300">Cancel</button>
          <button type="submit" class="w-full bg-indigo-700 text-white py-3 rounded-lg hover:bg-indigo-800">Send</button>
        </div>
      </form>
    </div>

    <!-- Scripts -->
    <script>
      // password show/hide
      function togglePassword(fieldId, toggleId) {
        const input = document.getElementById(fieldId);
        const toggle = document.getElementById(toggleId);
        if (!input) return;
        if (input.type === "password") {
          input.type = "text";
          if (toggle) toggle.textContent = "Hide";
        } else {
          input.type = "password";
          if (toggle) toggle.textContent = "Show";
        }
      }

      // open/close modal helpers
      function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove("hidden");
        // focus first input (if present)
        setTimeout(() => {
          const input = modal.querySelector('input');
          if (input) input.focus();
        }, 50);
      }
      function closeModals() {
        const signin = document.getElementById("signinModal");
        const signup = document.getElementById("signupModal");
        if (signin) signin.classList.add("hidden");
        if (signup) signup.classList.add("hidden");
      }
      function getStarted() {
        <?php if ($isLoggedIn): ?>
          window.location.href = "dashboard.php";
        <?php else: ?>
          openModal("signinModal");
        <?php endif; ?>
      }
      function openContactModal() {
        const modal = document.getElementById("contactModal");
        if (modal) modal.classList.remove("hidden");
      }
      function closeContactModal() {
        const modal = document.getElementById("contactModal");
        if (modal) modal.classList.add("hidden");
      }

      // Close modals on Esc
      document.addEventListener("keydown", function(e) {
        if (e.key === "Escape") {
          closeModals();
          closeContactModal();
        }
      });

      // Dark Mode Toggle
      const toggleBtn = document.getElementById("themeToggle");
      const toggleBtnMobile = document.getElementById("themeToggleMobile");
      const html = document.documentElement;

      function setTheme(dark) {
        if (dark) {
          html.classList.add("dark");
          localStorage.theme = "dark";
          if (toggleBtn) toggleBtn.textContent = "☀️";
          if (toggleBtnMobile) toggleBtnMobile.textContent = "☀️";
        } else {
          html.classList.remove("dark");
          localStorage.theme = "light";
          if (toggleBtn) toggleBtn.textContent = "🌙";
          if (toggleBtnMobile) toggleBtnMobile.textContent = "🌙";
        }
      }

      // Load saved theme
      if (localStorage.theme === "dark") {
        setTheme(true);
      } else {
        setTheme(false);
      }

      if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
          setTheme(!html.classList.contains("dark"));
        });
      }

      if (toggleBtnMobile) {
        toggleBtnMobile.addEventListener("click", () => {
          setTheme(!html.classList.contains("dark"));
        });
      }
    </script>
  </body>
</html>
