<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>RoznaHub Reader</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .fade-enter {
            opacity: 0;
            transform: translateX(20px);
        }

        .fade-enter-active {
            opacity: 1;
            transform: translateX(0);
            transition: all 0.4s ease;
        }

        .tooltip {
            position: relative;
            cursor: pointer;
            color: #66428A;
            font-weight: 600;
        }

        .tooltip:hover::after {
            content: attr(data-meaning);
            position: absolute;
            bottom: 120%;
            left: 0;
            background: #203964;
            color: #fff;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- HEADER -->
    <div class="bg-[#203964] text-white p-4 flex justify-between items-center">
        <div class="font-bold text-lg">RoznaHub Reader</div>
        <div id="progress">Loading...</div>
    </div>

    <!-- TOOLBAR -->
    <div class="bg-white shadow p-3 flex justify-center gap-3 flex-wrap">
        <button onclick="prevPage()" class="px-4 py-2 bg-[#008080] text-white rounded">Prev</button>
        <button onclick="nextPage()" class="px-4 py-2 bg-[#008080] text-white rounded">Next</button>
        <button onclick="playAudio()" class="px-4 py-2 bg-[#008080] text-white rounded">🔊</button>
        <button onclick="stopAudio()" class="px-4 py-2 bg-red-500 text-white rounded">Mute</button>
        <button onclick="toggleGlossary()" class="px-4 py-2 bg-[#FFC300] text-black rounded">Glossary</button>
    </div>

    <!-- READER -->
    <div class="max-w-4xl mx-auto mt-6 bg-white shadow-lg p-6 rounded relative">

        <h1 id="pageTitle" class="text-2xl font-bold mb-4"></h1>

        <p id="pageContent" class="text-lg leading-relaxed"></p>

        <img id="pageImage" class="mt-4 rounded-lg shadow-md w-full hidden" alt="Page Image" loading="lazy">

        <div id="imageLoader" class="text-center mt-4 hidden">
            <span class="text-sm text-gray-500">Loading image...</span>
        </div>

    </div>

    <!-- GLOSSARY PANEL -->
    <div id="glossaryPanel"
        class="fixed top-0 right-[-320px] w-80 h-full bg-white shadow-lg p-4 transition-all duration-300 z-50 overflow-y-auto">

        <h2 class="text-xl font-bold mb-3">Glossary</h2>
        <div id="glossaryList"></div>

    </div>

    <script>
        // 🔥 CONFIG
        let readerId = {{ $id }};

        // 🔥 STATE
        let pages = [];
        let glossary = [];
        let currentPage = 0;
        let speech = null;

        // 🔥 FETCH DATA
        fetch(`/api/reader/${readerId}`)
            .then(res => res.json())
            .then(data => {

                pages = data.pages.map(p => ({
                    title: p.title,
                    image: p.image,
                    text: highlightWords(p.content, data.vocabularies)
                }));

                glossary = data.vocabularies;

                loadPage();
                loadGlossary();
            })
            .catch(err => {
                document.getElementById("pageTitle").innerText = "Error loading reader";
                console.error(err);
            });


        // 🔥 HIGHLIGHT VOCABULARY
        function highlightWords(text, vocabList) {

            vocabList.forEach(v => {

                let regex = new RegExp(`\\b${v.word}\\b`, 'gi');

                text = text.replace(regex,
                    `<span class="tooltip" data-meaning="${v.definition}">
            ${v.word}
            </span>`
                );

            });

            return text;
        }


        // 🔥 LOAD PAGE
        function loadPage() {

            if (!pages.length) return;

            let page = pages[currentPage];
            let content = document.getElementById("pageContent");
            let image = document.getElementById("pageImage");
            let loader = document.getElementById("imageLoader");

            content.classList.add("fade-enter");

            setTimeout(() => {
                document.getElementById("pageTitle").innerHTML = page.title;
                content.innerHTML = page.text;

                if (page.image) {

                    image.classList.add("hidden");
                    loader.classList.remove("hidden");

                    const img = new Image();
                    img.src = page.image;

                    img.onload = () => {
                        image.src = page.image;
                        image.classList.remove("hidden");
                        loader.classList.add("hidden");
                    };

                    img.onerror = () => {
                        loader.innerText = "Failed to load image";
                    };

                } else {
                    image.classList.add("hidden");
                    loader.classList.add("hidden");
                }

                content.classList.remove("fade-enter");
            }, 200);

            document.getElementById("progress").innerText =
                `Page ${currentPage + 1} / ${pages.length}`;

            saveProgress();
        }


        // 🔥 NAVIGATION
        function nextPage() {
            if (currentPage < pages.length - 1) {
                currentPage++;
                loadPage();
            }
        }

        function prevPage() {
            if (currentPage > 0) {
                currentPage--;
                loadPage();
            }
        }


        // 🔥 AUDIO
        function playAudio() {

            stopAudio();

            let text = document.getElementById("pageContent").innerText;

            speech = new SpeechSynthesisUtterance(text);
            speech.lang = "en-US";

            window.speechSynthesis.speak(speech);
        }

        function stopAudio() {
            window.speechSynthesis.cancel();
        }


        // 🔥 GLOSSARY PANEL
        function toggleGlossary() {

            let panel = document.getElementById("glossaryPanel");

            if (panel.style.right === "0px") {
                panel.style.right = "-320px";
            } else {
                panel.style.right = "0px";
            }
        }


        // 🔥 LOAD GLOSSARY
        function loadGlossary() {

            let container = document.getElementById("glossaryList");
            container.innerHTML = "";

            glossary.forEach(item => {

                let div = document.createElement("div");
                div.className = "mb-3 p-3 border rounded shadow-sm";

                div.innerHTML = `
      <b class="text-[#66428A]">${item.word}</b>
      <p class="text-sm">${item.definition}</p>
      <button onclick="speakWord('${item.word}')"
        class="text-xs bg-[#008080] text-white px-2 py-1 rounded mt-2">
        🔊 Speak
      </button>
    `;

                container.appendChild(div);
            });
        }


        // 🔥 SPEAK WORD
        function speakWord(word) {

            let speech = new SpeechSynthesisUtterance(word);
            speech.lang = "en-US";

            window.speechSynthesis.speak(speech);
        }


        // 🔥 SAVE PROGRESS
        function saveProgress() {

            fetch('/api/reader/progress', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    reader_id: readerId,
                    page: currentPage + 1
                })
            });

        }
    </script>

</body>

</html>
