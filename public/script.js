/* =========================================
   1. KONFIGURASI & VARIABEL
   ========================================= */
const API_BASE_URL = "http://127.0.0.1:8000/api";

const typeColors = {
    normal: "bg-gray-400",
    grass: "bg-green-700",
    fire: "bg-orange-600",
    water: "bg-blue-400",
    bug: "bg-green-500",
    electric: "bg-amber-400",
    rock: "bg-amber-700",
    ghost: "bg-purple-800",
    poison: "bg-purple-400",
    psychic: "bg-pink-500",
    fighting: "bg-amber-900",
    ground: "bg-orange-300",
    dragon: "bg-red-600",
    fairy: "bg-pink-300",
    ice: "bg-sky-300",
    flying: "bg-blue-300",
    steel: "bg-gray-500",
};

const genRanges = {
    "gen-1": [1, 151],
    "gen-2": [152, 251],
    "gen-3": [252, 386],
    "gen-4": [387, 493],
    "gen-5": [494, 649],
    "gen-6": [650, 721],
    "gen-7": [722, 809],
    "gen-8": [810, 905],
    "gen-9": [906, 1025],
};

const genActiveColors = {
    "gen-1": "bg-red-600",
    "gen-2": "bg-amber-400",
    "gen-3": "bg-blue-600",
    "gen-4": "bg-cyan-400",
    "gen-5": "bg-gray-400",
    "gen-6": "bg-blue-800",
    "gen-7": "bg-orange-500",
    "gen-8": "bg-pink-500",
    "gen-9": "bg-purple-600",
};

// STATE MANAGEMENT
let state = {
    activeGen: null,
    activeTypes: [],
    filteredList: [],
    pointer: 0,
    itemsPerPage: 12,
    isLoading: false,
    myTeamIds: [],
    likedPokemonIds: [],
    userToken: localStorage.getItem("user_token"),
};

/* =========================================
   2. INITIALIZATION
   ========================================= */
document.addEventListener("DOMContentLoaded", function () {
    setupAuthListeners();
    checkLoginState();

    if (state.userToken) {
        Promise.all([fetchTeamData(), fetchLikedIds()]).then(() => {
            initPageContent();
        });
    } else {
        initPageContent();
    }

    // Event Listeners UI
    const loadMoreBtn = document.getElementById("load-more-btn");
    if (loadMoreBtn)
        loadMoreBtn.addEventListener("click", () => {
            if (!state.isLoading) renderBatch();
        });

    const modal = document.getElementById("pokemonModal");
    if (modal)
        modal.addEventListener("click", (e) => {
            if (e.target === modal) closeModal();
        });

    const modalActionBtn = document.getElementById("modal-action-btn");
    if (modalActionBtn)
        modalActionBtn.addEventListener("click", handleModalAction);

    const resetBtn = document.getElementById("reset-filter-btn");
    if (resetBtn) resetBtn.addEventListener("click", resetFilters);

    const profileModal = document.getElementById("profileModal");
    if (profileModal)
        profileModal.addEventListener("click", (e) => {
            if (e.target === profileModal) closeProfileModal();
        });

    setupMobileMenu();
});

function initPageContent() {
    if (document.getElementById("pokedex-grid")) {
        setupFilters();
        updateGenUI();
        applyFilters();
    }
    if (document.getElementById("my-team-grid")) {
        renderMyTeamPage();
    }
}

/* =========================================
   3. AUTHENTICATION
   ========================================= */
const setupAuthListeners = () => {
    const handleAuth = async (formId, endpoint, btnText) => {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const btn = form.querySelector("button[type=submit]");
            const originalText = btn.textContent;

            try {
                btn.textContent = btnText;
                btn.disabled = true;

                const res = await fetch(`${API_BASE_URL}/${endpoint}`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                    },
                    body: JSON.stringify(data),
                });

                const result = await res.json();
                if (!res.ok) throw new Error(result.message || "Auth failed");

                saveUserSession(result);
                window.location.href = "/";
            } catch (error) {
                alert("Error: " + error.message);
                btn.textContent = originalText;
                btn.disabled = false;
            }
        });
    };
    handleAuth("register-form", "register", "Creating Account...");
    handleAuth("login-form", "login", "Signing In...");
};

const saveUserSession = (data) => {
    localStorage.setItem("user_token", data.token);
    localStorage.setItem("user_name", data.user.name);
    localStorage.setItem("user_email", data.user.email);
    state.userToken = data.token;
};

