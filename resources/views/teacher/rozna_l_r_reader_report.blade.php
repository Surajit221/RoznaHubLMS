{{-- Check this Teacher's View for Reader Report. I think you need to use AI to analyze the data. --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RoznaHub Teacher Analytics</title>
    <style>
        :root {
            --roznaBlue: #203964;
            --roznaTeal: #008080;
            --roznaCoral: #FF5443;
            --roznaPurple: #66428A;
            --roznaOrange: #F5772D;
            --roznaYellow: #FFC300;
            --bg: #eef3f9;
            --card: #ffffff;
            --text: #243042;
            --muted: #667085;
            --line: #d9e2ef;
            --success: #0f9d58;
            --shadow: 0 18px 44px rgba(32, 57, 100, .12);
            --radius: 24px;
        }

        * {
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth
        }

        body {
            margin: 0;
            font-family: Inter, Segoe UI, Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(255, 195, 0, .12), transparent 22%),
                radial-gradient(circle at top right, rgba(0, 128, 128, .10), transparent 22%),
                linear-gradient(180deg, #f9fbff 0%, var(--bg) 100%);
        }

        button,
        select,
        input {
            font: inherit
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(32, 57, 100, .08)
        }

        .brand {
            background: linear-gradient(135deg, var(--roznaBlue), #2a4a7f);
            color: #fff;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px
        }

        .brand-left {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand-mark {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            background: var(--roznaYellow);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, .10)
        }

        .brand h1 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800
        }

        .brand p {
            margin: 0;
            opacity: .92;
            font-size: .96rem
        }

        .toolbar {
            padding: 14px 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between
        }

        .toolbar-left,
        .toolbar-right {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center
        }

        .select,
        .search {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--text);
            border-radius: 14px;
            padding: 11px 14px;
            min-width: 180px;
            box-shadow: 0 8px 18px rgba(32, 57, 100, .05);
        }

        .reader-shell {
            max-width: 1440px;
            margin: 24px auto 40px;
            padding: 0 18px
        }

        .hero {
            background: linear-gradient(135deg, var(--roznaBlue), var(--roznaTeal));
            color: #fff;
            border-radius: 28px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .hero:before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 20%, rgba(255, 195, 0, .25), transparent 20%), radial-gradient(circle at 80% 30%, rgba(255, 84, 67, .18), transparent 16%)
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 22px;
            align-items: center
        }

        .hero h2 {
            margin: 0 0 10px;
            font-size: 2.2rem
        }

        .hero p {
            margin: 0;
            line-height: 1.7;
            max-width: 760px
        }

        .hero-badges {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px
        }

        .badge {
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: .9rem
        }

        .hero-card {
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 20px;
            padding: 18px;
        }

        .hero-card h3 {
            margin: 0 0 8px;
            font-size: 1rem
        }

        .hero-card strong {
            font-size: 2rem;
            display: block;
            margin-bottom: 6px
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 22px
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 22px
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 18px;
            margin-top: 22px
        }

        .card {
            background: linear-gradient(180deg, #fff, #f9fbff);
            border: 1px solid rgba(32, 57, 100, .08);
            border-radius: 22px;
            box-shadow: 0 12px 26px rgba(32, 57, 100, .07);
            padding: 20px;
        }

        .card h3 {
            margin: 0 0 12px;
            color: var(--roznaBlue);
            font-size: 1.08rem
        }

        .stat h4 {
            margin: 0 0 8px;
            color: var(--muted);
            font-size: .92rem
        }

        .stat strong {
            font-size: 1.8rem;
            color: var(--roznaBlue)
        }

        .delta {
            display: inline-block;
            margin-top: 8px;
            border-radius: 999px;
            padding: 6px 10px;
            font-weight: 700;
            font-size: .84rem
        }

        .delta.good {
            background: #e8fbef;
            color: var(--success)
        }

        .delta.warn {
            background: #fff3e8;
            color: var(--roznaOrange)
        }

        .delta.info {
            background: #eef3ff;
            color: var(--roznaPurple)
        }

        .tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px
        }

        .tab-btn {
            border: 1px solid var(--line);
            background: #f4f7fc;
            color: var(--roznaBlue);
            border-radius: 999px;
            padding: 10px 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: none
        }

        .tab-btn.active {
            background: var(--roznaBlue);
            color: #fff;
            border-color: var(--roznaBlue)
        }

        .tab-panel {
            display: none;
            margin-top: 18px
        }

        .tab-panel.active {
            display: block
        }

        .student-head {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px
        }

        .student-card {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 14px;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #edf1f7
        }

        .student-card:last-child {
            border-bottom: 0
        }

        .avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--roznaBlue), var(--roznaPurple));
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800
        }

        .student-card h4 {
            margin: 0 0 4px;
            color: var(--roznaBlue)
        }

        .student-card p {
            margin: 0;
            color: var(--muted);
            font-size: .93rem
        }

        .pill {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 999px;
            font-size: .82rem;
            font-weight: 700
        }

        .pill.teal {
            background: #e8fbf7;
            color: var(--roznaTeal)
        }

        .pill.orange {
            background: #fff3e8;
            color: var(--roznaOrange)
        }

        .pill.purple {
            background: #f2edfb;
            color: var(--roznaPurple)
        }

        .pill.coral {
            background: #fff0f0;
            color: var(--roznaCoral)
        }

        .chart-block {
            margin-top: 16px
        }

        .bar-row {
            display: grid;
            grid-template-columns: 150px 1fr 52px;
            gap: 12px;
            align-items: center;
            margin-bottom: 12px
        }

        .bar-label {
            font-weight: 700;
            color: var(--roznaBlue);
            font-size: .95rem
        }

        .bar-track {
            height: 14px;
            background: #edf2f8;
            border-radius: 999px;
            overflow: hidden
        }

        .bar-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--roznaTeal), var(--roznaOrange))
        }

        .bar-value {
            font-weight: 700;
            color: var(--muted);
            text-align: right
        }

        .mini-bars .bar-row {
            grid-template-columns: 120px 1fr 44px
        }

        .book-table {
            margin-top: 10px
        }

        .book-row {
            display: grid;
            grid-template-columns: 1.4fr .8fr .8fr .9fr .9fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #edf1f7;
            align-items: center
        }

        .book-row.header {
            font-weight: 800;
            color: var(--roznaBlue);
            border-bottom: 2px solid #dfe7f3;
            padding-top: 0
        }

        .book-row:last-child {
            border-bottom: 0
        }

        .spark-wrap {
            display: flex;
            gap: 4px;
            align-items: flex-end;
            height: 64px;
            margin-top: 12px
        }

        .spark {
            flex: 1;
            border-radius: 8px 8px 3px 3px;
            background: linear-gradient(180deg, var(--roznaYellow), var(--roznaOrange));
            min-height: 12px;
            opacity: .92
        }

        .course-insight {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #edf1f7
        }

        .course-insight:last-child {
            border-bottom: 0
        }

        .course-insight h4 {
            margin: 0 0 4px;
            color: var(--roznaBlue)
        }

        .course-insight p {
            margin: 0;
            color: var(--muted);
            font-size: .94rem;
            line-height: 1.5
        }

        .highlight-box {
            border-left: 6px solid var(--roznaYellow);
            padding: 16px 18px;
            background: #fffdf5;
            border-radius: 16px;
            margin-top: 18px
        }

        .highlight-box h4 {
            margin: 0 0 6px;
            color: var(--roznaBlue)
        }

        .highlight-box p {
            margin: 0;
            color: #334155;
            line-height: 1.6
        }

        .activity-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px
        }

        .activity-chip {
            background: #f4f7fc;
            border: 1px solid #e2e8f2;
            color: var(--roznaBlue);
            padding: 8px 10px;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 700
        }

        .footer-note {
            margin-top: 18px;
            color: var(--muted);
            font-size: .92rem
        }

        @media (max-width:1100px) {
            .grid-4 {
                grid-template-columns: repeat(2, 1fr)
            }

            .grid-3,
            .grid-2,
            .hero-grid {
                grid-template-columns: 1fr
            }

            .book-row {
                grid-template-columns: 1.2fr .7fr .7fr .8fr .8fr
            }
        }

        @media (max-width:760px) {
            .brand {
                padding: 14px 16px;
                flex-direction: column;
                align-items: flex-start
            }

            .toolbar {
                padding: 12px
            }

            .reader-shell {
                padding: 0 10px;
                margin: 14px auto 28px
            }

            .hero {
                padding: 20px;
                border-radius: 22px
            }

            .hero h2 {
                font-size: 1.8rem
            }

            .grid-4,
            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr;
                gap: 14px
            }

            .card {
                padding: 16px;
                border-radius: 18px
            }

            .student-card {
                grid-template-columns: auto 1fr;
                grid-template-areas: "avatar main" "meta meta"
            }

            .student-card .avatar {
                grid-area: avatar
            }

            .student-main {
                grid-area: main
            }

            .student-meta {
                grid-area: meta
            }

            .bar-row,
            .mini-bars .bar-row {
                grid-template-columns: 1fr;
                gap: 6px
            }

            .bar-value {
                text-align: left
            }

            .book-row,
            .book-row.header {
                grid-template-columns: 1fr;
                gap: 6px
            }

            .book-row.header {
                display: none
            }

            .book-row {
                background: #fbfdff;
                border: 1px solid #edf1f7;
                border-radius: 14px;
                padding: 12px;
                margin-bottom: 10px
            }

            .book-row>div::before {
                content: attr(data-label)": ";
                font-weight: 800;
                color: var(--roznaBlue)
            }
        }
    </style>
