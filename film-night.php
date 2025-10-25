<?php
/**
 * Template Name: Film Night Picker
 * Description: A cozy helper page that guides two people to a movie choice based on mood and run time.
 *
 * @package FilmNightHelper
 */

global $post;

get_header();
?>

<main id="film-night-picker" class="film-night-picker">
    <section class="intro">
        <h1>Film Night Picker</h1>
        <p>Set the vibe, pick how much time you have, and let the picker suggest something for tonight's watch.</p>
    </section>

    <form class="picker" id="film-picker-form">
        <div class="picker__group">
            <label for="film-mood">What are you in the mood for?</label>
            <select id="film-mood" name="film-mood" required>
                <option value="" selected disabled>Select a vibe</option>
                <option value="cozy">Cozy &amp; comforting</option>
                <option value="adventurous">Adventurous &amp; epic</option>
                <option value="romantic">Romantic</option>
                <option value="thrilling">Edge-of-your-seat</option>
                <option value="thoughtful">Thoughtful &amp; artsy</option>
                <option value="laughs">Laugh-out-loud</option>
            </select>
        </div>

        <div class="picker__group">
            <span class="picker__label">How much time do you have?</span>
            <div class="picker__radio-group" role="radiogroup" aria-labelledby="runtime-label">
                <label>
                    <input type="radio" name="film-runtime" value="short" required>
                    Under 100 minutes
                </label>
                <label>
                    <input type="radio" name="film-runtime" value="medium">
                    About 2 hours
                </label>
                <label>
                    <input type="radio" name="film-runtime" value="long">
                    2.5 hours or more
                </label>
            </div>
        </div>

        <button type="submit" class="picker__submit">Suggest a movie</button>
    </form>

    <section class="result" id="film-result" hidden>
        <h2>Your movie match</h2>
        <article class="result__card" aria-live="polite">
            <h3 id="film-title"></h3>
            <p id="film-details"></p>
            <p class="result__streaming" id="film-streaming"></p>
        </article>
        <button type="button" class="picker__secondary" id="film-another">Show another option</button>
    </section>

    <section class="tips">
        <h2>Decision helpers</h2>
        <ul>
            <li>Make it a double-feature by mixing moods: start with something light, end with a thriller.</li>
            <li>Keep notes on what you both loved (or noped) to refine the list next time.</li>
            <li>Not feeling a pick? Hit “Show another option” until one sparks joy.</li>
        </ul>
    </section>
</main>

<style>
    :root {
        --picker-bg: #0b132b;
        --picker-accent: #ff6b6b;
        --picker-accent-dark: #d94c4c;
        --picker-surface: rgba(255, 255, 255, 0.07);
        --picker-text: #f1f5f9;
        --picker-muted: #cbd5f5;
        --picker-radius: 16px;
        --picker-transition: 200ms ease-in-out;
    }

    .film-night-picker {
        font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: var(--picker-text);
        background: linear-gradient(145deg, #1c2541, #3a506b);
        min-height: 70vh;
        padding: clamp(2rem, 3vw, 4rem) clamp(1.5rem, 4vw, 5rem);
        display: grid;
        gap: clamp(2rem, 3vw, 3.5rem);
    }

    .film-night-picker h1,
    .film-night-picker h2 {
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .film-night-picker .intro p {
        margin: 0;
        max-width: 45ch;
        color: var(--picker-muted);
    }

    .picker {
        background: var(--picker-surface);
        backdrop-filter: blur(12px);
        border-radius: var(--picker-radius);
        padding: clamp(1.5rem, 3vw, 2.75rem);
        display: grid;
        gap: 2rem;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.3);
    }

    .picker__group {
        display: grid;
        gap: 0.75rem;
    }

    .picker__group label,
    .picker__label {
        font-weight: 600;
        letter-spacing: 0.01em;
    }

    .picker select,
    .picker input[type="radio"] {
        accent-color: var(--picker-accent);
    }

    .picker select {
        appearance: none;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.1);
        color: var(--picker-text);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
        transition: box-shadow var(--picker-transition), transform var(--picker-transition);
    }

    .picker select:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.35);
        transform: translateY(-1px);
    }

    .picker__radio-group {
        display: grid;
        gap: 0.5rem;
    }

    .picker__radio-group label {
        background: rgba(255, 255, 255, 0.08);
        padding: 0.65rem 0.75rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: background var(--picker-transition), transform var(--picker-transition);
        cursor: pointer;
    }

    .picker__radio-group input[type="radio"] {
        width: 1rem;
        height: 1rem;
    }

    .picker__radio-group label:hover,
    .picker__radio-group input[type="radio"]:focus-visible + span {
        background: rgba(255, 255, 255, 0.12);
        transform: translateY(-1px);
    }

    .picker__submit,
    .picker__secondary {
        align-self: flex-start;
        border: none;
        border-radius: 999px;
        padding: 0.85rem 1.75rem;
        font-size: 1rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        cursor: pointer;
        transition: transform var(--picker-transition), box-shadow var(--picker-transition);
    }

    .picker__submit {
        background: var(--picker-accent);
        color: #fff;
        box-shadow: 0 12px 22px rgba(255, 107, 107, 0.35);
    }

    .picker__submit:hover,
    .picker__submit:focus-visible {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(255, 107, 107, 0.45);
    }

    .picker__secondary {
        background: transparent;
        color: var(--picker-muted);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.18);
    }

    .picker__secondary:hover,
    .picker__secondary:focus-visible {
        color: #fff;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.28);
        transform: translateY(-1px);
    }

    .result {
        background: var(--picker-surface);
        border-radius: var(--picker-radius);
        padding: clamp(1.75rem, 3vw, 3rem);
        display: grid;
        gap: 1.5rem;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
    }

    .result__card {
        display: grid;
        gap: 0.5rem;
    }

    .result__card h3 {
        font-size: clamp(1.5rem, 2vw, 2rem);
    }

    .result__card p {
        margin: 0;
        color: var(--picker-muted);
    }

    .result__streaming {
        font-style: italic;
    }

    .tips {
        background: rgba(0, 0, 0, 0.15);
        border-radius: var(--picker-radius);
        padding: clamp(1.5rem, 3vw, 2.5rem);
    }

    .tips ul {
        margin: 0;
        padding-left: 1.25rem;
        display: grid;
        gap: 0.6rem;
        color: var(--picker-muted);
    }

    @media (min-width: 900px) {
        .film-night-picker {
            grid-template-columns: 1fr 1fr;
            grid-template-areas:
                "intro picker"
                "result picker"
                "tips tips";
        }

        .intro {
            grid-area: intro;
        }

        .picker {
            grid-area: picker;
            align-self: center;
        }

        .result {
            grid-area: result;
        }

        .tips {
            grid-area: tips;
        }
    }