const checkLoginState = () => {
    const isLoggedIn = !!localStorage.getItem("user_token");
    const signInBtn = document.getElementById("nav-signin-btn");
    const profileBtn = document.getElementById("nav-profile-btn");

    if (signInBtn && profileBtn) {
        signInBtn.classList.toggle("hidden", isLoggedIn);
        profileBtn.classList.toggle("hidden", !isLoggedIn);
    }
    if (isLoggedIn && document.getElementById("profile-username")) {
        document.getElementById("profile-username").textContent =
            localStorage.getItem("user_name");
        document.getElementById("profile-email").textContent =
            localStorage.getItem("user_email");
    }
};

window.handleLogout = async () => {
    if (state.userToken) {
        try {
            await fetch(`${API_BASE_URL}/logout`, {
                method: "POST",
                headers: {
                    Authorization: `Bearer ${state.userToken}`,
                    Accept: "application/json",
                },
            });
        } catch (e) {}
    }
    localStorage.clear();
    alert("Logged out successfully.");
    window.location.href = "/";
};

/* =========================================
   4. DATA FETCHING (OPTIMIZED)
   ========================================= */

// Fetch My Team IDs
const fetchTeamData = async () => {
    try {
        const res = await fetch(`${API_BASE_URL}/teams`, {
            headers: {
                Authorization: `Bearer ${state.userToken}`,
                Accept: "application/json",
            },
        });
        if (!res.ok) throw new Error("Auth Error");
        const data = await res.json();
        state.myTeamIds = data.map((p) => p.pokemon_api_id);
        return data;
    } catch (error) {
        return [];
    }
};

// Fetch Liked IDs
const fetchLikedIds = async () => {
    try {
        const res = await fetch(`${API_BASE_URL}/likes`, {
            headers: {
                Authorization: `Bearer ${state.userToken}`,
                Accept: "application/json",
            },
        });
        if (!res.ok) throw new Error();
        const data = await res.json();
        state.likedPokemonIds = data;
    } catch (e) {
        state.likedPokemonIds = [];
    }
};

/* =========================================
   5. FILTER & UI LOGIC
   ========================================= */
const setupFilters = () => {
    document.querySelectorAll(".generation-button").forEach((btn) => {
        btn.addEventListener("click", () => {
            const sGen = Array.from(btn.classList).find(
                (c) => c.startsWith("gen-") && c !== "generation-button"
            );
            state.activeGen = state.activeGen === sGen ? null : sGen;
            updateGenUI();
            applyFilters();
        });
    });

    document.querySelectorAll(".filter-button").forEach((btn) => {
        btn.addEventListener("click", () => {
            const type = btn.dataset.type;
            if (state.activeTypes.includes(type)) {
                state.activeTypes = state.activeTypes.filter((t) => t !== type);
                btn.classList.remove(
                    "ring-4",
                    "ring-white",
                    "scale-110",
                    "z-10"
                );
                btn.classList.add("opacity-100");
            } else {
                if (state.activeTypes.length >= 2) {
                    alert("Max 2 types!");
                    return;
                }
                state.activeTypes.push(type);
                btn.classList.add("ring-4", "ring-white", "scale-110", "z-10");
            }
            document.querySelectorAll(".filter-button").forEach((b) => {
                if (
                    !state.activeTypes.includes(b.dataset.type) &&
                    state.activeTypes.length > 0
                )
                    b.classList.add("opacity-40");
                else b.classList.remove("opacity-40");
            });
            applyFilters();
        });
    });
};

const updateGenUI = () => {
    document.querySelectorAll(".generation-button").forEach((btn) => {
        btn.classList.remove("active", "text-white", "border-transparent");
        Object.values(genActiveColors).forEach((bg) =>
            btn.classList.remove(bg)
        );
        const myGen = Array.from(btn.classList).find(
            (c) => c.startsWith("gen-") && c !== "generation-button"
        );
        if (state.activeGen === myGen) {
            btn.classList.add("active", "text-white", "border-transparent");
            if (genActiveColors[myGen])
                btn.classList.add(genActiveColors[myGen]);
        }
    });
};

const resetFilters = () => {
    state.activeGen = null;
    state.activeTypes = [];
    updateGenUI();
    document
        .querySelectorAll(".filter-button")
        .forEach((b) =>
            b.classList.remove(
                "ring-4",
                "ring-white",
                "scale-110",
                "z-10",
                "opacity-40"
            )
        );
    applyFilters();
};