</head>

<body>
    <div class="topbar">
        <div class="brand">
            <div class="brand-left">
                <div class="brand-mark"></div>
                <div>
                    <h1>RoznaHub Teacher Analytics</h1>
                    <p>Course-level and student-level reading intelligence</p>
                </div>
            </div>
            <p>Interactive analytics dashboard</p>
        </div>
        <div class="toolbar">
            <div class="toolbar-left">
                <select id="courseSelect" class="select" onchange="loadDashboard()">
                    @foreach ($course as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                    <option value="fp_b1">Foundation Program B1</option>
                    <option value="fp_b2">Foundation Program B2</option>
                    <option value="ielts_prep">IELTS Prep</option>
                </select>
                <select id="studentSelect" class="select" onchange="setStudent(this.value)"></select>
            </div>
            <div class="toolbar-right">
                <input id="searchInput" class="search" placeholder="Search student or book"
                    oninput="renderDashboard()" />
            </div>
        </div>
    </div>

    <main class="reader-shell">
        <section class="hero">
            <div class="hero-grid">
                <div>
                    <div class="badge">Teacher view</div>
                    <h2 id="heroCourseTitle">Foundation Program B1</h2>
                    <p id="heroCourseSummary">Track who is reading, how long they read, which books they complete, and
                        what they do after reading. This dashboard helps teachers quickly spot strong engagement, low
                        participation, and students who may need support.</p>
                    <div class="hero-badges">
                        <div class="badge" id="heroStudents">24 students</div>
                        <div class="badge" id="heroBooks">8 active books</div>
                        <div class="badge" id="heroAfterReading">91% after-reading engagement</div>
                    </div>
                </div>
                <div class="hero-card">
                    <h3>Current focus student</h3>
                    <strong id="heroStudentName">Aisha Salim</strong>
                    <div id="heroStudentMeta">High engagement · Consistent reading behavior</div>
                    <div class="activity-chips" id="heroStudentChips"></div>
                </div>
            </div>
        </section>

        <section class="grid-4">
            <article class="card stat">
                <h4>Total reading time</h4>
                <strong id="totalReadTime">18h 40m</strong>
                <div class="delta good" id="deltaReadTime">↑ 12% this week</div>
            </article>
            <article class="card stat">
                <h4>Books completed</h4>
                <strong id="booksCompleted">63</strong>
                <div class="delta info" id="deltaBooks">Across all students</div>
            </article>
            <article class="card stat">
                <h4>After-reading participation</h4>
                <strong id="afterReadingRate">91%</strong>
                <div class="delta good" id="deltaAfter">Strong completion rate</div>
            </article>
            <article class="card stat">
                <h4>Average active students</h4>
                <strong id="activeStudents">20 / 24</strong>
                <div class="delta warn" id="deltaActive">4 need follow-up</div>
            </article>
        </section>

        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('overview', this)">Overview</button>
            <button class="tab-btn" onclick="showTab('books', this)">Books</button>
            <button class="tab-btn" onclick="showTab('students', this)">Students</button>
            <button class="tab-btn" onclick="showTab('afterreading', this)">After Reading</button>
        </div>

        <section id="overview" class="tab-panel active">
            <div class="grid-2">
                <article class="card">
                    <h3>Reading time by student</h3>
                    <div class="chart-block" id="readingTimeBars"></div>
                </article>
                <article class="card">
                    <h3>Course engagement pattern</h3>
                    <div id="courseEngagementInsights"></div>
                    <div class="highlight-box">
                        <h4>Teacher insight</h4>
                        <p id="teacherInsightText">Students are strongest in reading completion, but a few still skip
                            reflective work after finishing the book.</p>
                    </div>
                </article>
            </div>

            <div class="grid-3">
                <article class="card">
                    <h3>Activity engagement</h3>
                    <div class="mini-bars" id="activityBars"></div>
                </article>
                <article class="card">
                    <h3>Weekly reading pulse</h3>
                    <p style="margin:0;color:var(--muted)">A quick visual of reading activity across the last 7
                        sessions.</p>
                    <div class="spark-wrap" id="weeklySpark"></div>
                </article>
                <article class="card">
                    <h3>Most used after-reading actions</h3>
                    <div id="topActionsList"></div>
                </article>
            </div>
        </section>

        <section id="books" class="tab-panel">
            <article class="card">
                <h3>Book analytics by title</h3>
                <div class="book-table" id="bookTable"></div>
                <div class="footer-note">Each row shows how a book performs in reading time, completion, and
                    after-reading engagement.</div>
            </article>
        </section>

        <section id="students" class="tab-panel">
            <div class="grid-2">
                <article class="card">
                    <div class="student-head">
                        <div>
                            <h3 style="margin-bottom:4px">Student engagement list</h3>
                            <p style="margin:0;color:var(--muted)">Use the dropdown or click a student below to inspect
                                their patterns.</p>
                        </div>
                        <div class="pill teal" id="studentCountPill">24 students</div>
                    </div>
                    <div id="studentList"></div>
                </article>
                <article class="card">
                    <h3 id="studentDetailName">Aisha Salim</h3>
                    <p id="studentDetailMeta" style="margin:0;color:var(--muted)">Foundation Program B1 · Strong
                        reading engagement</p>
                    <div class="grid-3" style="margin-top:16px">
                        <div class="stat-card">
                            <h4>Read time</h4><strong id="studentReadTime">1h 58m</strong>
                        </div>
                        <div class="stat-card">
                            <h4>Books finished</h4><strong id="studentBooksFinished">4</strong>
                        </div>
                        <div class="stat-card">
                            <h4>After-reading</h4><strong id="studentAfterRate">100%</strong>
                        </div>
                    </div>
                    <div class="highlight-box">
                        <h4>Student pattern</h4>
                        <p id="studentPattern">This student reads consistently, completes vocabulary work, and submits
                            reflection logs on time.</p>
                    </div>
                    <div class="activity-chips" id="studentActions"></div>
                </article>
            </div>
        </section>

        <section id="afterreading" class="tab-panel">
            <div class="grid-2">
                <article class="card">
                    <h3>After-reading activity breakdown</h3>
                    <div class="mini-bars" id="afterReadingBars"></div>
                </article>
                <article class="card">
                    <h3>What students do after reading</h3>
                    <div id="afterReadingInsights"></div>
                </article>
            </div>

            <div class="grid-3">
                <article class="card">
                    <h3>Vocabulary game performance</h3>
                    <div id="vocabPerformance"></div>
                </article>
                <article class="card">
                    <h3>Summary writing completion</h3>
                    <div id="summaryPerformance"></div>
                </article>
                <article class="card">
                    <h3>Reflection log quality</h3>
                    <div id="reflectionPerformance"></div>
                </article>
            </div>
        </section>
    </main>

    <script>
        let dashboardData;

        function loadDashboard() {
            const courseKey = document.getElementById('courseSelect').value;
            fetch('/api/reader/reports', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: courseKey,
                        uid: {{ Auth::user()->uid }}
                    })
                })
                .then(response => response.json())
                .then(d => {
                    dashboardData = d;
                    console.log(dashboardData);
                    renderDashboard();
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
        loadDashboard();
        // const dashboardData = {
        //     fp_b1: {
        //         name: 'Foundation Program B1',
        //         summary: 'Track who is reading, how long they read, which books they complete, and what they do after reading. This group shows strong book completion with room to improve deeper reflection.',
        //         students_total: 24,
        //         active_students: 20,
        //         total_read_time: '18h 40m',
        //         books_completed: 63,
        //         after_reading_rate: '91%',
        //         deltas: {
        //             read_time: '↑ 12% this week',
        //             books: 'Across all students',
        //             after: 'Strong completion rate',
        //             active: '4 need follow-up'
        //         },
        //         weekly: [58, 72, 66, 84, 93, 78, 88],
        //         course_insights: [{
        //                 title: 'Reading completion',
        //                 text: 'Most students finish their assigned reader once they start it.'
        //             },
        //             {
        //                 title: 'Reflection habit',
        //                 text: 'Reflection logs drop slightly after students complete the book.'
        //             },
        //             {
        //                 title: 'Support need',
        //                 text: 'A small group reads but skips follow-up tasks, especially summaries.'
        //             }
        //         ],
        //         activities: [{
        //                 label: 'Audio use',
        //                 value: 82
        //             },
        //             {
        //                 label: 'Glossary clicks',
        //                 value: 76
        //             },
        //             {
        //                 label: 'Vocabulary game',
        //                 value: 88
        //             },
        //             {
        //                 label: 'Summary writing',
        //                 value: 64
        //             },
        //             {
        //                 label: 'Reflection log',
        //                 value: 71
        //             }
        //         ],
        //         after_actions: [{
        //                 title: 'Vocabulary game',
        //                 pct: '88%',
        //                 tone: 'teal'
        //             },
        //             {
        //                 title: 'Reflection log',
        //                 pct: '71%',
        //                 tone: 'purple'
        //             },
        //             {
        //                 title: 'Summary writing',
        //                 pct: '64%',
        //                 tone: 'orange'
        //             },
        //             {
        //                 title: 'Progress review',
        //                 pct: '59%',
        //                 tone: 'coral'
        //             }
        //         ],
        //         books: [{
        //                 title: 'Tuareg People',
        //                 readers: 21,
        //                 time: '4h 18m',
        //                 completion: '90%',
        //                 after: '86%'
        //             },
        //             {
        //                 title: 'Eid Celebration',
        //                 readers: 24,
        //                 time: '5h 02m',
        //                 completion: '96%',
        //                 after: '93%'
        //             },
        //             {
        //                 title: 'Tohax Bread',
        //                 readers: 19,
        //                 time: '3h 11m',
        //                 completion: '81%',
        //                 after: '68%'
        //             },
        //             {
        //                 title: 'Life in Oman',
        //                 readers: 17,
        //                 time: '2h 49m',
        //                 completion: '74%',
        //                 after: '62%'
        //             }
        //         ],
        //         students: [{
        //                 id: 'aisha',
        //                 name: 'Aisha Salim',
        //                 read_time: '1h 58m',
        //                 books: 4,
        //                 after: '100%',
        //                 profile: 'Strong reading engagement',
        //                 tags: ['Vocabulary game', 'Reflection log', 'Summary writing'],
        //                 reading_minutes: 118,
        //                 pattern: 'This student reads consistently, completes vocabulary work, and submits reflection logs on time.'
        //             },
        //             {
        //                 id: 'hamad',
        //                 name: 'Hamad Nasser',
        //                 read_time: '1h 24m',
        //                 books: 3,
        //                 after: '82%',
        //                 profile: 'Good reading pace',
        //                 tags: ['Vocabulary game', 'Glossary'],
        //                 reading_minutes: 84,
        //                 pattern: 'This student reads steadily but needs more support in summary writing.'
        //             },
        //             {
        //                 id: 'muna',
        //                 name: 'Muna Saif',
        //                 read_time: '1h 42m',
        //                 books: 4,
        //                 after: '93%',
        //                 profile: 'High reflection quality',
        //                 tags: ['Reflection log', 'Audio', 'Glossary'],
        //                 reading_minutes: 102,
        //                 pattern: 'This student uses the glossary often and writes thoughtful reflections.'
        //             },
        //             {
        //                 id: 'salim',
        //                 name: 'Salim Rashid',
        //                 read_time: '42m',
        //                 books: 1,
        //                 after: '36%',
        //                 profile: 'Needs follow-up',
        //                 tags: ['Audio'],
        //                 reading_minutes: 42,
        //                 pattern: 'This student starts readings but rarely completes after-reading tasks.'
        //             }
        //         ],
        //         after_reading: {
        //             breakdown: [{
        //                     label: 'Started any activity',
        //                     value: 91
        //                 },
        //                 {
        //                     label: 'Finished vocab game',
        //                     value: 88
        //                 },
        //                 {
        //                     label: 'Submitted summary',
        //                     value: 64
        //                 },
        //                 {
        //                     label: 'Saved reflection log',
        //                     value: 71
        //                 },
        //                 {
        //                     label: 'Viewed progress page',
        //                     value: 59
        //                 }
        //             ],
        //             insights: [{
        //                     title: 'Vocabulary first',
        //                     text: 'Students usually begin with the vocabulary game before any other follow-up task.'
        //                 },
        //                 {
        //                     title: 'Writing gap',
        //                     text: 'Summary writing has the lowest completion, so it may need more scaffolding.'
        //                 },
        //                 {
        //                     title: 'Reflection strength',
        //                     text: 'Reflection logs are stronger when the book has clear cultural themes.'
        //                 }
        //             ],
        //             vocab: ['Average score: 7.1 / 8', 'Most missed item: Tifinagh', 'Hint use: 34%'],
        //             summary: ['Completion: 64%', 'Average length: 118 words', 'Strongest class: Section B1-2'],
        //             reflection: ['Completion: 71%', 'Average quality: Good', 'Peer reading of logs: 52%']
        //         }
        //     },
        //     fp_b2: {
        //         name: 'Foundation Program B2',
        //         summary: 'This course shows stronger analytical reading and longer reading times. Students engage more deeply with summaries and reflection compared with lower levels.',
        //         students_total: 18,
        //         active_students: 17,
        //         total_read_time: '16h 05m',
        //         books_completed: 52,
        //         after_reading_rate: '95%',
        //         deltas: {
        //             read_time: '↑ 9% this week',
        //             books: 'Higher depth of reading',
        //             after: 'Excellent follow-through',
        //             active: '1 needs follow-up'
        //         },
        //         weekly: [62, 68, 74, 79, 88, 91, 86],
        //         course_insights: [{
        //                 title: 'Longer reading time',
        //                 text: 'Students spend more time per book and revisit glossary items less often.'
        //             },
        //             {
        //                 title: 'Better writing response',
        //                 text: 'Summary completion is significantly stronger than in B1.'
        //             },
        //             {
        //                 title: 'Reflection depth',
        //                 text: 'Logs show more interpretation and comparison, not only description.'
        //             }
        //         ],
        //         activities: [{
        //                 label: 'Audio use',
        //                 value: 61
        //             },
        //             {
        //                 label: 'Glossary clicks',
        //                 value: 58
        //             },
        //             {
        //                 label: 'Vocabulary game',
        //                 value: 79
        //             },
        //             {
        //                 label: 'Summary writing',
        //                 value: 86
        //             },
        //             {
        //                 label: 'Reflection log',
        //                 value: 89
        //             }
        //         ],
        //         after_actions: [{
        //                 title: 'Reflection log',
        //                 pct: '89%',
        //                 tone: 'purple'
        //             },
        //             {
        //                 title: 'Summary writing',
        //                 pct: '86%',
        //                 tone: 'orange'
        //             },
        //             {
        //                 title: 'Vocabulary game',
        //                 pct: '79%',
        //                 tone: 'teal'
        //             },
        //             {
        //                 title: 'Progress review',
        //                 pct: '63%',
        //                 tone: 'coral'
        //             }
        //         ],
        //         books: [{
        //                 title: 'Tuareg People',
        //                 readers: 17,
        //                 time: '4h 56m',
        //                 completion: '94%',
        //                 after: '92%'
        //             },
        //             {
        //                 title: 'Eid Celebration',
        //                 readers: 18,
        //                 time: '5h 20m',
        //                 completion: '100%',
        //                 after: '96%'
        //             },
        //             {
        //                 title: 'Water in the Desert',
        //                 readers: 16,
        //                 time: '3h 40m',
        //                 completion: '88%',
        //                 after: '89%'
        //             },
        //             {
        //                 title: 'Cultural Markets',
        //                 readers: 14,
        //                 time: '2h 50m',
        //                 completion: '81%',
        //                 after: '78%'
        //             }
        //         ],
        //         students: [{
        //                 id: 'nour',
        //                 name: 'Nour Ali',
        //                 read_time: '2h 10m',
        //                 books: 4,
        //                 after: '100%',
        //                 profile: 'Excellent analytical reading',
        //                 tags: ['Summary writing', 'Reflection log', 'Progress review'],
        //                 reading_minutes: 130,
        //                 pattern: 'This student completes all post-reading work and produces strong summaries.'
        //             },
        //             {
        //                 id: 'yasir',
        //                 name: 'Yasir Ahmed',
        //                 read_time: '1h 48m',
        //                 books: 3,
        //                 after: '89%',
        //                 profile: 'Strong engagement',
        //                 tags: ['Reflection log', 'Vocabulary game'],
        //                 reading_minutes: 108,
        //                 pattern: 'This student reads carefully and reflects well, but sometimes delays summary submission.'
        //             },
        //             {
        //                 id: 'amira',
        //                 name: 'Amira Khalid',
        //                 read_time: '1h 56m',
        //                 books: 4,
        //                 after: '94%',
        //                 profile: 'Consistent performer',
        //                 tags: ['Summary writing', 'Glossary'],
        //                 reading_minutes: 116,
        //                 pattern: 'This student balances reading, glossary use, and written response effectively.'
        //             },
        //             {
        //                 id: 'faisal',
        //                 name: 'Faisal Omar',
        //                 read_time: '54m',
        //                 books: 1,
        //                 after: '41%',
        //                 profile: 'Needs encouragement',
        //                 tags: ['Audio'],
        //                 reading_minutes: 54,
        //                 pattern: 'This student starts readings but exits before completing the after-reading section.'
        //             }
        //         ],
        //         after_reading: {
        //             breakdown: [{
        //                     label: 'Started any activity',
        //                     value: 95
        //                 },
        //                 {
        //                     label: 'Finished vocab game',
        //                     value: 79
        //                 },
        //                 {
        //                     label: 'Submitted summary',
        //                     value: 86
        //                 },
        //                 {
        //                     label: 'Saved reflection log',
        //                     value: 89
        //                 },
        //                 {
        //                     label: 'Viewed progress page',
        //                     value: 63
        //                 }
        //             ],
        //             insights: [{
        //                     title: 'Writing-led response',
        //                     text: 'B2 students are more willing to write after reading than replay vocabulary tasks.'
        //                 },
        //                 {
        //                     title: 'Reflection culture',
        //                     text: 'Students regularly compare the text with their own experiences.'
        //                 },
        //                 {
        //                     title: 'Selective glossary use',
        //                     text: 'Glossary clicks are fewer, suggesting stronger vocabulary independence.'
        //                 }
        //             ],
        //             vocab: ['Average score: 6.6 / 8', 'Most missed item: resilience', 'Hint use: 19%'],
        //             summary: ['Completion: 86%', 'Average length: 143 words', 'Strongest class: Section B2-1'],
        //             reflection: ['Completion: 89%', 'Average quality: Very good', 'Peer reading of logs: 67%']
        //         }
        //     },
        //     ielts_prep: {
        //         name: 'IELTS Prep',
        //         summary: 'This course mixes reading for fluency with strategic follow-up tasks. Students read shorter texts but use after-reading tools for review and language noticing.',
        //         students_total: 15,
        //         active_students: 13,
        //         total_read_time: '11h 30m',
        //         books_completed: 37,
        //         after_reading_rate: '84%',
        //         deltas: {
        //             read_time: '↑ 6% this week',
        //             books: 'Shorter texts, faster cycles',
        //             after: 'Moderate completion',
        //             active: '2 need follow-up'
        //         },
        //         weekly: [45, 52, 61, 64, 58, 70, 66],
        //         course_insights: [{
        //                 title: 'Fast book cycles',
        //                 text: 'Students finish books faster but do not always complete the reflective tasks.'
        //             },
        //             {
        //                 title: 'Vocabulary support',
        //                 text: 'The vocabulary game is the main retention tool for this course.'
        //             },
        //             {
        //                 title: 'Selective writing',
        //                 text: 'Students write when they feel the task helps with IELTS preparation directly.'
        //             }
        //         ],
        //         activities: [{
        //                 label: 'Audio use',
        //                 value: 69
        //             },
        //             {
        //                 label: 'Glossary clicks',
        //                 value: 72
        //             },
        //             {
        //                 label: 'Vocabulary game',
        //                 value: 85
        //             },
        //             {
        //                 label: 'Summary writing',
        //                 value: 51
        //             },
        //             {
        //                 label: 'Reflection log',
        //                 value: 57
        //             }
        //         ],
        //         after_actions: [{
        //                 title: 'Vocabulary game',
        //                 pct: '85%',
        //                 tone: 'teal'
        //             },
        //             {
        //                 title: 'Glossary review',
        //                 pct: '72%',
        //                 tone: 'purple'
        //             },
        //             {
        //                 title: 'Reflection log',
        //                 pct: '57%',
        //                 tone: 'coral'
        //             },
        //             {
        //                 title: 'Summary writing',
        //                 pct: '51%',
        //                 tone: 'orange'
        //             }
        //         ],
        //         books: [{
        //                 title: 'Eid Celebration',
        //                 readers: 15,
        //                 time: '3h 50m',
        //                 completion: '93%',
        //                 after: '84%'
        //             },
        //             {
        //                 title: 'Tuareg People',
        //                 readers: 12,
        //                 time: '2h 48m',
        //                 completion: '80%',
        //                 after: '76%'
        //             },
        //             {
        //                 title: 'Oman and Tourism',
        //                 readers: 13,
        //                 time: '2h 20m',
        //                 completion: '86%',
        //                 after: '72%'
        //             },
        //             {
        //                 title: 'Food Traditions',
        //                 readers: 10,
        //                 time: '1h 55m',
        //                 completion: '71%',
        //                 after: '58%'
        //             }
        //         ],
        //         students: [{
        //                 id: 'layla',
        //                 name: 'Layla Hassan',
        //                 read_time: '1h 26m',
        //                 books: 3,
        //                 after: '92%',
        //                 profile: 'High vocab engagement',
        //                 tags: ['Vocabulary game', 'Glossary', 'Audio'],
        //                 reading_minutes: 86,
        //                 pattern: 'This student uses support tools actively and returns to the book after vocabulary practice.'
        //             },
        //             {
        //                 id: 'omar',
        //                 name: 'Omar Sultan',
        //                 read_time: '1h 12m',
        //                 books: 2,
        //                 after: '61%',
        //                 profile: 'Quick reader',
        //                 tags: ['Audio', 'Vocabulary game'],
        //                 reading_minutes: 72,
        //                 pattern: 'This student reads quickly but often skips longer writing tasks.'
        //             },
        //             {
        //                 id: 'maryam',
        //                 name: 'Maryam Tariq',
        //                 read_time: '1h 03m',
        //                 books: 2,
        //                 after: '73%',
        //                 profile: 'Balanced participation',
        //                 tags: ['Glossary', 'Reflection log'],
        //                 reading_minutes: 63,
        //                 pattern: 'This student engages steadily, especially with cultural reflection.'
        //             },
        //             {
        //                 id: 'saeed',
        //                 name: 'Saeed Noor',
        //                 read_time: '34m',
        //                 books: 1,
        //                 after: '29%',
        //                 profile: 'Needs follow-up',
        //                 tags: ['Audio'],
        //                 reading_minutes: 34,
        //                 pattern: 'This student opens books but needs guidance to continue into after-reading tasks.'
        //             }
        //         ],
        //         after_reading: {
        //             breakdown: [{
        //                     label: 'Started any activity',
        //                     value: 84
        //                 },
        //                 {
        //                     label: 'Finished vocab game',
        //                     value: 85
        //                 },
        //                 {
        //                     label: 'Submitted summary',
        //                     value: 51
        //                 },
        //                 {
        //                     label: 'Saved reflection log',
        //                     value: 57
        //                 },
        //                 {
        //                     label: 'Viewed progress page',
        //                     value: 48
        //                 }
        //             ],
        //             insights: [{
        //                     title: 'Vocabulary-led behavior',
        //                     text: 'Students strongly prefer quick vocabulary practice after reading.'
        //                 },
        //                 {
        //                     title: 'Reflection resistance',
        //                     text: 'Longer reflective tasks have lower participation in this exam-focused course.'
        //                 },
        //                 {
        //                     title: 'Teacher opportunity',
        //                     text: 'A shorter guided summary prompt could increase written response completion.'
        //                 }
        //             ],
        //             vocab: ['Average score: 7.4 / 8', 'Most missed item: Tifinagh', 'Hint use: 27%'],
        //             summary: ['Completion: 51%', 'Average length: 96 words', 'Strongest class: IELTS-G2'],
        //             reflection: ['Completion: 57%', 'Average quality: Fair to good', 'Peer reading of logs: 43%']
        //         }
        //     }
        // };

        let currentTab = 'overview';

        function formatChips(tags) {
            return tags.map(t => `<span class="pill teal">${t}</span>`).join('');
        }

        function renderSelects() {
            const courseKey = document.getElementById('courseSelect').value;
            const course = dashboardData[courseKey];
            console.log(course.students);
            const studentSelect = document.getElementById('studentSelect');
            const search = document.getElementById('searchInput').value.trim().toLowerCase();
            const filteredStudents = course.students.filter(s => !search || s.name.toLowerCase().includes(search));
            studentSelect.innerHTML = filteredStudents.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
            if (!studentSelect.value && filteredStudents[0]) studentSelect.value = filteredStudents[0].id;
        }

        function renderHero(course, student) {
            document.getElementById('heroCourseTitle').textContent = course.name;
            document.getElementById('heroCourseSummary').textContent = course.summary;
            document.getElementById('heroStudents').textContent = `${course.students_total} students`;
            document.getElementById('heroBooks').textContent = `${course.books.length} active books`;
            document.getElementById('heroAfterReading').textContent =
                `${course.after_reading_rate} after-reading engagement`;
            document.getElementById('heroStudentName').textContent = student.name;
            document.getElementById('heroStudentMeta').textContent = student.pattern;
            document.getElementById('heroStudentChips').innerHTML = formatChips(student.tags);
        }

        function renderStats(course) {
            document.getElementById('totalReadTime').textContent = course.total_read_time;
            document.getElementById('booksCompleted').textContent = course.books_completed;
            document.getElementById('afterReadingRate').textContent = course.after_reading_rate;
            document.getElementById('activeStudents').textContent = `${course.active_students} / ${course.students_total}`;
            document.getElementById('deltaReadTime').textContent = course.deltas.read_time;
            document.getElementById('deltaBooks').textContent = course.deltas.books;
            document.getElementById('deltaAfter').textContent = course.deltas.after;
            document.getElementById('deltaActive').textContent = course.deltas.active;
        }

        function renderBars(targetId, rows) {
            document.getElementById(targetId).innerHTML = rows.map(r => `
    <div class="bar-row">
      <div class="bar-label">${r.label}</div>
      <div class="bar-track"><div class="bar-fill" style="width:${r.value}%"></div></div>
      <div class="bar-value">${r.value}%</div>
    </div>
  `).join('');
        }

        function renderWeeklySpark(values) {
            const max = Math.max(...values, 1);
            document.getElementById('weeklySpark').innerHTML = values.map(v =>
                `<div class="spark" style="height:${Math.max((v/max)*100,18)}%"></div>`).join('');
        }

        function renderCourseInsights(course) {
            const insights = course.course_insights || [];

            document.getElementById('courseEngagementInsights').innerHTML =
                insights.map(i => `
        <div class="course-insight">
            <div>
                <h4>${i.title || ''}</h4>
                <p>${i.text || ''}</p>
            </div>
            <div class="pill purple">Insight</div>
        </div>
    `).join('');

            // ✅ Safe access
            document.getElementById('teacherInsightText').textContent =
                insights[2]?.text || 'No insight available';
        }

        function renderTopActions(course) {
            document.getElementById('topActionsList').innerHTML = course.after_actions.map(a => `
    <div class="course-insight">
      <div>
        <h4>${a.title}</h4>
        <p>Student engagement with this action remains one of the strongest patterns in the course.</p>
      </div>
      <div class="pill ${a.tone}">${a.pct}</div>
    </div>
  `).join('');
        }

        function renderBookTable(course) {
            const rows = [`
    <div class="book-row header">
      <div>Book</div><div>Readers</div><div>Time</div><div>Completion</div><div>After Reading</div>
    </div>
  `].concat(course.books.map(b => `
    <div class="book-row">
      <div data-label="Book">${b.title}</div>
      <div data-label="Readers">${b.readers}</div>
      <div data-label="Time">${b.time}</div>
      <div data-label="Completion"><span class="pill teal">${b.completion}</span></div>
      <div data-label="After Reading"><span class="pill orange">${b.after}</span></div>
    </div>
  `));
            document.getElementById('bookTable').innerHTML = rows.join('');
        }
        // <div class="avatar">${s.name.split(' ').map(n=>n[0]).slice(0,2).join('')}</div>
        function renderStudentList(course) {
            const search = document.getElementById('searchInput').value.trim().toLowerCase();
            const list = course.students.filter(s => !search || s.name.toLowerCase().includes(search) || s.tags.join(' ')
                .toLowerCase().includes(search));
            document.getElementById('studentCountPill').textContent = `${list.length} students`;
            document.getElementById('studentList').innerHTML = list.map(s => `
    <div class="student-card" onclick="setStudent('${s.id}')" style="cursor:pointer">
      <div class="avatar"><img src="${s.profile}" width="100%"></div>

      <div class="student-main">
        <h4>${s.name}</h4>
        <p>${s.pattern}</p>
      </div>
      <div class="student-meta">
        <span class="pill teal">${s.read_time}</span>
      </div>
    </div>
  `).join('');
        }

        function renderStudentDetail(course, student) {
            document.getElementById('studentDetailName').textContent = student.name;
            document.getElementById('studentDetailMeta').textContent = `${course.name} · ${student.pattern}`;
            document.getElementById('studentReadTime').textContent = student.read_time;
            document.getElementById('studentBooksFinished').textContent = student.books;
            document.getElementById('studentAfterRate').textContent = student.after;
            document.getElementById('studentPattern').textContent = student.pattern;
            document.getElementById('studentActions').innerHTML = formatChips(student.tags);
        }

        function renderAfterReading(course) {
            renderBars('afterReadingBars', course.after_reading.breakdown);
            document.getElementById('afterReadingInsights').innerHTML = course.after_reading.insights.map(i => `
    <div class="course-insight">
      <div>
        <h4>${i.title}</h4>
        <p>${i.text}</p>
      </div>
      <div class="pill coral">Focus</div>
    </div>
  `).join('');
            document.getElementById('vocabPerformance').innerHTML = course.after_reading.vocab.map(v =>
                `<div class="course-insight"><div><p>${v}</p></div><div class="pill teal">Vocab</div></div>`).join('');
            document.getElementById('summaryPerformance').innerHTML = course.after_reading.summary.map(v =>
                `<div class="course-insight"><div><p>${v}</p></div><div class="pill orange">Summary</div></div>`).join(
                '');
            document.getElementById('reflectionPerformance').innerHTML = course.after_reading.reflection.map(v =>
                    `<div class="course-insight"><div><p>${v}</p></div><div class="pill purple">Reflection</div></div>`)
                .join('');
        }

        function setStudent(studentId) {
            document.getElementById('studentSelect').value = studentId;
            const courseKey = document.getElementById('courseSelect').value;
            const course = dashboardData[courseKey];
            const student = course.students.find(s => s.id === Number(studentId)) || course.students[0];
            renderStudentDetail(course, student);
            renderHero(course, student);
            //renderDashboard();
            showTab('students', document.querySelector('.tab-btn:nth-child(3)'));
        }

        function showTab(id, btn) {
            currentTab = id;
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            btn.classList.add('active');
        }

        function renderDashboard() {
            const courseKey = document.getElementById('courseSelect').value;
            const course = dashboardData[courseKey];
            renderSelects();
            const studentId = document.getElementById('studentSelect').value || course.students[0].id;
            const student = course.students.find(s => s.id === studentId) || course.students[0];

            renderHero(course, student);
            renderStats(course);
            renderCourseInsights(course);
            renderBars('activityBars', course.activities);
            renderWeeklySpark(course.weekly);
            renderTopActions(course);
            renderBookTable(course);
            renderStudentList(course);
            renderStudentDetail(course, student);
            renderAfterReading(course);

            const readingRows = course.students.map(s => ({
                label: s.name.split(' ')[0],
                value: Math.min(Math.round((s.reading_minutes / 130) * 100), 100)
            }));
            renderBars('readingTimeBars', readingRows);
        }

        renderDashboard();
    </script>
</body>

</html>
