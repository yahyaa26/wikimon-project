<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Wikimon - The ultimate Pokémon encyclopedia."
    />
    <title>Wikimon - Pokémon Encyclopedia</title>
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
          class="nav-links duration-500 md:hidden absolute bg-gray-900 md:min-h-fit min-h-[55vh] left-0 md:w-auto w-full flex items-center px-5 top-[9%] transform -translate-y-[120%]"
        >
          <ul
            class="flex md:flex-row flex-col md:items-center md:gap-[4vw] gap-12 text-white"
          >
            <li><a href="#home" class="relative group">Home</a></li>
            <li><a href="#pokedex" class="relative group">Pokédex</a></li>
            <li><a href="{{ url('/my-team') }}" class="relative group">My Team</a></li>
            <li><a href="#about" class="relative group">About</a></li>
          </ul>
        </div>

        <div class="flex items-center gap-6">
          <ul
            class="hidden md:flex md:flex-row md:items-center md:gap-[4vw] text-white"
          >
            <li>
              <a href="#home" class="relative group"
                >Home<span
                  class="absolute left-0 -bottom-1 h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"
                ></span
              ></a>
            </li>
            <li>
              <a href="#pokedex" class="relative group"
                >Pokédex<span
                  class="absolute left-0 -bottom-1 h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"
                ></span
              ></a>
            </li>
            <li>
              <a href="{{ url('/my-team') }}" class="relative group"
                >My Team<span
                  class="absolute left-0 -bottom-1 h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"
                ></span
              ></a>
            </li>
            <li>
              <a href="#about" class="relative group"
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
            >
              Sign In
            </a>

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

    <main
      id="home"
      class="flex justify-center h-[90vh] gap-6 md:rounded-bl-[150px] rounded-bl-[90px] md:justify-between md:w-full md:h-screen md:mx-auto bg-linear-to-b from-blue-950 from-0% via-blue-500 via-70% to-yellow-400 to-95"
    >
      <div
        class="mt-15 w-full md:mt-15 md:mr-2.5 md:ml-3 md:pl-7 md:mb-2.5 flex flex-col md:w-[45%]"
      >
        <img
          class="md:object-cover"
          src="{{ asset('assets/wikimon-logo.png') }}"
          alt="Wikimon logo"
        />
        <p
          class="m-2 p-4.5 md:pl-10 md:mb-2.5 text-justify font-medium text-white md:text-[20px]"
        >
          Welcome to Wikimon — the ultimate Pokémon encyclopedia. Here, you’ll
          find detailed information about every Pokémon ever discovered, from
          their types, abilities, and evolutions to their stories and habitats.
        </p>
        <div class="ml-7 md:pl-2.5 md:mt-2.5">
          <a
            class="flex items-center justify-center gap-1 h-[40px] md:h-[50px] w-fit p-2.5 bg-white rounded-4xl hover:bg-gray-100 hover:outline-offset-4 hover:outline-2 hover:outline-gray-100 transition-all duration-100 ease-in-out"
            href="#pokedex"
          >
            <img
              class="h-full w-auto object-contain"
              src="{{ asset('assets/pokeball-icon.png') }}"
              alt="Pokeball icon"
            />
            <span class="font-black p-1">Discover Pokédex</span>
          </a>
        </div>
      </div>
      <div class="hidden md:w-[55%] md:flex md:justify-center md:items-center">
        <img
          class="md:pl-10 md:w-[90%] md:h-auto md:object-cover"
          src="{{ asset('assets/trio-poke.png') }}"
          alt="Starters"
        />
      </div>
    </main>

    <div
      class="carousel mt-[50px] mx-auto w-[95%] flex overflow-hidden items-center rounded-[40px] relative"
    >
      <div
        class="absolute left-0 top-0 h-full w-10 bg-gradient-to-r from-gray-900 to-transparent z-10"
      ></div>
      <div
        class="absolute right-0 top-0 h-full w-10 bg-gradient-to-l from-gray-900 to-transparent z-10"
      ></div>

      <div class="group flex items-center gap-6 animate-spinSlide px-3">
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/1.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/2.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/3.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/4.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/5.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/6.jpg') }}" /></div>
      </div>
      <div class="group flex items-center gap-6 animate-spinSlide px-3" aria-hidden="true">
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/1.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/2.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/3.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/4.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/5.jpg') }}" /></div>
        <div class="card"><img class="w-full h-full object-cover" src="{{ asset('assets/6.jpg') }}" /></div>
      </div>
    </div>

    <div id="pokedex" class="w-full min-h-screen text-white pt-10">
      <div class="pokedex-menu">
        <p class="font-black text-4xl md:text-8xl m-5 md:ml-10 text">
          Pokédex
          <span
            class="font-medium text-2xl md:pl-1 md:text-4xl leading-[0.8] flex"
            >Discover Your Pokemon</span
          >
        </p>

        <div class="pokedex-button">
          <div class="flex items-center justify-between ml-5 md:ml-10 mt-4 mr-5">
            <p class="filter-separator !ml-0 !mt-0">Filter by Generation</p>
            <button
              id="reset-filter-btn"
              class="hidden px-4 py-1.5 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs md:text-sm font-bold shadow-md transition-all flex items-center gap-2"
            >
              <ion-icon name="refresh"></ion-icon>
              Reset Filters
            </button>
          </div>

          <div class="filter ml-5 md:ml-10 overflow-x-auto font-light flex gap-2 pb-2">
            <button class="generation-button gen-1 px-4 py-1 border-2 border-red-600 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-colors">Gen 1</button>
            <button class="generation-button gen-2 px-4 py-1 border-2 border-amber-400 text-amber-400 rounded-lg hover:bg-amber-400 hover:text-white transition-colors">Gen 2</button>
            <button class="generation-button gen-3 px-4 py-1 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-colors">Gen 3</button>
            <button class="generation-button gen-4 px-4 py-1 border-2 border-cyan-400 text-cyan-400 rounded-lg hover:bg-cyan-400 hover:text-white transition-colors">Gen 4</button>
            <button class="generation-button gen-5 px-4 py-1 border-2 border-gray-400 text-gray-400 rounded-lg hover:bg-gray-400 hover:text-white transition-colors">Gen 5</button>
            <button class="generation-button gen-6 px-4 py-1 border-2 border-blue-800 text-blue-800 rounded-lg hover:bg-blue-800 hover:text-white transition-colors">Gen 6</button>
            <button class="generation-button gen-7 px-4 py-1 border-2 border-orange-500 text-orange-500 rounded-lg hover:bg-orange-500 hover:text-white transition-colors">Gen 7</button>
            <button class="generation-button gen-8 px-4 py-1 border-2 border-pink-500 text-pink-500 rounded-lg hover:bg-pink-500 hover:text-white transition-colors">Gen 8</button>
            <button class="generation-button gen-9 px-4 py-1 border-2 border-purple-600 text-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition-colors">Gen 9</button>
          </div>

          <p class="filter-separator ml-5 md:ml-10">Filter by Type</p>
          <div class="filter ml-5 md:ml-10 flex gap-2 pb-2 overflow-x-auto font-bold text-white">
            <button class="filter-button bg-gray-400 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="normal">Normal</button>
            <button class="filter-button bg-green-700 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="grass">Grass</button>
            <button class="filter-button bg-orange-600 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="fire">Fire</button>
            <button class="filter-button bg-blue-400 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="water">Water</button>
            <button class="filter-button bg-green-500 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="bug">Bug</button>
            <button class="filter-button bg-amber-400 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="electric">Electric</button>
            <button class="filter-button bg-amber-700 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="rock">Rock</button>
            <button class="filter-button bg-purple-800 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="ghost">Ghost</button>
            <button class="filter-button bg-purple-400 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="poison">Poison</button>
            <button class="filter-button bg-pink-500 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="psychic">Psychic</button>
            <button class="filter-button bg-amber-900 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="fighting">Fighting</button>
            <button class="filter-button bg-orange-300 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="ground">Ground</button>
            <button class="filter-button bg-red-600 px-4 py-1 rounded-lg hover:ring-2 ring-white transition-all" data-type="dragon">Dragon</button>
          </div>
        </div>
      </div>

      <div
        class="pokedex-content h-auto mt-2.5 md:mt-4 md:rounded-tl-[150px] rounded-tl-[90px] w-full bg-linear-to-t from-blue-950 from-0% via-blue-500 via-70% to-yellow-400 to-80"
      >
        <div
          id="pokedex-grid"
          class="mx-auto pt-[40px] px-2 md:px-10 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-6 w-full md:w-[95%] max-w-7xl pb-10"
        ></div>

        <div class="flex justify-center mt-4 pb-16">
          <button
            id="load-more-btn"
            class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 px-8 rounded-full shadow-lg transition-all transform hover:scale-105 flex items-center gap-2"
          >
            <span id="btn-text">Load More Pokémon</span>
            <svg
              id="btn-loader"
              class="animate-spin h-5 w-5 text-black hidden"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>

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
            <li><a href="#home" class="hover:text-white">Home</a></li>
            <li><a href="#pokedex" class="hover:text-white">Pokédex</a></li>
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

            <button
              id="modal-action-btn"
              class="mt-6 px-8 py-2 bg-yellow-400 text-black font-bold rounded-full hover:bg-yellow-500 transition-colors transform hover:scale-105"
            >
              Add to Team
            </button>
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