const setLoading = (loading) => {
    state.isLoading = loading;
    const loader = document.getElementById("btn-loader");
    const btnText = document.getElementById("btn-text");
    const btn = document.getElementById("load-more-btn");
    if (btn) {
        if (loading) {
            loader?.classList.remove("hidden");
            btnText.textContent = "Loading...";
            btn.classList.add("opacity-75", "cursor-not-allowed");
        } else {
            loader?.classList.add("hidden");
            btnText.textContent = "Load More Pokémon";
            btn.classList.remove("opacity-75", "cursor-not-allowed");
        }
    }
};

const checkLoadMoreVisibility = (shouldHide) => {
    const btn = document.getElementById("load-more-btn");
    if (btn)
        shouldHide
            ? btn.classList.add("hidden")
            : btn.classList.remove("hidden");
};

/* =========================================
   6. RENDER LOGIC
   ========================================= */

const applyFilters = async () => {
    const grid = document.getElementById("pokedex-grid");
    const resetBtn = document.getElementById("reset-filter-btn");
    const loadMoreBtn = document.getElementById("load-more-btn");

    grid.innerHTML = "";
    state.pointer = 0;
    if (state.activeGen !== null || state.activeTypes.length > 0)
        resetBtn.classList.remove("hidden");
    else resetBtn.classList.add("hidden");

    setLoading(true);
    let candidateIDs = [];
    if (state.activeGen) {
        const [start, end] = genRanges[state.activeGen];
        for (let i = start; i <= end; i++) candidateIDs.push(i);
    } else {
        for (let i = 1; i <= 1025; i++) candidateIDs.push(i);
    }

    if (state.activeTypes.length > 0) {
        const typeResponses = await Promise.all(
            state.activeTypes.map((type) =>
                fetch(`https://pokeapi.co/api/v2/type/${type}`).then((r) =>
                    r.json()
                )
            )
        );
        const typeIdArrays = typeResponses.map((data) =>
            data.pokemon.map((p) =>
                parseInt(p.pokemon.url.split("/").slice(-2, -1)[0])
            )
        );
        state.filteredList = candidateIDs.filter((id) =>
            typeIdArrays.every((typeArr) => typeArr.includes(id))
        );
    } else {
        state.filteredList = candidateIDs;
    }

    if (state.filteredList.length === 0) {
        grid.innerHTML =
            '<div class="col-span-full text-center text-gray-400 text-xl py-10">No Pokémon found.</div>';
        loadMoreBtn.classList.add("hidden");
    } else {
        await renderBatch();
    }
    setLoading(false);
};

const renderBatch = async () => {
    const container = document.getElementById("pokedex-grid");
    setLoading(true);
    const start = state.pointer;
    const end = Math.min(
        state.pointer + state.itemsPerPage,
        state.filteredList.length
    );
    for (let i = start; i < end; i++) {
        await getPokemonDetail(state.filteredList[i], container);
    }
    state.pointer = end;
    checkLoadMoreVisibility(state.pointer >= state.filteredList.length);
    setLoading(false);
};

const getPokemonDetail = async (id, container) => {
    try {
        const res = await fetch(`https://pokeapi.co/api/v2/pokemon/${id}`);
        const data = await res.json();

        let description = "Desc not available.";
        try {
            if (data.species && data.species.url) {
                const speciesRes = await fetch(data.species.url);
                const speciesData = await speciesRes.json();
                const entry = speciesData.flavor_text_entries.find(
                    (e) => e.language.name === "en"
                );
                if (entry)
                    description = entry.flavor_text.replace(
                        /[\f\n\r\t\v]/g,
                        " "
                    );
            }
        } catch (e) {}

        renderCard(data, description, container);
    } catch (e) {}
};

