<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <title>Sign Up - Wikimon</title>
  </head>
  <body class="font-[Satoshi] bg-gray-900">
    <div class="flex items-center justify-center min-h-screen text-white py-12">
      <div
        class="bg-gray-800 p-8 rounded-lg shadow-lg w-full max-w-sm border border-gray-700"
      >
        <div class="text-center mb-6">
          <img
            class="w-40 mx-auto object-cover"
            src="{{ asset('assets/wiki_logo.png') }}"
            alt="Logo"
          />
          <h2 class="text-2xl font-bold mt-4">Create Your Account</h2>
        </div>

        <form id="register-form" action="#" method="POST">
          <div class="mb-4">
            <label for="username" class="block text-sm font-medium text-gray-300"
              >Username</label
            >
            <input
              type="text"
              id="username"
              name="name" 
              class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Your Trainer Name"
              required
            />
          </div>

          <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-300"
              >Email Address</label
            >
            <input
              type="email"
              id="email"
              name="email"
              class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="you@example.com"
              required
            />
          </div>

          <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-300"
              >Password</label
            >
            <input
              type="password"
              id="password"
              name="password"
              class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="••••••••"
              required
            />
          </div>

          <div class="mb-6">
            <label for="confirm-password" class="block text-sm font-medium text-gray-300"
              >Confirm Password</label
            >
            <input
              type="password"
              id="confirm-password"
              name="password_confirmation" 
              class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="••••••••"
              required
            />
          </div>

          <button
            type="submit"
            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-full shadow-sm text-sm font-bold text-black bg-yellow-400 hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors"
          >
            Sign Up
          </button>
        </form>

        <div class="text-center mt-6">
          <p class="text-sm text-gray-400">
            Already have an account?
            <a href="{{ url('/login') }}" class="font-medium text-blue-400 hover:text-blue-300"
              >Sign In</a
            >
          </p>
           <a
            href="{{ url('/') }}"
            class="block mt-4 text-sm text-gray-400 hover:text-white"
            >← Back to Home</a
          >
        </div>
      </div>
    </div>
    
    <script src="{{ asset('script.js') }}"></script>
  </body>
</html>