</style>

<script>
    (function () {
        const filmData = {
            cozy: {
                short: [
                    {
                        title: "Paddington 2",
                        details: "A heartfelt adventure with the sweetest bear in London.",
                        streaming: "Stream on Prime Video or rent on Apple TV."
                    },
                    {
                        title: "Julie & Julia",
                        details: "Comfort food cinema with parallel stories and lots of butter.",
                        streaming: "Stream on Netflix."
                    }
                ],
                medium: [
                    {
                        title: "Little Women (2019)",
                        details: "Warm, nostalgic, and perfect for curling up together.",
                        streaming: "Stream on Starz or rent on Apple TV."
                    },
                    {
                        title: "The Hundred-Foot Journey",
                        details: "A gentle foodie film full of charm and romance.",
                        streaming: "Rent on Apple TV or Amazon."
                    }
                ],
                long: [
                    {
                        title: "Pride & Prejudice (2005)",
                        details: "Classic romance with lush cinematography and wit.",
                        streaming: "Stream on Max."
                    }
                ]
            },
            adventurous: {
                short: [
                    {
                        title: "Edge of Tomorrow",
                        details: "Smart sci-fi action that moves at a brisk pace.",
                        streaming: "Stream on DirecTV or rent on Apple TV."
                    }
                ],
                medium: [
                    {
                        title: "Guardians of the Galaxy",
                        details: "Space adventures, great soundtrack, and lots of heart.",
                        streaming: "Stream on Disney+."
                    },
                    {
                        title: "Star Trek (2009)",
                        details: "Fast-paced reboot packed with action and chemistry.",
                        streaming: "Stream on Paramount+."
                    }
                ],
                long: [
                    {
                        title: "The Lord of the Rings: The Fellowship of the Ring",
                        details: "Epic fantasy journey with breathtaking moments.",
                        streaming: "Stream on Max."
                    },
                    {
                        title: "Dune",
                        details: "Immersive sci-fi world-building with stunning visuals.",
                        streaming: "Stream on Max."
                    }
                ]
            },
            romantic: {
                short: [
                    {
                        title: "Before Sunset",
                        details: "An intimate walk-and-talk romance set in Paris.",
                        streaming: "Rent on Apple TV or Amazon."
                    },
                    {
                        title: "About Time",
                        details: "Time-travel charm with sincere romance.",
                        streaming: "Stream on Netflix."
                    }
                ],
                medium: [
                    {
                        title: "La La Land",
                        details: "A musical about love, dreams, and the paths we choose.",
                        streaming: "Stream on Netflix."
                    },
                    {
                        title: "Crazy Rich Asians",
                        details: "Glitzy rom-com with gorgeous locations.",
                        streaming: "Stream on Max."
                    }
                ],
                long: [
                    {
                        title: "Titanic",
                        details: "Sweeping romance and high-stakes drama at sea.",
                        streaming: "Stream on Paramount+ or rent elsewhere."
                    }
                ]
            },
            thrilling: {
                short: [
                    {
                        title: "A Quiet Place",
                        details: "Nerve-wracking suspense that keeps you glued to the screen.",
                        streaming: "Stream on Paramount+."
                    },
                    {
                        title: "Get Out",
                        details: "Tension-packed social thriller with sharp commentary.",
                        streaming: "Stream on Peacock."
                    }
                ],
                medium: [
                    {
                        title: "Knives Out",
                        details: "Clever whodunit with humor and twists.",
                        streaming: "Stream on Netflix."
                    },
                    {
                        title: "Gone Girl",
                        details: "Dark mystery thriller that keeps you guessing.",
                        streaming: "Stream on Hulu."
                    }
                ],
                long: [
                    {
                        title: "The Dark Knight",
                        details: "Iconic superhero thriller with unforgettable performances.",
                        streaming: "Stream on Max."
                    },
                    {
                        title: "Inception",
                        details: "Mind-bending thriller with layers of intrigue.",
                        streaming: "Stream on Netflix."
                    }
                ]
            },
            thoughtful: {
                short: [
                    {
                        title: "The Farewell",
                        details: "Tender family drama that balances humor and heartache.",
                        streaming: "Stream on Showtime."
                    },
                    {
                        title: "Lost in Translation",
                        details: "Melancholic and dreamy with beautiful Tokyo vibes.",
                        streaming: "Stream on Prime Video."
                    }
                ],
                medium: [
                    {
                        title: "Arrival",
                        details: "Introspective sci-fi exploring language and connection.",
                        streaming: "Stream on Paramount+."
                    },
                    {
                        title: "Past Lives",
                        details: "Poignant story about love, destiny, and timing.",
                        streaming: "Stream on Paramount+."
                    }
                ],
                long: [
                    {
                        title: "Blade Runner 2049",
                        details: "Atmospheric sci-fi meditation with gorgeous visuals.",
                        streaming: "Stream on Netflix."
                    }
                ]
            },
            laughs: {
                short: [
                    {
                        title: "Palm Springs",
                        details: "Time-loop rom-com that keeps the laughs coming.",
                        streaming: "Stream on Hulu."
                    },
                    {
                        title: "Game Night",
                        details: "Fast-paced comedy with playful twists.",
                        streaming: "Stream on Netflix."
                    }
                ],
                medium: [
                    {
                        title: "The Nice Guys",
                        details: "Buddy comedy with sharp wit and '70s style.",
                        streaming: "Stream on Netflix."
                    },
                    {
                        title: "Crazy, Stupid, Love.",
                        details: "Interwoven rom-com stories with a stellar cast.",
                        streaming: "Stream on Max."
                    }
                ],
                long: [
                    {
                        title: "Superbad",
                        details: "Coming-of-age comedy brimming with quotable moments.",
                        streaming: "Stream on Netflix."
                    }
                ]
            }
        };

        const form = document.getElementById("film-picker-form");
        const resultSection = document.getElementById("film-result");
        const titleEl = document.getElementById("film-title");
        const detailsEl = document.getElementById("film-details");
        const streamingEl = document.getElementById("film-streaming");
        const anotherBtn = document.getElementById("film-another");

        function getSelectedFilms(mood, runtime) {
            const moodSet = filmData[mood] || {};
            return moodSet[runtime] || [];
        }

        function pickRandomFilm(list) {
            if (!list.length) {
                return null;
            }
            const index = Math.floor(Math.random() * list.length);
            return list[index];
        }

        function displayFilm(film) {
            if (!film) {
                titleEl.textContent = "No match yet";
                detailsEl.textContent = "Try a different vibe or runtime to refresh the list.";
                streamingEl.textContent = "";
                return;
            }

            titleEl.textContent = film.title;
            detailsEl.textContent = film.details;
            streamingEl.textContent = film.streaming;
        }

        function showResult(film) {
            displayFilm(film);
            resultSection.hidden = false;
            resultSection.scrollIntoView({ behavior: "smooth", block: "start" });
        }

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            const mood = form.elements["film-mood"].value;
            const runtime = form.elements["film-runtime"].value;
            const options = getSelectedFilms(mood, runtime);
            const film = pickRandomFilm(options);
            showResult(film);
        });

        anotherBtn.addEventListener("click", function () {
            const mood = form.elements["film-mood"].value;
            const runtime = form.elements["film-runtime"].value;
            const options = getSelectedFilms(mood, runtime);
            const film = pickRandomFilm(options);
            displayFilm(film);
        });
    })();
</script>

<?php
get_footer();