const renderCard = (pokemon, description, container, options = {}) => {
    const { isTeamView = false } = options;

    const types = pokemon.types || [{ type: { name: "normal" } }];
    const image =
        pokemon.sprites.other["official-artwork"].front_default ||
        pokemon.sprites.front_default;
    const displayName = pokemon.nickname || pokemon.name;
    const nameDisplay =
        displayName.charAt(0).toUpperCase() + displayName.slice(1);
    const originalNameDisplay = pokemon.nickname
        ? `<span class="text-xs text-gray-500 block">(${pokemon.name})</span>`
        : "";

    const typesHTML = types
        .map((t) => {
            const tColor = typeColors[t.type.name] || "bg-gray-500";
            return `<span class="${tColor} text-white text-[10px] md:text-sm px-2 py-0.5 md:py-1 rounded-md shadow-sm capitalize">${t.type.name}</span>`;
        })
        .join(" ");

    const renameBtnHTML = isTeamView
        ? `
    <button onclick="event.stopPropagation(); renamePokemon(${pokemon.databaseId}, '${displayName}')" 
            class="ml-2 text-gray-400 hover:text-yellow-400 transition-colors z-30 relative">
        <ion-icon name="pencil" class="text-lg"></ion-icon>
    </button>
  `
        : "";

    const card = document.createElement("div");
    card.className = "grid-content group relative";

    card.innerHTML = `
    <div class="p-3 h-full flex flex-col relative z-10"> 
      <div class="absolute -right-4 -top-4 w-20 h-20 md:w-40 md:h-40 bg-gray-100/50 rounded-full z-0 pointer-events-none"></div>
      
      <div class="w-full flex justify-center items-center mb-1 z-10">
        <img src="${image}" alt="${nameDisplay}" loading="lazy" class="h-20 w-20 md:h-40 md:w-40 object-contain drop-shadow-md group-hover:scale-110 transition-transform duration-300">
      </div>
      
      <div class="flex flex-col flex-grow justify-end z-10">
        <span class="text-[10px] md:text-sm text-gray-400 font-mono">#${pokemon.id
            .toString()
            .padStart(3, "0")}</span>
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm md:text-xl font-bold text-gray-800 leading-tight mb-1 truncate">${nameDisplay}</h3>
                ${originalNameDisplay}
            </div>
            ${renameBtnHTML}
        </div>
        <div class="flex gap-1 mt-1 flex-wrap">${typesHTML}</div>
      </div>
    </div>
  `;

    const pokeData = {
        id: pokemon.id,
        name: pokemon.name,
        image,
        description,
        typesArray: types,
        height: (pokemon.height || 0) / 10 + " m",
        weight: (pokemon.weight || 0) / 10 + " kg",
        ability: pokemon.abilities?.[0]?.ability?.name || "-",
        base_experience: pokemon.base_experience || 0,
        nameDisplay: nameDisplay,
    };

    card.addEventListener("click", (e) => {
        if (!e.target.closest("button")) openModal(pokeData);
    });

    container.appendChild(card);
};

const renderMyTeamPage = async () => {
    const container = document.getElementById("my-team-grid");
    const emptyMsg = document.getElementById("empty-message");
    const countEl = document.getElementById("team-count");

    if (!state.userToken) {
        window.location.href = "/login";
        return;
    }

    container.innerHTML = "";
    container.appendChild(emptyMsg);

    const myTeam = await fetchTeamData();
    countEl.textContent = myTeam.length;

    if (myTeam.length === 0) {
        emptyMsg.classList.remove("hidden");
    } else {
        emptyMsg.classList.add("hidden");
        myTeam.forEach((p) => {
            const mockPokemon = {
                id: p.pokemon_api_id,
                databaseId: p.id,
                name: p.original_name,
                nickname: p.nickname,
                types: [{ type: { name: "normal" } }],
                sprites: {
                    other: { "official-artwork": { front_default: p.image } },
                },
                height: 0,
                weight: 0,
                abilities: [{ ability: { name: "-" } }],
                base_experience: 0,
            };
            renderCard(mockPokemon, "Your Team Member", container, {
                isTeamView: true,
            });
        });
    }
};

/* =========================================
   7. MODAL & PROFILE LOGIC
   ========================================= */

// --- PROFILE MODAL LOGIC ---
window.openProfileModal = async () => {
    const modal = document.getElementById("profileModal");
    if (!modal) return;
    modal.classList.remove("hidden");

    document.getElementById("profile-username").textContent = "Loading...";
    document.getElementById("profile-email").textContent = "...";
    document.getElementById("fav-poke-name").textContent = "-";
    document.getElementById("fav-poke-img").classList.add("hidden");

    if (!state.userToken) {
        alert("Please login first.");
        window.location.href = "/login";
        return;
    }

    try {
        const res = await fetch(`${API_BASE_URL}/profile`, {
            headers: {
                Authorization: `Bearer ${state.userToken}`,
                Accept: "application/json",
            },
        });
        const data = await res.json();

        document.getElementById("profile-username").textContent =
            data.user.name;
        document.getElementById("profile-email").textContent = data.user.email;

        if (data.favorite_pokemon_id) {
            const pokeRes = await fetch(
                `https://pokeapi.co/api/v2/pokemon/${data.favorite_pokemon_id}`
            );
            const pokeData = await pokeRes.json();
            const favName =
                pokeData.name.charAt(0).toUpperCase() + pokeData.name.slice(1);
            const favImg = pokeData.sprites.front_default;
            const avatarImg =
                pokeData.sprites.other["official-artwork"].front_default;

            document.getElementById("fav-poke-name").textContent = favName;
            const imgEl = document.getElementById("fav-poke-img");
            imgEl.src = favImg;
            imgEl.classList.remove("hidden");
            document.getElementById("profile-avatar").src = avatarImg;
        } else {
            document.getElementById("fav-poke-name").textContent =
                "No Likes yet";
        }
    } catch (e) {
        document.getElementById("profile-username").textContent = "Error";
    }
};
window.closeProfileModal = () =>
    document.getElementById("profileModal")?.classList.add("hidden");

