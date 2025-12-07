<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Team - Wikimon</title>
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    
    <script
      type="module"
      src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"
    ></script>
    <script
      nomodule
      src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"
    ></script>
  </head>
  <body class="font-[Satoshi] bg-gray-900">
    <header class="bg-gray-900 sticky top-0 z-50">
      <nav class="flex items-center justify-between w-[92%] py-2.5 mx-auto">
        <div>
          <img
            class="w-30 object-cover"
            src="{{ asset('assets/wiki_logo.png') }}"
            alt="Wikimon logo"
          />
        </div>

        <div
          class="nav-links duration-500 md:hidden absolute bg-gray-900 md:min-h-fit min-h-[55vh] left-0 md:w-auto w-full flex items-center px-5 top-[9%] transform -translate-y-[120%] shadow-xl border-b border-gray-800"
        >
          <ul
            class="flex md:flex-row flex-col md:items-center md:gap-[4vw] gap-8 text-white py-10 md:py-0"
          >
            <li>
              <a
                href="{{ url('/') }}"
                class="hover:text-yellow-400 transition-colors"
                >Home</a
              >
            </li>
            <li>
              <a
                href="{{ url('/#pokedex') }}"
                class="hover:text-yellow-400 transition-colors"
                >Pokédex</a
              >
            </li>
            <li>
              <a href="{{ url('/my-team') }}" class="text-yellow-400 font-bold"
                >My Team</a
              >
            </li>
            <li>
              <a
                href="{{ url('/#about') }}"
                class="hover:text-yellow-400 transition-colors"
                >About</a
              >
            </li>
          </ul>
        </div>

        <div class="flex items-center gap-6">
          <ul
            class="hidden md:flex md:flex-row md:items-center md:gap-[4vw] text-white"
          >
            <li>
              <a href="{{ url('/') }}" class="relative group"
                >Home<span
                  class="absolute left-0 -bottom-1 h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"
                ></span
              ></a>
            </li>
            <li>
              <a href="{{ url('/#pokedex') }}" class="relative group"
                >Pokédex<span
                  class="absolute left-0 -bottom-1 h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"
                ></span
              ></a>
            </li>
            <li>
              <a href="{{ url('/my-team') }}" class="relative group text-yellow-400"
                >My Team<span
                  class="absolute left-0 -bottom-1 h-0.5 w-full bg-yellow-400"
                ></span
              ></a>
            </li>
            <li>
              <a href="{{ url('/#about') }}" class="relative group"
                >About<span
                  class="absolute left-0 -bottom-1 h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"
                ></span
              ></a>
            </li>
          </ul>
          
          <div id="auth-container" class="flex items-center">
             <a
              id="nav-signin-btn"
              href="{{ url('/login') }}"
              class="bg-gray-800 h-fit px-5 py-1.5 border border-white rounded-full hover:bg-white hover:text-black text-white transition-colors"
              >Sign In</a
            >
            
            <button
              id="nav-profile-btn"
              class="hidden group relative focus:outline-none ml-2"
              onclick="openProfileModal()"
            >
              <div
                class="w-10 h-10 rounded-full bg-yellow-400 p-0.5 cursor-pointer hover:ring-2 hover:ring-white transition-all"
              >
                <img
                  src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png"
                  alt="Profile"
                  class="w-full h-full object-cover rounded-full bg-gray-900"
                />
              </div>
            </button>
          </div>

          <ion-icon
            onclick="onToggleMenu(this)"
            name="menu"
            class="text-3xl cursor-pointer md:hidden text-white"
          ></ion-icon>
        </div>
      </nav>
    </header>

    <main class="w-full min-h-screen text-white pt-10 pb-20">
      <div class="my-team-header w-[92%] mx-auto mb-8">
        <h1 class="font-black text-4xl md:text-8xl md:ml-10">My Team</h1>
        <p class="text-lg md:text-2xl md:ml-10 text-gray-400 mt-2">
          Your dream team currently has
          <span id="team-count" class="text-yellow-400 font-bold">0</span>
          Pokémon.
        </p>
      </div>

      <div
        class="pokedex-content h-auto mt-2.5 md:mt-4 md:rounded-tl-[150px] rounded-tl-[90px] w-full bg-linear-to-t from-blue-950 from-0% via-blue-500 via-70% to-yellow-400 to-80 pb-20"
      >
        <div
          id="my-team-grid"
          class="mx-auto pt-[40px] px-2 md:px-10 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-6 w-full md:w-[95%] max-w-7xl pb-10 min-h-[50vh]"
        >
          <p
            id="empty-message"
            class="hidden col-span-full text-center text-xl text-white/80 font-light mt-10"
          >
            You haven't added any Pokémon yet. <br />
            <a
              href="{{ url('/#pokedex') }}"
              class="text-yellow-300 font-bold underline hover:text-white"
              >Go to Pokédex</a
            >
            to build your team!
          </p>
        </div>
      </div>
    </main>

    <footer id="about" class="bg-gray-800 text-gray-400 py-16 px-10">
      <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
          <img class="w-32 mb-4" src="{{ asset('assets/wiki_logo.png') }}" alt="Logo" />
          <p class="text-sm">
            Wikimon is a fan-made Pokémon encyclopedia. Built for fans.
          </p>
        </div>
        <div>
          <h3 class="text-xl font-bold text-white mb-4">Quick Links</h3>
          <ul class="space-y-2">
            <li><a href="{{ url('/') }}" class="hover:text-white">Home</a></li>
            <li>
              <a href="{{ url('/#pokedex') }}" class="hover:text-white">Pokédex</a>
            </li>
            <li><a href="{{ url('/my-team') }}" class="hover:text-white">My Team</a></li>
          </ul>
        </div>
        <div>
          <h3 class="text-xl font-bold text-white mb-4">Disclaimer</h3>
          <p class="text-sm">
            Pokémon trademarks © Nintendo, Creatures Inc., GAME FREAK.
          </p>
        </div>
      </div>
      <div class="text-center mt-10 pt-8 border-t border-gray-700 text-sm">
        &copy; 2025 Wikimon. All rights reserved.
      </div>
    </footer>

    <div
      id="pokemonModal"
      class="hidden fixed inset-0 bg-gray-900/80 flex items-center justify-center z-50 p-4 backdrop-blur-sm"
    >
      <div
        class="bg-gray-800 text-white rounded-2xl shadow-2xl w-full max-w-4xl relative p-6 border border-gray-700 max-h-[90vh] overflow-y-auto custom-scrollbar"
      >
        <button
          onclick="closeModal()"
          class="absolute top-4 right-4 bg-gray-700 hover:bg-gray-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold z-10 transition-colors"
        >
          &times;
        </button>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="flex flex-col items-center justify-center text-center">
            <img
              id="modal-image"
              src=""
              alt="Pokemon"
              class="w-48 h-48 mx-auto rounded-full border-4 border-gray-600 mb-4 shadow-lg p-4"
            />
            <h2
              id="modal-name"
              class="text-3xl md:text-4xl font-bold mb-1 capitalize"
            ></h2>
            <div class="flex justify-center gap-4 text-gray-300 mb-4">
              <p id="modal-number" class="font-mono text-lg"></p>
              <p id="modal-exp" class="text-lg"></p>
            </div>
            <p
              id="modal-type"
              class="text-white px-6 py-1 rounded-full text-lg shadow-md"
            ></p>

            <div id="modal-action-container" class="flex flex-col items-center w-full">
                <button
                  id="modal-action-btn"
                  class="mt-6 px-8 py-2 bg-yellow-400 text-black font-bold rounded-full hover:bg-yellow-500 transition-colors transform hover:scale-105"
                >
                  Add to Team
                </button>
                </div>
          </div>

          <div class="md:col-span-2">
            <h3
              class="text-xl font-bold text-yellow-400 mb-2 border-b border-gray-600 pb-1"
            >
              Description
            </h3>
            <p
              id="modal-description"
              class="text-gray-300 mb-6 leading-relaxed italic"
            ></p>
            <div
              class="grid grid-cols-2 gap-4 mb-6 bg-gray-700/50 p-4 rounded-xl"
            >
              <div>
                <h4 class="text-sm text-gray-400 uppercase tracking-wide">
                  Height
                </h4>
                <p id="modal-height" class="text-xl font-medium">-</p>
              </div>
              <div>
                <h4 class="text-sm text-gray-400 uppercase tracking-wide">
                  Weight
                </h4>
                <p id="modal-weight" class="text-xl font-medium">-</p>
              </div>
              <div class="col-span-2">
                <h4 class="text-sm text-gray-400 uppercase tracking-wide">
                  Ability
                </h4>
                <p id="modal-ability" class="text-xl font-medium capitalize">
                  -
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div
      id="profileModal"
      class="hidden fixed inset-0 bg-gray-900/80 flex items-center justify-center z-50 p-4 backdrop-blur-sm"
    >
      <div
        class="bg-gray-800 text-white rounded-2xl shadow-2xl w-full max-w-sm relative p-8 border border-gray-700 animate-fadeIn"
      >
        <button
          onclick="closeProfileModal()"
          class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors"
        >
          <ion-icon name="close" class="text-2xl"></ion-icon>
        </button>

        <div class="flex flex-col items-center text-center">
          <div class="relative mb-4">
            <div
              class="w-24 h-24 rounded-full p-1 bg-gradient-to-tr from-yellow-400 to-blue-500"
            >
              <img
                id="profile-avatar"
                src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png"
                class="w-full h-full object-cover rounded-full bg-gray-900 border-4 border-gray-800"
              />
            </div>
          </div>

          <h2 id="profile-username" class="text-2xl font-bold text-white mb-1">
            Loading...
          </h2>
          <p id="profile-email" class="text-sm text-gray-400 mb-6">
            ...
          </p>

          <div class="w-full bg-gray-700/50 rounded-xl p-4 mb-6 border border-gray-600">
            <p class="text-xs text-gray-400 uppercase tracking-widest mb-2">
              Favorite Pokémon (Last Liked)
            </p>
            <div class="flex items-center justify-center gap-3">
              <span id="fav-poke-name" class="text-yellow-400 font-bold text-xl">
                - 
              </span>
              <img
                id="fav-poke-img"
                src="" 
                class="w-10 h-10 object-contain hidden" 
              />
            </div>
          </div>

          <button
            onclick="handleLogout()"
            class="w-full py-2.5 rounded-full border border-red-500 text-red-500 font-bold hover:bg-red-500 hover:text-white transition-all duration-200 flex items-center justify-center gap-2"
          >
            <ion-icon name="log-out-outline" class="text-xl"></ion-icon>
            Log Out
          </button>
        </div>
      </div>
    </div>

    <script src="{{ asset('script.js') }}"></script>
  </body>
</html>