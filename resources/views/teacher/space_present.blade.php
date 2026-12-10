<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>RoznaHub Visual Quiz</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* --- RESET & BASE --- */
    * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
    body {
        font-family: "Montserrat", sans-serif;
        height: 100vh; height: 100dvh;
        overflow: hidden; color: #fff; background: #1f73ff;
    }

    /* --- LAYOUT --- */
    .screen {
        position: relative; height: 100%; width: 100%;
        display: flex; flex-direction: column; align-items: center;
        background: linear-gradient(135deg, #1f73ff 0%, #0d5adb 100%);
    }
    .screen::after {
        content: ""; position: absolute; right: -30%; bottom: -20%;
        width: 100%; height: 100%; background: rgba(255, 255, 255, 0.05);
        transform: rotate(-35deg); pointer-events: none;
    }

    /* --- TOP BAR --- */
    .top-bar {
        position: relative; z-index: 5; width: 100%;
        display: flex; justify-content: center; align-items: center;
        padding: 15px 20px; min-height: 60px;
    }
    .join-pill {
        display: flex; align-items: center; gap: 8px; padding: 6px 8px 6px 16px;
        background: rgba(0, 0, 0, 0.25); border-radius: 999px; font-size: 13px;
        backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.1);
    }
    .join-text::after { content: "roznahub.com"; }
    .join-pill .code {
        padding: 6px 12px; border-radius: 999px; background: #fff; color: #1f73ff;
        font-weight: 800; font-size: 14px; letter-spacing: 0.5px;
    }
    .logo {
        position: absolute; right: 20px; top: 20px; font-size: 14px;
        font-weight: 700; opacity: 0.8; text-transform: uppercase;
    }

    /* --- CONTENT AREA --- */
    .content {
        flex: 1; z-index: 2; width: 100%;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 20px; text-align: center; overflow-y: auto;
    }
    .content-card {
        width: 100%; max-width: 900px; /* Slightly wider for visual options */
        display: flex; flex-direction: column; align-items: center;
        animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .question-title {
        font-size: clamp(1.5rem, 4vw, 3rem); font-weight: 700; margin-bottom: 16px;
        line-height: 1.1; text-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .content-text { font-size: clamp(1.2rem, 3vw, 2rem); font-weight: 500; margin-top: 20px; }
    .content-img {
        display: block; width: auto; max-width: 100%; max-height: 45vh;
        border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.25); object-fit: contain;
    }
    /* Image for top of MCQ question */
    .mcq-main-img {
        display: block; width: auto; max-width: 100%; max-height: 20vh;
        margin-bottom: 16px; border-radius: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); object-fit: contain;
    }
    .video-wrapper {
        width: 100%; max-width: 800px; position: relative; border-radius: 12px;
        overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); aspect-ratio: 16 / 9;
    }
    .youtube_player { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; }
    .player-count {
        background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 12px;
        font-weight: 600; margin-top: 20px; font-size: 0.9rem;
    }

    /* --- MCQ GRID STYLES (Updated for Visuals) --- */
    .mcq-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
        width: 100%; margin-top: 10px;
    }

    .mcq-option {
        /* Changed to column flex to stack image and text */
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 12px;
        border-radius: 12px; border: 4px solid transparent;
        font-weight: 700; color: white; cursor: pointer;
        transition: transform 0.1s, box-shadow 0.2s;
        box-shadow: 0 4px 0 rgba(0,0,0,0.2);
        text-align: center;
        height: 100%; /* Ensure buttons are same height in grid */
    }

    /* Styles specifically for visual options */
    .opt-img-cont {
        width: 100%;
        height: 140px; /* Fixed height for uniformity on desktop */
        margin-bottom: 10px;
        border-radius: 8px;
        overflow: hidden;
        background: rgba(0,0,0,0.1);
        position: relative;
    }

    .opt-img-cont img {
        width: 100%;
        height: 100%;
        object-fit: cover; /*Ensures image fills container nicely */
    }

    .opt-text {
        font-size: clamp(1rem, 1.5vw, 1.3rem);
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    /* Styles for standard text-only options */
    .mcq-option.text-only { padding: 24px 16px; font-size: clamp(1.2rem, 2vw, 1.6rem); }

    .mcq-option:active { transform: translateY(4px); box-shadow: none; }
    .mcq-option.selected { border-color: #fff; box-shadow: 0 0 15px rgba(255,255,255,0.5); }

    .opt-0 { background-color: #e21b3c; }
    .opt-1 { background-color: #1368ce; }
    .opt-2 { background-color: #d89e00; }
    .opt-3 { background-color: #26890c; }

    /* --- POLL STYLES (NEW) --- */
    .poll-wrapper {
        width: 100%; max-width: 600px;
        display: flex; flex-direction: column; gap: 12px;
        margin-top: 20px;
    }
    .poll-btn {
        position: relative;
        width: 100%;
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        padding: 16px 20px;
        cursor: pointer;
        overflow: hidden;
        transition: transform 0.2s, background-color 0.2s;
        text-align: left;
        display: flex; justify-content: space-between; align-items: center;
    }
    .poll-btn:hover { background: rgba(255, 255, 255, 0.25); }
    .poll-btn:active { transform: scale(0.98); }

    /* The colored bar inside the poll */
    .poll-fill {
        position: absolute;
        top: 0; left: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        width: 0%; /* Start at 0 width */
        z-index: 1;
        transition: width 1.2s cubic-bezier(0.25, 1, 0.5, 1);
        opacity: 0.2; /* Subtly visible fill */
    }

    .poll-content { position: relative; z-index: 2; font-weight: 700; font-size: 1.1rem; }
    .poll-percent {
        position: relative; z-index: 2; font-weight: 800; font-size: 1.1rem;
        opacity: 0; transform: translateX(10px); transition: all 0.5s ease;
    }

    /* State when poll is revealed */
    .poll-wrapper.revealed .poll-percent { opacity: 1; transform: translateX(0); }
    .poll-wrapper.revealed .poll-btn { pointer-events: none; } /* Disable further clicks */
    .poll-wrapper.revealed .poll-btn.user-selected { border-color: #fff; background: rgba(255,255,255,0.3); }


/* --- SEEK/SLIDER STYLES (NEW) --- */
.seek-wrapper { width: 100%; max-width: 600px; padding: 20px 0; }

    /* Custom Range Input Styling */
    .seek-slider {
        -webkit-appearance: none; width: 100%; height: 12px; border-radius: 99px;
        background: rgba(255,255,255,0.3); outline: none; transition: 0.2s;
    }
    /* Thumb (Handle) Styling */
    .seek-slider::-webkit-slider-thumb {
        -webkit-appearance: none; appearance: none;
        width: 36px; height: 36px; border-radius: 50%;
        background: #fff; cursor: pointer;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border: 4px solid #1f73ff; /* Blue border to pop */
        transition: transform 0.1s;
    }
    .seek-slider::-webkit-slider-thumb:active { transform: scale(1.2); }
    .seek-slider::-moz-range-thumb {
        width: 36px; height: 36px; border-radius: 50%;
        background: #fff; cursor: pointer; border: 4px solid #1f73ff;
    }

    /* Labels below slider */
    .seek-scale { display: flex; justify-content: space-between; margin-top: 15px; padding: 0 10px; font-weight: 700; opacity: 0.8; font-size: 1.2rem; }

    /* Dynamic result display */
    .seek-result {
        margin-top: 40px;
        background: rgba(255,255,255,0.15);
        padding: 20px 40px;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,0.3);
        text-align: center;
        animation: fadeIn 0.3s ease;
    }
    .result-number { font-size: 3rem; font-weight: 800; display: block; line-height: 1; margin-bottom: 8px; }
    .result-label { font-size: 1.5rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: #ffeb3b; }


    /* --- BOTTOM BAR --- */
    .bottom-bar {
        position: relative; z-index: 10; width: 100%;
        padding: 16px 24px 32px 24px;
        display: flex; justify-content: space-between; align-items: center;
        background: linear-gradient(to top, rgba(0,0,0,0.1), transparent);
    }
    .left-controls { display: flex; align-items: center; gap: 12px; }
    .circle-btn {
        width: 48px; height: 48px; border-radius: 50%; border: none;
        background: rgba(0, 0, 0, 0.2); display: flex; align-items: center; justify-content: center;
        cursor: pointer; color: #fff; transition: transform 0.1s; backdrop-filter: blur(4px);
    }
    .circle-btn:active { transform: scale(0.95); background: rgba(0, 0, 0, 0.4); }
    .start-btn {
        border-radius: 999px; border: none; padding: 0 24px; height: 48px;
        background: #fff; color: #1f73ff; font-weight: 700; font-size: 15px;
        cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: transform 0.1s;
    }
    .thumb-btn {
        width: 48px; height: 48px; border-radius: 50%; border: none;
        background: rgba(0, 0, 0, 0.2); display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 20px; color: #fff; backdrop-filter: blur(4px);
    }

    /* --- MOBILE OVERRIDES --- */
    @media (max-width: 600px) {
        .logo { display: none; }
        .join-pill { margin: 0 auto; font-size: 12px; padding: 4px 4px 4px 12px; }
        .join-text span:first-child { display: none; }
        .bottom-bar { padding: 12px 16px 24px 16px; }
        .circle-btn, .thumb-btn, .start-btn { height: 42px; width: 42px; }
        .start-btn { width: auto; font-size: 14px; }

        /* Stack MCQ vertical on mobile */
        .mcq-grid { grid-template-columns: 1fr; gap: 12px; }
        /* Make visual option images taller on mobile stack */
        .opt-img-cont { height: 180px; }
        .mcq-option.text-only { padding: 18px 12px; font-size: 1.1rem; }
    }
    /* Small tablet/Large phone adjustment for grid */
    @media (min-width: 601px) and (max-width: 900px) {
        .opt-img-cont { height: 110px; } /* Slightly shorter images on medium screens */
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="screen">
    <div class="top-bar">
      <div class="join-pill">
        <span class="join-text">Join at </span>
        <span class="code">RS3161631</span>
      </div>
      <div class="logo">RoznaHub</div>
    </div>

    <div class="content" id="post_list"></div>

    <div class="bottom-bar">
      <div class="left-controls">
        <button class="circle-btn" onclick="prevSlide()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button class="circle-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2v1"/><path d="M12 15a5 5 0 0 1-5-5c0-3 4-5 5-9 1-4 5-2 5 9a5 5 0 0 1-5 5z"/></svg>
        </button>
        <button class="start-btn" onclick="nextSlide()" id="action-btn">Start Quiz</button>
      </div>
      <button class="thumb-btn">👍</button>
    </div>
  </div>

  <script>
    const slides = [
        {
            type: 'intro',
            title: 'Visual Knowledge Quiz',
            subtitle: 'Get ready...',
            count: 14
        },
        // --- NEW POLL SLIDE ADDED HERE ---
        {
            type: 'poll',
            title: 'How do you usually learn?',
            options: [
                { text: 'Watching Videos', percent: 55 },
                { text: 'Reading Docs', percent: 20 },
                { text: 'Building Projects', percent: 25 }
            ]
        },
        {
            type: 'seek',
            title: 'Rate your confidence in JS',
            min: 1,
            max: 5,
            labels: {
                1: 'Total Beginner',
                2: 'Learning',
                3: 'Okay',
                4: 'Good',
                5: 'Ninja'
            }
        },
        {
            type: 'mcq',
            title: 'Which one is a Red Delicious apple?',
            imgSrc: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Paris_Night.jpg/640px-Paris_Night.jpg',
            options: [
                { img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Paris_Night.jpg/640px-Paris_Night.jpg', text: 'Pink Lady' },
                { img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Paris_Night.jpg/640px-Paris_Night.jpg', text: 'Fuji' },
                { img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Paris_Night.jpg/640px-Paris_Night.jpg', text: 'Red Delicious' },
                { img: 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Paris_Night.jpg/640px-Paris_Night.jpg', text: 'Granny Smith' }
            ],
            answer: 2
        },
        {
            type: 'mcq',
            title: 'Which is NOT a coding language?',
            options: ['Python', 'Cobra', 'Java', 'C++'],
            answer: 1
        },
        {
            type: 'image',
            title: 'Identify this planet',
            imgSrc: 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Jupiter_New_Horizons.jpg/600px-Jupiter_New_Horizons.jpg',
            text: 'It is the largest planet in our solar system.'
        },
    ];

    let currentIndex = 0;
    const container = document.getElementById('post_list');
    const actionBtn = document.getElementById('action-btn');
    let currentSeekLabels = {}; // Store labels for seeker

    function renderSlide(index) {
        const slide = slides[index];
        let htmlContent = '';

        if (slide.type === 'intro') {
            htmlContent = `
                <div class="content-card">
                    <h1 class="question-title">${slide.title}</h1>
                    <div class="waiting-text" style="opacity:0.9;">${slide.subtitle}</div>
                    <div class="player-count">👤 ${slide.count} Joined</div>
                </div>`;
            actionBtn.innerText = "Start";
        }
        else if (slide.type === 'poll') {
            // -- LOGIC FOR POLL SLIDE --
            let pollOpts = '';
            slide.options.forEach((opt, i) => {
                pollOpts += `
                    <div class="poll-btn" onclick="animatePoll(this)">
                        <div class="poll-fill" data-percent="${opt.percent}"></div>
                        <span class="poll-content">${opt.text}</span>
                        <span class="poll-percent">${opt.percent}%</span>
                    </div>
                `;
            });

            htmlContent = `
                <div class="content-card" style="width:100%">
                    <h2 class="question-title">${slide.title}</h2>
                    <div class="poll-wrapper" id="poll-box">
                        ${pollOpts}
                    </div>
                </div>
            `;
            actionBtn.innerText = "Next";
        }
        else if (slide.type === 'seek') {
            currentSeekLabels = slide.labels;
            const defaultVal = 3;
            htmlContent = `
                <div class="content-card" style="width:100%">
                    <h2 class="question-title" style="margin-bottom: 40px;">${slide.title}</h2>
                    <div class="seek-wrapper">
                        <input type="range" min="${slide.min}" max="${slide.max}" value="${defaultVal}" class="seek-slider" oninput="updateSeekUI(this.value)">
                        <div class="seek-scale">
                            <span>${slide.min}</span>
                            <span>${slide.max}</span>
                        </div>
                    </div>
                    <div class="seek-result">
                        <span class="result-number" id="seek-num">${defaultVal}</span>
                        <span class="result-label" id="seek-text">${slide.labels[defaultVal]}</span>
                    </div>
                </div>
            `;
            actionBtn.innerText = "Submit";
        }
        else if (slide.type === 'mcq') {
            let mainImgHtml = '';
            if (slide.imgSrc) {
                mainImgHtml = `<img src="${slide.imgSrc}" class="mcq-main-img" alt="Question Image">`;
            }

            let optionsHtml = '<div class="mcq-grid">';
            slide.options.forEach((opt, i) => {
                let buttonContent = '';
                let extraClass = 'text-only';
                if (typeof opt === 'object' && opt.img) {
                    extraClass = 'visual-opt';
                    buttonContent = `
                        <div class="opt-img-cont"><img src="${opt.img}" alt="Option ${i+1}"></div>
                        <span class="opt-text">${opt.text}</span>
                    `;
                } else {
                    buttonContent = opt;
                }
                optionsHtml += `<button class="mcq-option opt-${i} ${extraClass}" onclick="selectOption(this)">${buttonContent}</button>`;
            });
            optionsHtml += '</div>';

            htmlContent = `
                <div class="content-card" style="width:100%">
                    <h2 class="question-title" style="font-size: clamp(1.2rem, 3vw, 2.2rem);">${slide.title}</h2>
                    ${mainImgHtml}
                    ${optionsHtml}
                </div>
            `;
            actionBtn.innerText = "Next";
        }
        else if (slide.type === 'image') {
            htmlContent = `
                <div class="content-card">
                    <h2 class="question-title">${slide.title}</h2>
                    <img src="${slide.imgSrc}" class="content-img" alt="Quiz Image">
                    <div class="content-text">${slide.text}</div>
                </div>`;
            actionBtn.innerText = "Next";
        }
        else if (slide.type === 'text') {
            htmlContent = `
                <div class="content-card">
                    <h1 class="question-title">${slide.title}</h1>
                    <div class="content-text">${slide.text}</div>
                    <div style="margin-top: 15px; opacity: 0.7;">${slide.subtext}</div>
                </div>`;
            actionBtn.innerText = "Next";
        }
        else if (slide.type === 'video') {
            htmlContent = `
                <div class="content-card">
                    <h2 class="question-title" style="margin-bottom: 15px;">${slide.title}</h2>
                    <div class="video-wrapper">
                        <iframe class="youtube_player" src="${slide.videoUrl}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>`;
            actionBtn.innerText = "Finish";
        }

        container.innerHTML = htmlContent;
    }

    // --- NEW FUNCTION TO ANIMATE POLL RESULTS ---
    function animatePoll(selectedBtn) {
        const wrapper = document.getElementById('poll-box');

        // Prevent re-voting
        if(wrapper.classList.contains('revealed')) return;

        wrapper.classList.add('revealed');
        selectedBtn.classList.add('user-selected');

        // Animate all bars in the list
        const allFills = wrapper.querySelectorAll('.poll-fill');
        allFills.forEach(fill => {
            const pct = fill.getAttribute('data-percent');
            fill.style.width = pct + '%';
        });
    }

    function updateSeekUI(val) {
        document.getElementById('seek-num').innerText = val;
        const labelText = currentSeekLabels[val] || '';
        document.getElementById('seek-text').innerText = labelText;
    }

    function selectOption(btn) {
        const allOptions = document.querySelectorAll('.mcq-option');
        allOptions.forEach(opt => opt.classList.remove('selected'));
        btn.classList.add('selected');
    }

    function nextSlide() {
        if (currentIndex < slides.length - 1) {
            currentIndex++;
            renderSlide(currentIndex);
        } else {
            currentIndex = 0;
            renderSlide(currentIndex);
        }
    }

    function prevSlide() {
        if (currentIndex > 0) {
            currentIndex--;
            renderSlide(currentIndex);
        }
    }

    renderSlide(currentIndex);
  </script>
</body>
</html>