// --- LIKE ACTION (MODAL) ---
window.toggleLikeModal = async (id) => {
    if (!state.userToken) {
        alert("Please login to like pokemon!");
        return;
    }

    const isLiked = state.likedPokemonIds.includes(id);

    if (isLiked) {
        state.likedPokemonIds = state.likedPokemonIds.filter(
            (pid) => pid !== id
        );
    } else {
        state.likedPokemonIds.push(id);
    }

    updateLikeButtonUI(id, !isLiked);

    try {
        await fetch(`${API_BASE_URL}/like`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${state.userToken}`,
                Accept: "application/json",
            },
            body: JSON.stringify({ pokemon_api_id: id }),
        });
    } catch (e) {
        alert("Failed to sync like");
        if (isLiked) state.likedPokemonIds.push(id);
        else
            state.likedPokemonIds = state.likedPokemonIds.filter(
                (pid) => pid !== id
            );
        updateLikeButtonUI(id, isLiked);
    }
};

const updateLikeButtonUI = (id, isLiked) => {
    const btn = document.getElementById("modal-like-btn");
    if (!btn) return;

    const icon = btn.querySelector("ion-icon");
    const textSpan = btn.querySelector("span");

    if (isLiked) {
        icon.classList.remove("text-gray-300");
        icon.classList.add("text-red-500");
        icon.setAttribute("name", "heart");
        textSpan.textContent = "Liked";
        textSpan.classList.add("text-red-500");
    } else {
        icon.classList.remove("text-red-500");
        icon.classList.add("text-gray-300");
        icon.setAttribute("name", "heart-outline");
        textSpan.textContent = "Like";
        textSpan.classList.remove("text-red-500");
    }
};

// --- MODAL UTILS & RENAME ---
let currentModalPokemon = null;
const handleModalAction = async () => {
    if (!currentModalPokemon || !state.userToken) {
        if (!state.userToken) window.location.href = "/login";
        return;
    }
    const btn = document.getElementById("modal-action-btn");
    const isRemoving = state.myTeamIds.includes(currentModalPokemon.id);
    btn.textContent = "Processing...";
    btn.disabled = true;

    try {
        if (isRemoving) {
            const res = await fetch(
                `${API_BASE_URL}/teams/${currentModalPokemon.id}`,
                {
                    method: "DELETE",
                    headers: {
                        Authorization: `Bearer ${state.userToken}`,
                        Accept: "application/json",
                    },
                }
            );
            if (res.ok) {
                state.myTeamIds = state.myTeamIds.filter(
                    (id) => id !== currentModalPokemon.id
                );
                if (document.getElementById("my-team-grid")) renderMyTeamPage();
                else btn.textContent = "Add to Team";
                btn.className =
                    "mt-6 px-8 py-2 bg-yellow-400 text-black font-bold rounded-full hover:bg-yellow-500 transition-colors transform hover:scale-105";
            }
        } else {
            const res = await fetch(`${API_BASE_URL}/teams`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${state.userToken}`,
                    Accept: "application/json",
                },
                body: JSON.stringify({
                    pokemon_api_id: currentModalPokemon.id,
                    original_name: currentModalPokemon.name,
                    image: currentModalPokemon.image,
                }),
            });
            if (res.ok) {
                state.myTeamIds.push(currentModalPokemon.id);
                btn.textContent = "Remove from Team";
                btn.className =
                    "mt-6 px-8 py-2 bg-red-500 text-white font-bold rounded-full hover:bg-red-600 transition-colors transform hover:scale-105";
            } else {
                const msg = await res.json();
                alert(msg.message);
            }
        }
    } catch (e) {
        alert("Error");
    }
    btn.disabled = false;
};

window.renamePokemon = async (dbId, currentName) => {
    const newName = prompt("Enter new nickname:", currentName);
    if (!newName || newName === currentName) return;
    try {
        const res = await fetch(`${API_BASE_URL}/teams/${dbId}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${state.userToken}`,
                Accept: "application/json",
            },
            body: JSON.stringify({ nickname: newName }),
        });
        if (res.ok) {
            alert("Updated!");
            renderMyTeamPage();
        }
    } catch (e) {
        alert("Error");
    }
};

window.openModal = (p) => {
    currentModalPokemon = p;
    const modal = document.getElementById("pokemonModal");
    const btn = document.getElementById("modal-action-btn");
    if (!modal) return;

    document.getElementById("modal-image").src = p.image;
    document.getElementById("modal-name").textContent = p.nameDisplay;
    document.getElementById("modal-number").textContent =
        "#" + p.id.toString().padStart(3, "0");
    document.getElementById("modal-exp").textContent =
        "EXP: " + p.base_experience;
    const descEl = document.getElementById("modal-description");
    if (descEl) descEl.textContent = p.description;
    document.getElementById("modal-height").textContent = p.height;
    document.getElementById("modal-weight").textContent = p.weight;
    document.getElementById("modal-ability").textContent = p.ability;

    const mt = document.getElementById("modal-type");
    mt.innerHTML = "";
    mt.className = "flex justify-center gap-2 mt-4";
    if (p.typesArray) {
        p.typesArray.forEach((t) => {
            const tName = t.type.name;
            const tColor = typeColors[tName] || "bg-gray-500";
            const badge = document.createElement("span");
            badge.className = `${tColor} text-white px-6 py-1 rounded-full text-lg shadow-md capitalize`;
            badge.textContent = tName;
            mt.appendChild(badge);
        });
    }

    const isSaved = state.myTeamIds.includes(p.id);
    if (btn) {
        if (isSaved) {
            btn.textContent = "Remove from Team";
            btn.className =
                "mt-6 px-8 py-2 bg-red-500 text-white font-bold rounded-full hover:bg-red-600 transition-colors transform hover:scale-105";
        } else {
            btn.textContent = "Add to Team";
            btn.className =
                "mt-6 px-8 py-2 bg-yellow-400 text-black font-bold rounded-full hover:bg-yellow-500 transition-colors transform hover:scale-105";
        }
    }

    // --- INJECT TOMBOL LIKE ---
    const actionBtnContainer = btn.parentElement;
    const existingLikeBtn = document.getElementById("modal-like-btn");
    if (existingLikeBtn) existingLikeBtn.remove();

    const likeBtn = document.createElement("button");
    likeBtn.id = "modal-like-btn";
    likeBtn.onclick = () => toggleLikeModal(p.id);
    likeBtn.className =
        "mt-4 flex items-center gap-2 text-gray-400 hover:text-white transition-colors cursor-pointer group";

    const isLiked = state.likedPokemonIds.includes(p.id);
    likeBtn.innerHTML = `
    <ion-icon name="${isLiked ? "heart" : "heart-outline"}" 
              class="text-2xl ${
                  isLiked ? "text-red-500" : "text-gray-300"
              } group-hover:scale-110 transition-transform">
    </ion-icon>
    <span class="${isLiked ? "text-red-500 font-bold" : ""}">${
        isLiked ? "Liked" : "Like"
    }</span>
  `;
    actionBtnContainer.appendChild(likeBtn);

    modal.classList.remove("hidden");
};

window.closeModal = () =>
    document.getElementById("pokemonModal")?.classList.add("hidden");

const setupMobileMenu = () => {
    const navLinks = document.querySelector(".nav-links");
    const menuLinks = document.querySelectorAll(".nav-links li a");
    if (!navLinks) return;
    window.onToggleMenu = (e) => {
        const isHidden = navLinks.classList.contains("-translate-y-[120%]");
        if (isHidden) {
            e.name = "close";
            navLinks.classList.remove("-translate-y-[120%]");
            navLinks.classList.add("translate-y-0");
        } else {
            e.name = "menu";
            navLinks.classList.remove("translate-y-0");
            navLinks.classList.add("-translate-y-[120%]");
        }
    };
    menuLinks.forEach((link) =>
        link.addEventListener("click", () => {
            navLinks?.classList.add("-translate-y-[120%]");
            navLinks?.classList.remove("translate-y-0");
            const icon = document.querySelector(
                'ion-icon[onclick="onToggleMenu(this)"]'
            );
            if (icon) icon.name = "menu";
        })
    );
};
