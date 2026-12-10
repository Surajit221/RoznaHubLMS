<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RoznaHub Reader | Tuareg People</title>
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

        img {
            max-width: 100%;
            display: block
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(32, 57, 100, .08);
        }

        .brand {
            background: linear-gradient(135deg, var(--roznaBlue), #2a4a7f);
            color: #fff;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand-left {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--roznaYellow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #000;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .brand-mark:hover {
            transform: scale(1.1);
            background: #ffd54f;
        }

        .brand h1 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 800
        }

        .brand p {
            margin: 0;
            opacity: .9;
            font-size: .95rem
        }

        .toolbar {
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        button {
            border: 0;
            border-radius: 999px;
            padding: 11px 16px;
            color: #fff;
            cursor: pointer;
            font-weight: 700;
            transition: transform .16s ease, box-shadow .16s ease, opacity .16s ease;
            box-shadow: 0 10px 18px rgba(0, 0, 0, .08);
        }

        button:hover {
            transform: translateY(-1px)
        }

        button:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none
        }

        .btn-teal {
            background: var(--roznaTeal)
        }

        .btn-purple {
            background: var(--roznaPurple)
        }

        .btn-coral {
            background: var(--roznaCoral)
        }

        .btn-orange {
            background: var(--roznaOrange)
        }

        .btn-blue {
            background: var(--roznaBlue)
        }

        .progress-wrap {
            width: min(300px, 90vw);
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff7df;
            border: 1px solid rgba(255, 195, 0, .45);
            padding: 9px 12px;
            border-radius: 999px;
        }

        .progress-track {
            flex: 1;
            height: 9px;
            background: rgba(32, 57, 100, .10);
            border-radius: 999px;
            overflow: hidden
        }

        .progress-bar {
            height: 100%;
            width: 5%;
            background: linear-gradient(90deg, var(--roznaTeal), var(--roznaOrange));
            border-radius: 999px
        }

        .progress-text {
            font-size: .9rem;
            font-weight: 800;
            color: var(--roznaBlue);
            white-space: nowrap
        }

        .reader-shell {
            max-width: 1320px;
            margin: 28px auto 46px;
            padding: 0 18px
        }

        .page {
            display: none;
            background: var(--card);
            min-height: 820px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 36px;
            position: relative;
            overflow: hidden;
            animation: fade .30s ease;
        }

        .page.active {
            display: block
        }

        @keyframes fade {
            from {
                opacity: 0;
                transform: translateY(8px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .page-no {
            position: absolute;
            right: 22px;
            bottom: 18px;
            color: var(--muted);
            font-weight: 700
        }

        .hero {
            height: 310px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, var(--roznaBlue), var(--roznaTeal));
            color: #fff;
            display: grid;
            place-items: center;
            margin-bottom: 24px;
        }

        .hero:before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 18% 22%, rgba(255, 195, 0, .28), transparent 18%),
                radial-gradient(circle at 82% 28%, rgba(255, 84, 67, .18), transparent 16%),
                linear-gradient(135deg, rgba(255, 255, 255, .04), rgba(255, 255, 255, .01));
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 18px;
            max-width: 760px
        }

        .hero h2 {
            font-size: 3rem;
            margin: 0 0 8px
        }

        .hero p {
            margin: 0;
            font-size: 1.08rem;
            opacity: .95
        }

        .kicker {
            display: inline-block;
            background: rgba(255, 195, 0, .18);
            color: var(--roznaBlue);
            border: 1px solid rgba(255, 195, 0, .45);
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 800;
            font-size: .85rem;
            margin-bottom: 14px;
        }

        .story-title {
            margin: 0 0 14px;
            font-size: 2rem;
            color: var(--roznaBlue)
        }

        .single p,
        .story-text p,
        .activity-copy p {
            font-size: 1.08rem;
            line-height: 1.8;
            margin: 0 0 14px
        }

        .two-col {
            display: grid;
            grid-template-columns: 1.12fr .88fr;
            gap: 28px;
            align-items: start
        }

        .inline-art {
            float: right;
            width: 310px;
            margin: 6px 0 16px 24px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 24px rgba(32, 57, 100, .10);
            border: 1px solid rgba(32, 57, 100, .08);
            background: #fff
        }

        .clear {
            clear: both
        }

        .side-card,
        .info-box,
        .stat-card,
        .activity-card,
        .flash-wrap,
        .panel-box,
        .peer-card,
        .extension-shell {
            background: linear-gradient(180deg, #fff, #f9fbff);
            border: 1px solid rgba(32, 57, 100, .08);
            border-radius: 18px;
            box-shadow: 0 12px 26px rgba(32, 57, 100, .07);
        }

        .side-card {
            padding: 16px
        }

        .img-frame {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(32, 57, 100, .07);
            background: #f8fbff
        }

        .caption {
            margin-top: 8px;
            color: var(--muted);
            font-size: .94rem
        }

        .info-box {
            padding: 16px 18px;
            border-left: 6px solid var(--roznaYellow);
            margin-top: 18px
        }

        .info-box h4 {
            margin: 0 0 8px;
            color: var(--roznaBlue)
        }

        .info-box p {
            margin: 0;
            line-height: 1.65
        }

        .cards-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 18px
        }

        .mini-card {
            padding: 12px
        }

        .mini-card h4 {
            margin: 10px 0 6px;
            color: var(--roznaBlue)
        }

        .mini-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6
        }

        .tooltip {
            position: relative;
            color: var(--roznaPurple);
            font-weight: 700;
            border-bottom: 2px dotted var(--roznaPurple);
            cursor: help
        }

        .tooltip .tip {
            visibility: hidden;
            opacity: 0;
            transition: .18s ease;
            position: absolute;
            left: 50%;
            bottom: 135%;
            transform: translateX(-50%);
            background: var(--roznaBlue);
            color: #fff;
            padding: 8px 11px;
            border-radius: 10px;
            white-space: nowrap;
            font-size: .86rem;
            box-shadow: 0 12px 24px rgba(32, 57, 100, .20);
            z-index: 6
        }

        .tooltip:hover .tip {
            visibility: visible;
            opacity: 1
        }

        .extension-shell {
            margin-top: 26px;
            overflow: hidden
        }

        .extension-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 18px 22px;
            background: linear-gradient(135deg, rgba(32, 57, 100, .05), rgba(0, 128, 128, .04))
        }

        .extension-head h3 {
            margin: 0;
            color: var(--roznaBlue);
            font-size: 1.35rem
        }

        .extension-body {
            display: none;
            padding: 22px
        }

        .extension-shell.open .extension-body {
            display: block
        }

        .activity-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 4px
        }

        .activity-card {
            padding: 20px;
            cursor: pointer;
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease
        }

        .activity-card:hover {
            transform: translateY(-3px);
            border-color: rgba(0, 128, 128, .25);
            box-shadow: 0 16px 28px rgba(32, 57, 100, .11)
        }

        .activity-card.active {
            outline: 3px solid rgba(0, 128, 128, .18);
            border-color: rgba(0, 128, 128, .28)
        }

        .activity-card h4 {
            margin: 0 0 8px;
            color: var(--roznaBlue);
            font-size: 1.15rem
        }

        .activity-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6
        }

        .activity-icon {
            font-size: 1.7rem;
            margin-bottom: 10px
        }

        .activity-panel {
            display: none;
            margin-top: 22px
        }

        .activity-panel.active {
            display: block
        }

        .flash-layout {
            display: grid;
            grid-template-columns: 1fr .85fr;
            gap: 24px;
            align-items: start
        }

        .flash-wrap {
            padding: 18px
        }

        .flash-stage {
            perspective: 1400px;
            margin-top: 6px
        }

        .flashcard-3d {
            position: relative;
            min-height: 360px;
            transform-style: preserve-3d;
            transition: transform .8s cubic-bezier(.2, .8, .2, 1);
            cursor: pointer
        }

        .flashcard-3d.flipped {
            transform: rotateY(180deg)
        }

        .flash-face {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            border-radius: 22px;
            overflow: hidden;
            color: #fff;
            box-shadow: 0 18px 36px rgba(32, 57, 100, .16);
            display: flex;
            flex-direction: column;
            justify-content: space-between
        }

        .flash-front {
            background: linear-gradient(135deg, var(--roznaBlue), var(--roznaTeal))
        }

        .flash-back {
            background: linear-gradient(135deg, var(--roznaPurple), var(--roznaBlue));
            transform: rotateY(180deg)
        }

        .flash-top-art {
            height: 52%;
            position: relative;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            overflow: hidden;
            background: rgba(255, 255, 255, .06)
        }

        .flash-top-art img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .flash-top-art::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, .08), rgba(0, 0, 0, .18))
        }

        .flash-content {
            padding: 20px 22px 24px;
            position: relative;
            z-index: 2
        }

        .flash-label {
            display: inline-block;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .14);
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 800;
            font-size: .8rem;
            margin-bottom: 10px
        }

        .flash-face h3 {
            margin: 0 0 8px;
            font-size: 2rem
        }

        .flash-face p {
            margin: 0;
            line-height: 1.7;
            max-width: 460px
        }

        .flash-hint {
            margin-top: 12px;
            font-size: .9rem;
            opacity: .88
        }

        .flash-controls {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px
        }

        .small-btn {
            padding: 10px 14px;
            font-size: .95rem
        }

        .score-pill {
            display: inline-block;
            margin-top: 12px;
            background: #e9fbf7;
            color: var(--roznaTeal);
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 800
        }

        .score-pill.alt {
            background: #f4f7fc;
            color: var(--roznaBlue)
        }

        .input,
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border-radius: 14px;
            border: 1px solid var(--line);
            font: inherit;
            color: var(--text);
            background: #fff
        }

        textarea {
            min-height: 150px;
            resize: vertical
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px
        }

        .emoji-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 10px
        }

        .choice-btn {
            background: #f5f8fd;
            color: var(--roznaBlue);
            border: 1px solid var(--line);
            box-shadow: none
        }

        .choice-btn.active-like {
            background: #e8fbef;
            border-color: #b7e5c5;
            color: var(--success)
        }

        .choice-btn.active-dislike {
            background: #fff0f0;
            border-color: #ffc5c5;
            color: var(--roznaCoral)
        }

        .panel-box {
            padding: 18px
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 18px
        }

        .stat-card {
            padding: 18px
        }

        .stat-card h4 {
            margin: 0 0 8px;
            color: var(--muted);
            font-size: .92rem
        }

        .stat-card strong {
            font-size: 1.6rem;
            color: var(--roznaBlue)
        }

        .list-card {
            margin-top: 18px;
            padding: 18px
        }

        .log-item,
        .leader-item {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #edf1f7
        }

        .log-item:last-child,
        .leader-item:last-child {
            border-bottom: 0
        }

        .log-item small,
        .leader-item small {
            color: var(--muted)
        }

        .section-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px
        }

        .tab-btn {
            background: #f4f7fc;
            color: var(--roznaBlue);
            border: 1px solid var(--line);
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

        .peer-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-top: 18px
        }

        .peer-card {
            padding: 16px
        }

        .peer-card h4 {
            margin: 0 0 6px;
            color: var(--roznaBlue)
        }

        .peer-card p {
            margin: 0 0 8px;
            color: #334155;
            line-height: 1.6
        }

        .peer-card small {
            color: var(--muted)
        }

        .glossary-panel {
            position: fixed;
            top: 0;
            right: 0;
            width: 360px;
            max-width: 92vw;
            height: 100vh;
            background: rgba(255, 255, 255, .98);
            backdrop-filter: blur(14px);
            box-shadow: -18px 0 48px rgba(32, 57, 100, .16);
            border-left: 1px solid rgba(32, 57, 100, .08);
            transform: translateX(105%);
            transition: transform .26s ease;
            z-index: 130;
            padding: 22px;
            overflow-y: auto
        }

        .glossary-panel.open {
            transform: translateX(0)
        }

        .glossary-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px
        }

        .glossary-head h3 {
            margin: 0;
            color: var(--roznaBlue);
            font-size: 1.5rem
        }

        .glossary-grid {
            display: grid;
            gap: 12px;
            margin-top: 16px
        }

        .glossary-card {
            padding: 14px
        }

        .glossary-card h4 {
            margin: 0 0 6px;
            color: var(--roznaBlue)
        }

        .glossary-card p {
            margin: 0 0 10px;
            color: #334155;
            line-height: 1.55
        }

        .icon-btn {
            background: rgba(0, 128, 128, .1);
            color: var(--roznaTeal);
            border: 1px solid rgba(0, 128, 128, .2);
            box-shadow: none;
            padding: 8px 12px
        }

        .close-btn {
            background: rgba(255, 84, 67, .12);
            color: var(--roznaCoral);
            border: 1px solid rgba(255, 84, 67, .14);
            box-shadow: none
        }

        #hintIcon {
            display: none;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
            color: var(--roznaOrange);
            font-weight: 700
        }

        @media (max-width:980px) {

            .two-col,
            .flash-layout,
            .form-grid,
            .stats-grid,
            .cards-3,
            .activity-grid,
            .peer-grid {
                grid-template-columns: 1fr
            }

            .inline-art {
                float: none;
                width: 100%;
                margin: 0 0 16px
            }

            .page {
                padding: 24px;
                min-height: auto
            }

            .hero h2 {
                font-size: 2.35rem
            }

            .extension-head {
                flex-direction: column;
                align-items: flex-start
            }
        }

        @media (max-width:700px) {
            body {
                font-size: 15px
            }

            .brand {
                padding: 14px 16px;
                align-items: flex-start;
                flex-direction: column
            }

            .toolbar {
                padding: 10px 12px;
                gap: 8px
            }

            button {
                padding: 10px 14px;
                font-size: .92rem
            }

            .reader-shell {
                padding: 0 10px;
                margin: 14px auto 28px
            }

            .page {
                padding: 18px;
                border-radius: 18px
            }

            .hero {
                height: 220px;
                margin-bottom: 18px
            }

            .hero h2 {
                font-size: 2rem
            }

            .hero p {
                font-size: .98rem
            }

            .story-title {
                font-size: 1.55rem
            }

            .single p,
            .story-text p,
            .activity-copy p {
                font-size: 1rem;
                line-height: 1.72
            }

            .flashcard-3d {
                min-height: 320px
            }

            .flash-top-art {
                height: 46%
            }

            .flash-face h3 {
                font-size: 1.6rem
            }

            .progress-wrap {
                width: 100%
            }

            .page-no {
                position: static;
                margin-top: 12px;
                display: block;
                text-align: right
            }

            .cards-3,
            .activity-grid,
            .peer-grid,
            .stats-grid {
                gap: 12px
            }

            .section-tabs {
                gap: 8px
            }

            .tab-btn,
            .choice-btn {
                padding: 10px 12px
            }

            .glossary-panel {
                width: 100%;
                max-width: 100%
            }
        }

        @page {
            size: A3;
            margin: 18mm
        }

        @media print {

            .topbar,
            .glossary-panel,
            button {
                display: none !important
            }

            body {
                background: #fff
            }

            .reader-shell {
                max-width: none;
                margin: 0;
                padding: 0
            }

            .page {
                display: block !important;
                box-shadow: none;
                border-radius: 0;
                page-break-after: always;
                break-after: page;
                margin: 0;
                min-height: auto
            }

            .extension-body,
            .activity-panel {
                display: block !important
            }
        }
    </style>
    <style>
        .cover-page {
            height: 100vh;
            position: relative;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }

        .cover-container {
            position: relative;
            height: 100vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.5),
                    rgba(0, 0, 0, 0.7));
            backdrop-filter: blur(2px);
        }

        .cover-content {
            position: relative;
            text-align: center;
            color: #fff;
            max-width: 600px;
            padding: 20px;
        }

        .kicker {
            letter-spacing: 2px;
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 10px;
        }

        .book-title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .book-subtitle {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .book-meta {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 30px;
        }

        .start-btn {
            padding: 12px 25px;
            font-size: 16px;
            background: #ff9800;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            color: #fff;
            transition: 0.3s;
        }

        .start-btn:hover {
            background: #e68900;
            transform: scale(1.05);
        }
    </style>
    <style>
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }

        /* Popup */
        .overlay .popup {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            width: 360px;
            text-align: center;
            position: relative;
        }

        /* Textarea */
        .overlay textarea {
            width: 100%;
            height: 80px;
            margin-top: 10px;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        /* Buttons */
        .overlay .buttons {
            display: flex;
            margin-top: 15px;
        }

        .overlay button {
            flex: 1;
            margin: 5px;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .overlay .yes {
            background: #28a745;
            color: #fff;
        }

        .overlay .no {
            background: #dc3545;
            color: #fff;
        }

        /* Loader */
        .overlay .loader {
            display: none;
            margin-top: 15px;
        }

        .overlay .spinner {
            border: 4px solid #eee;
            border-top: 4px solid #007bff;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            margin: 10px auto;
            animation: spin 1s linear infinite;
        }

        .overlay .bar {
            height: 5px;
            background: #007bff;
            width: 0%;
            animation: load 2s linear forwards;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes load {
            100% {
                width: 100%;
            }
        }

        /* Error */
        .overlay .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }

        .overlay .success {
            color: green;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="topbar">
        <div class="brand">
            <div class="brand-left">
                <div class="brand-mark back-btn" id="back-btn" onclick="window.history.back()">

                </div>
                <div>
                    <h1>RoznaHub Cultural Reader</h1>
                    <p>{{ $reader->title }} · {{ $reader->level }} · <span id="word_count"></span></p>
                </div>
            </div>
            <p>Interactive graded reader</p>
        </div>
        <div class="toolbar">
            <button class="btn-teal" onclick="prevPage()">Previous</button>
            <button class="btn-teal" onclick="nextPage()">Next</button>
            <button class="btn-purple" onclick="readPage()">🔊 Audio</button>
            <button class="btn-coral" onclick="muteAudio()">🔇 Mute</button>
            <button class="btn-orange" onclick="toggleGlossary()">📘 Glossary</button>
            <div class="progress-wrap">
                <div class="progress-track">
                    <div id="progressBar" class="progress-bar"></div>
                </div>
                <div id="progressText" class="progress-text">Page 1 / 10</div>
            </div>
            @if (Auth::user()->uid == $lr->user_id)
                <button class="btn-blue" onclick="openPopup()">✏️ Regenarate
                    Book</button>
            @endif
            {{-- <button class="btn-orange" onclick="toggleGlossary()">✏️ Regenarate Book</button> --}}
        </div>
    </div>

    <main class="reader-shell">
        <section class="page active cover-page">

            <div class="cover-container"
                style="background-image: url('{{ $lr->cover ?? 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1600' }}')">

                <!-- BACKGROUND OVERLAY -->
                <div class="cover-overlay"></div>

                <!-- CONTENT -->
                <div class="cover-content">

                    <div class="kicker">RoznaHub Reader</div>

                    <h1 class="book-title">{{ $reader->title }}</h1>

                    <p class="book-subtitle">
                        A cultural reader about desert life, identity, travel, and tradition.
                    </p>

                    <div class="book-meta">
                        <span>Level: {{ $reader->level }}</span>
                        <span>•</span>
                        <span>Reading Time: {{ $readingTime }} mins</span>
                    </div>

                    <button class="start-btn" onclick="nextPage()">
                        Start Reading →
                    </button>

                </div>

            </div>

            <div class="page-no">1</div>

        </section>

        {{-- <section class="page">
            <div class="two-col">
                <div class="story-text">
                    <div class="kicker">Before you read</div>
                    <h3 class="story-title">Think first</h3>
                    <p>What do you know about people who live in the <span class="tooltip">desert<span class="tip">A
                                very dry area with little rain</span></span>?</p>
                    <p>How might climate, movement, and trade influence everyday life?</p>
                    <div class="info-box">
                        <h4>Reading focus</h4>
                        <p>Notice how environment shapes clothing, travel, language, and social values.</p>
                    </div>
                </div>
                <div class="side-card">
                    <div class="img-frame">
                        <svg viewBox="0 0 800 520" width="100%" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="skyA" x1="0" y1="0" x2="0"
                                    y2="1">
                                    <stop offset="0%" stop-color="#d9ecff" />
                                    <stop offset="100%" stop-color="#fff5dd" />
                                </linearGradient>
                            </defs>
                            <rect width="800" height="520" fill="url(#skyA)" />
                            <circle cx="620" cy="100" r="56" fill="#FFC300" opacity="0.95" />
                            <path d="M0 370 Q180 300 340 350 T800 360 L800 520 L0 520 Z" fill="#efc56d" />
                            <path d="M0 410 Q190 360 350 395 T800 400 L800 520 L0 520 Z" fill="#d7a85a"
                                opacity="0.9" />
                            <path d="M440 255 q40 -70 80 0 q-40 -12 -80 0z" fill="#203964" opacity="0.18" />
                        </svg>
                    </div>
                    <div class="caption">The Sahara landscape influences movement, shelter, and survival.</div>
                </div>
            </div>
            <div class="page-no">2</div>
        </section> --}}

        @php
            $count = 1;
            if (!function_exists('highlightWordss')) {
                function highlightWordss($text, $vocabList)
                {
                    foreach ($vocabList as $v) {
                        $word = preg_quote($v['word'], '/');
                        $pattern = "/\\b{$word}\\b/i";

                        $text = preg_replace_callback(
                            $pattern,
                            function ($matches) use ($v) {
                                return '<span class="tooltip">' .
                                    $matches[0] .
                                    '<span class="tip">' .
                                    $v['definition'] .
                                    '</span>' .
                                    '</span>';
                            },
                            $text,
                        );
                    }

                    return $text;
                }
            }

        @endphp
        @foreach ($reader->pages as $item)
            @php
                $text = highlightWordss($item->content, $reader->vocabularies);
            @endphp
            <section class="page">
                <div class="two-col">
                    <div class="story-text">
                        {{-- <div class="kicker">Reading</div> --}}
                        <h3 class="story-title">{{ $item->title }}</h3>
                        <p>{!! $text !!}
                        </p>
                    </div>
                    <div class="side-card">
                        <div class="img-frame">
                            <img src="{{ $item->image }}" class="mt-4 rounded-lg shadow-md w-full hidden"
                                alt="Page Image" loading="lazy">
                        </div>
                        <div class="caption">Careful knowledge of place can become a form of cultural strength.</div>
                    </div>
                </div>
                <div class="page-no">{{ ++$count }}</div>
            </section>
        @endforeach


        {{-- <section class="page">
            <div class="single">
                <div class="kicker">Reading</div>
                <h3 class="story-title">Camels, travel, and trade</h3>
                <div class="inline-art">
                    <div class="img-frame">
                        <svg viewBox="0 0 720 520" width="100%" xmlns="http://www.w3.org/2000/svg">
                            <rect width="720" height="520" fill="#f8fbff" />
                            <path d="M0 360 Q140 305 300 350 T720 360 L720 520 L0 520 Z" fill="#e7bc6e" />
                            <g fill="#203964" opacity="0.18">
                                <path d="M210 305 q22 -45 44 0 q14 -8 26 10 q20 0 20 18 h-112 q0 -18 22 -20z" />
                                <path d="M408 314 q18 -38 36 0 q12 -6 24 8 q20 0 20 16 h-100 q0 -16 20 -18z" />
                            </g>
                        </svg>
                    </div>
                </div>
                <p><span class="tooltip">Camels<span class="tip">Large desert animals used for
                            transport</span></span> have long been important in Tuareg life because they can carry goods
                    across great distances. Historically, the Tuareg guided caravans that moved salt, textiles, metal
                    goods, and other materials between regions. Trade required strong memory, social trust, and a
                    practical understanding of geography. Desert travel was never only about movement. It also created
                    contact between communities and helped spread ideas and products.</p>
                <div class="clear"></div>
            </div>
            <div class="page-no">5</div>
        </section>

        <section class="page">
            <div class="single">
                <div class="kicker">Reading</div>
                <h3 class="story-title">Clothing and identity</h3>
                <p>One of the best-known parts of Tuareg culture is the indigo cloth often worn by men. A face covering
                    called the <span class="tooltip">tagelmust<span class="tip">Traditional Tuareg face
                            veil</span></span> protects against sun, dust, and wind. Over time, the cloth may leave a
                    blue mark on the skin, which is one reason the Tuareg are sometimes called the “Blue People.”
                    Clothing here is not only decorative. It is also practical, symbolic, and connected to identity.</p>
            </div>
            <div class="page-no">6</div>
        </section>

        <section class="page">
            <div class="single">
                <div class="kicker">Reading</div>
                <h3 class="story-title">Language, writing, and art</h3>
                <p>The Tuareg speak <span class="tooltip">Tamasheq<span class="tip">A language spoken by the
                            Tuareg</span></span>, which belongs to the Berber language family. They also use a script
                    called <span class="tooltip">Tifinagh<span class="tip">A traditional writing
                            system</span></span>. Music, poetry, storytelling, and craftsmanship are all valued. Through
                    oral tradition, families pass on social memory, advice, and cultural pride. This means that art is
                    linked to education, not separated from it.</p>
            </div>
            <div class="page-no">7</div>
        </section>

        <section class="page">
            <div class="cards-3">
                <article class="mini-card side-card">
                    <div class="img-frame"><svg viewBox="0 0 460 280" width="100%" xmlns="http://www.w3.org/2000/svg">
                            <rect width="460" height="280" fill="#fff7e6" />
                            <circle cx="360" cy="70" r="28" fill="#FFC300" />
                            <path d="M0 210 Q110 150 220 200 T460 205 L460 280 L0 280 Z" fill="#e5ba6f" />
                        </svg></div>
                    <h4>Environment</h4>
                    <p>Desert life encourages planning, mobility, and resilience.</p>
                </article>
                <article class="mini-card side-card">
                    <div class="img-frame"><svg viewBox="0 0 460 280" width="100%"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect width="460" height="280" fill="#f8fbff" />
                            <rect x="150" y="60" width="70" height="160" rx="24" fill="#203964"
                                opacity="0.18" />
                            <rect x="235" y="45" width="74" height="175" rx="24" fill="#008080"
                                opacity="0.18" />
                        </svg></div>
                    <h4>Clothing</h4>
                    <p>Dress protects the body and expresses belonging.</p>
                </article>
                <article class="mini-card side-card">
                    <div class="img-frame"><svg viewBox="0 0 460 280" width="100%"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect width="460" height="280" fill="#f9f6ff" />
                            <path d="M80 210h300" stroke="#66428A" stroke-width="8" opacity="0.25" />
                            <path d="M120 95 l25 25 l-25 25" stroke="#66428A" stroke-width="8" fill="none"
                                opacity="0.35" />
                        </svg></div>
                    <h4>Tradition</h4>
                    <p>Language and stories connect generations.</p>
                </article>
            </div>
            <div class="page-no">8</div>
        </section>

        <section class="page">
            <div class="single">
                <div class="kicker">Reading</div>
                <h3 class="story-title">Life today</h3>
                <p>Today, Tuareg communities experience modern pressures such as political borders, changing economies,
                    education systems, and climate change. Some families continue nomadic movement, while others live in
                    towns or cities. Even so, many people actively protect cultural knowledge, language, and values.
                    Their experience shows that tradition is not fixed. It can adapt while still remaining meaningful.
                </p>
                <div class="info-box">
                    <h4>Main idea</h4>
                    <p>The Tuareg show how people respond creatively to environment, history, and change.</p>
                </div>
            </div>
            <div class="page-no">9</div>
        </section>

        <section class="page">
            <div class="single">
                <div class="kicker">Glossary</div>
                <h3 class="story-title">Target words</h3>
                <div class="cards-3">
                    <article class="mini-card side-card">
                        <h4>Tuareg</h4>
                        <p>A nomadic people of the Sahara.</p>
                    </article>
                    <article class="mini-card side-card">
                        <h4>tagelmust</h4>
                        <p>A traditional Tuareg face veil.</p>
                    </article>
                    <article class="mini-card side-card">
                        <h4>Tamasheq</h4>
                        <p>A language spoken by the Tuareg.</p>
                    </article>
                    <article class="mini-card side-card">
                        <h4>Tifinagh</h4>
                        <p>A traditional writing system.</p>
                    </article>
                    <article class="mini-card side-card">
                        <h4>caravan</h4>
                        <p>A traveling group that crosses long distances together.</p>
                    </article>
                    <article class="mini-card side-card">
                        <h4>resilience</h4>
                        <p>The ability to remain strong in difficulty.</p>
                    </article>
                </div>
            </div>
            <div class="page-no">10</div>
        </section> --}}

        <section id="extensionArea" class="extension-shell">
            <div class="extension-head">
                <div>
                    <div class="kicker" style="margin-bottom:8px">After reading</div>
                    <h3>Extension activities</h3>
                </div>
                <button id="toggleExtensionBtn" class="btn-blue" onclick="toggleExtensions()">Show
                    activities</button>
            </div>
            <div id="extensionBody" class="extension-body">
                <p style="margin-top:0;color:var(--muted)">Students can reveal or hide these activities at any time
                    while reading. This keeps the activities available under the book without interrupting the main
                    reading flow.</p>

                <div class="activity-grid">
                    <article id="card-vocab" class="activity-card active" onclick="openActivity('vocab')">
                        <div class="activity-icon">🧠</div>
                        <h4>Vocabulary Game</h4>
                        <p>Review target words with animated flashcards, listen to pronunciation, and practice spelling.
                        </p>
                    </article>
                    <article id="card-summary" class="activity-card" onclick="openActivity('summary')">
                        <div class="activity-icon">✍️</div>
                        <h4>Write Summary</h4>
                        <p>Write a short summary and submit it for grading.</p>
                    </article>
                    <article id="card-log" class="activity-card" onclick="openActivity('log')">
                        <div class="activity-icon">📝</div>
                        <h4>Reflection Log</h4>
                        <p>Record what you learned, your review, and whether you recommend the text.</p>
                    </article>
                    <article id="card-progress" class="activity-card" onclick="openActivity('progress')">
                        <div class="activity-icon">📊</div>
                        <h4>My Progress</h4>
                        <p>View completed tasks, saved logs, and your overall activity report.</p>
                    </article>
                </div>

                <div id="panel-vocab" class="activity-panel active">
                    <div class="flash-layout">
                        <div class="flash-wrap">
                            <div class="kicker">Vocabulary activity</div>
                            <h3 class="story-title">Animated flashcard</h3>
                            <div class="flash-stage">
                                <div id="flashcard3d" class="flashcard-3d" onclick="flipCard()">
                                    <div class="flash-face flash-front">
                                        <div class="flash-top-art"><img id="flashFrontImg"
                                                src="{{ $reader->vocabularies[0]->image }}"
                                                alt="Vocabulary illustration" loading="lazy"></div>
                                        <div class="flash-content">
                                            <div class="flash-label">Front side</div>
                                            <h3 id="flashFrontTerm">{{ $reader->vocabularies[0]->word }}</h3>
                                            <p>Click the card to flip it and reveal the meaning.</p>
                                            <div class="flash-hint">Tap again to return to the word side.</div>
                                        </div>
                                    </div>
                                    <div class="flash-face flash-back">
                                        <div class="flash-top-art"><img id="flashBackImg" src=""
                                                alt="Vocabulary illustration" loading="lazy"></div>
                                        <div class="flash-content">
                                            <div class="flash-label">Back side</div>
                                            <h3 id="flashBackTerm">Tuareg</h3>
                                            <p id="flashBackMeaning">A nomadic people of the Sahara Desert.</p>
                                            <div class="flash-hint">Each side includes a real image cue to support
                                                memory.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash-controls">
                                <button class="btn-purple small-btn" onclick="speakCurrentWord()">🔊 Listen</button>
                                <button class="btn-teal small-btn" onclick="nextCard()">Next card</button>
                                <button class="btn-orange small-btn" onclick="markKnown()">✔ I know this</button>
                            </div>
                            <div class="score-pill" id="flashScore">Words known: 0 / 8</div>
                        </div>
                        <div class="panel-box">
                            <h4 style="margin-top:0;color:var(--roznaBlue)">Spelling challenge</h4>
                            <p>Type the word that matches this meaning:</p>
                            <p id="spellPrompt"><strong>{{ $reader->vocabularies[0]->definition }}</strong></p>
                            <input id="spellInput" class="input" placeholder="Type your answer here" />
                            <div class="flash-controls">
                                <button class="btn-teal small-btn" onclick="checkSpelling()">Check</button>
                                <button class="btn-coral small-btn" onclick="nextSpelling()">Next prompt</button>
                            </div>
                            <div class="flash-controls" style="margin-top:10px">
                                <div class="score-pill" id="spellScore">Score: 0 / 4</div>
                                <div class="score-pill alt" id="spellAttempts">Attempts: 0</div>
                            </div>
                            <p id="spellFeedback" style="font-weight:700;margin-top:12px"></p>
                            <p id="spellHint" style="font-weight:700;margin-top:8px"></p>
                            <div id="hintIcon">💡 Hint available</div>
                        </div>
                    </div>
                </div>

                <div id="panel-summary" class="activity-panel">
                    <div class="single">
                        <div class="kicker">Writing task</div>
                        <h3 class="story-title">Write a summary</h3>
                        <p>Write 120–150 words about the Tuareg people. Include desert life, travel, clothing, and
                            cultural identity.</p>
                        <textarea id="summaryText" placeholder="Write your summary here..."></textarea>
                        <div class="flash-controls" style="margin-top:14px"><button class="btn-teal"
                                onclick="saveSummary()">Submit summary</button></div>
                        <p id="summaryFeedback" style="font-weight:700;margin-top:12px"></p>
                    </div>
                </div>

                <div id="panel-log" class="activity-panel">
                    <div class="single">
                        <div class="kicker">Reflection</div>
                        <h3 class="story-title">Reading log</h3>
                        <div class="form-grid">
                            <div><label class="small">Title</label><input id="logTitle" class="input"
                                    value="{{ $reader->title }}" /></div>
                            <div><label class="small">Link</label><input id="logLink" class="input"
                                    value="RoznaHub Reader / {{ $reader->title }}" /></div>
                        </div>
                        <div style="margin-top:14px"><label class="small">Review</label>
                            <textarea id="logReview" placeholder="Write your review..."></textarea>
                        </div>
                        <div style="margin-top:14px"><label class="small">What did you learn from the
                                reading?</label>
                            <textarea id="logLearned" placeholder="Write what you learned..."></textarea>
                        </div>
                        <div style="margin-top:14px"><label class="small">Recommendation</label>
                            <textarea id="logRecommendation" placeholder="Explain whether you recommend this reading..."></textarea>
                        </div>
                        <div style="margin-top:14px"><label class="small">Vocabulary learned</label><input
                                id="logVocab" class="input" placeholder="Example: caravan, Tifinagh, tagelmust" />
                        </div>
                        <div class="form-grid" style="margin-top:16px">
                            <div><label class="small">Did you like the reading?</label>
                                <div class="emoji-row"><button type="button" id="likeYes" class="choice-btn"
                                        onclick="setChoice('liked','yes')">😊 Yes</button><button type="button"
                                        id="likeNo" class="choice-btn" onclick="setChoice('liked','no')">☹
                                        No</button></div>
                            </div>
                            <div><label class="small">Do you recommend it to classmates?</label>
                                <div class="emoji-row"><button type="button" id="recYes" class="choice-btn"
                                        onclick="setChoice('recommend','yes')">😊 Yes</button><button type="button"
                                        id="recNo" class="choice-btn" onclick="setChoice('recommend','no')">☹
                                        No</button></div>
                            </div>
                        </div>
                        <div class="flash-controls" style="margin-top:16px"><button class="btn-orange"
                                onclick="saveLog()">Save log</button></div>
                        <p id="logFeedback" style="font-weight:700;margin-top:12px"></p>
                        <div class="panel-box" style="margin-top:22px">
                            <h4 style="margin-top:0;color:var(--roznaBlue)">Other students' logs</h4>
                            <p style="color:var(--muted)">Students can read classmates’ reflections under the log area
                                for comparison and inspiration.</p>
                            <div id="peerLogs" class="peer-grid"></div>
                        </div>
                    </div>
                </div>

                <div id="panel-progress" class="activity-panel">
                    <div class="single">
                        <div class="kicker">Dashboard</div>
                        <h3 class="story-title">My progress</h3>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h4>Pages read</h4><strong id="statPages">0</strong>
                            </div>
                            <div class="stat-card">
                                <h4>Words known</h4><strong id="statWords">0</strong>
                            </div>
                            <div class="stat-card">
                                <h4>Summaries</h4><strong id="statSummaries">0</strong>
                            </div>
                            <div class="stat-card">
                                <h4>Logs saved</h4><strong id="statLogs">0</strong>
                            </div>
                        </div>
                        <div class="section-tabs">
                            <button class="tab-btn active" onclick="showTab('logsTab', this)">My Logs</button>
                            <button class="tab-btn" onclick="showTab('reportTab', this)">Overall Report</button>
                            <button class="tab-btn" onclick="showTab('leaderTab', this)">Leaderboard</button>
                        </div>
                        <div id="logsTab" class="tab-panel active list-card panel-box">
                            <h4 style="margin-top:0;color:var(--roznaBlue)">Saved logs</h4>
                            <div id="logList"></div>
                        </div>
                        <div id="reportTab" class="tab-panel list-card panel-box">
                            <h4 style="margin-top:0;color:var(--roznaBlue)">Overall report</h4>
                            <div id="reportList"></div>
                        </div>
                        <div id="leaderTab" class="tab-panel list-card panel-box">
                            <h4 style="margin-top:0;color:var(--roznaBlue)">Rozna L&amp;R Leaderboard</h4>
                            <div class="leader-item">
                                <div><strong>Top student</strong><br><small>Amina · 148 pts</small></div>
                                <div>🥇</div>
                            </div>
                            <div class="leader-item">
                                <div><strong>Top institution</strong><br><small>Rozna Demo School</small></div>
                                <div>🏫</div>
                            </div>
                            <div class="leader-item">
                                <div><strong>Top watched reading</strong><br><small>Tuareg People</small></div>
                                <div>👀</div>
                            </div>
                            <div class="leader-item">
                                <div><strong>Top liked reading</strong><br><small>Tuareg People</small></div>
                                <div>❤️</div>
                            </div>
                            <div class="leader-item">
                                <div><strong>Top contributor</strong><br><small>Teacher Sara</small></div>
                                <div>⭐</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <aside id="glossary" class="glossary-panel">
        <div class="glossary-head">
            <h3>Interactive Glossary</h3><button class="icon-btn close-btn" onclick="toggleGlossary()">Close</button>
        </div>
        <p style="color:var(--muted)">Use the buttons to hear the pronunciation of each word.</p>
        <div class="glossary-grid">
            @foreach ($reader->vocabularies as $item)
                <div class="glossary-card">
                    <h4>{{ $item->word }}</h4>
                    <p>{{ $item->definition }}</p><button class="icon-btn"
                        onclick="speakWord('{{ $item->word }}')">🔊 Pronounce</button>
                </div>
            @endforeach

            {{-- <div class="glossary-card">
                <h4>nomad</h4>
                <p>A person who moves from place to place instead of staying permanently in one location.</p><button
                    class="icon-btn" onclick="speakWord('nomad')">🔊 Pronounce</button>
            </div>
            <div class="glossary-card">
                <h4>desert</h4>
                <p>A very dry area that gets little rain.</p><button class="icon-btn" onclick="speakWord('desert')">🔊
                    Pronounce</button>
            </div>
            <div class="glossary-card">
                <h4>tagelmust</h4>
                <p>A traditional face covering worn by many Tuareg men.</p><button class="icon-btn"
                    onclick="speakWord('tagelmust')">🔊 Pronounce</button>
            </div>
            <div class="glossary-card">
                <h4>caravan</h4>
                <p>A group of travelers and animals moving together over a long route.</p><button class="icon-btn"
                    onclick="speakWord('caravan')">🔊 Pronounce</button>
            </div>
            <div class="glossary-card">
                <h4>Tamasheq</h4>
                <p>A language used by the Tuareg.</p><button class="icon-btn" onclick="speakWord('Tamasheq')">🔊
                    Pronounce</button>
            </div>
            <div class="glossary-card">
                <h4>Tifinagh</h4>
                <p>A writing system associated with Tuareg and Berber communities.</p><button class="icon-btn"
                    onclick="speakWord('Tifinagh')">🔊 Pronounce</button>
            </div>
            <div class="glossary-card">
                <h4>resilience</h4>
                <p>The ability to recover and continue in difficult conditions.</p><button class="icon-btn"
                    onclick="speakWord('resilience')">🔊 Pronounce</button>
            </div> --}}
        </div>
    </aside>

    <div class="overlay" id="popup">
        <div class="popup" onclick="event.stopPropagation()">

            <h3>Regenarate Book</h3>

            <textarea id="message" placeholder="Enter details to add..."></textarea>
            <div class="error" id="error"></div>

            <div class="buttons">
                <button class="yes" onclick="submitData()">Yes</button>
                <button class="no" onclick="closePopup()">No</button>
            </div>

            <div class="loader" id="loader">
                <div class="spinner"></div>
                <div id="progressText2" class="progress-text">0%</div>
            </div>

            <div class="success" id="success"></div>

        </div>
    </div>

    <script>
        function openPopup() {
            document.getElementById("popup").style.display = "flex";
        }

        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }

        function submitData() {
            const msg = document.getElementById("message").value.trim();
            const error = document.getElementById("error");
            const loader = document.getElementById("loader");
            const success = document.getElementById("success");

            error.innerText = "";
            success.innerText = "";

            if (msg === "") {
                error.innerText = "Message is required!";
                return;
            }

            // Disable buttons
            document.querySelector(".yes").disabled = true;
            document.querySelector(".no").disabled = true;

            loader.style.display = "block";




            fetch('/api/reader/generate-full', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        message: msg,
                        id: '{{ request()->lid }}',
                        title: '{{ $lr->title }}',
                        level: '{{ $lr->level }}',
                        word_count: 200
                    })
                })
                .then(response => response.json())
                .then(d => {
                    checkProgress();
                    // success.innerText = "Submitted successfully!";
                    // setTimeout(() => {
                    // closePopup();
                    // resetPopup();
                    // window.location =
                    //                 `/reader/${d.id}?lid={{ request()->lid }}`;
                    //             console.log(d);
                    // }, 1500);
                })
                .catch(error => {
                    error.innerText = "Something went wrong!";
                }).finally(() => {
                    // loader.style.display = "none";
                    // document.querySelector(".yes").disabled = false;
                    // document.querySelector(".no").disabled = false;
                });
        }

        function checkProgress() {

            fetch('/api/reader/checkProgress?id={{ request()->lid }}')
                .then(res => res.json())
                .then(d => {
                    console.log(d);
                    let progress = Math.min(parseInt(d.progress) || 0, 100);

                    // Update percentage text
                    document.getElementById("progressText2").innerText = progress + "%";


                    // When complete
                    if (progress >= 100) {
                        document.getElementById("loader").style.display = "none";

                        document.querySelector(".yes").disabled = false;
                        document.querySelector(".no").disabled = false;

                        window.location = `/reader/${d.path}?lid={{ request()->lid }}`;
                    } else {
                        // Keep polling
                        setTimeout(checkProgress, 2000);
                    }
                })
                .catch(err => {
                    console.log(err);
                    setTimeout(checkProgress, 3000);
                });
        }

        function resetPopup() {
            document.getElementById("message").value = "";
            document.getElementById("error").innerText = "";
            document.getElementById("success").innerText = "";
        }
    </script>
    <script>
        document.getElementById("word_count").innerText = "Approx {{ $totalWords }} words";

        if (window.history.length > 1) {
            document.getElementById("back-btn").innerText = "←";
        }

        let readerId = {{ $id }};
        let pagess = [];
        let vocabCards = [];
        let spellingItems = [];
        let currentPage = 0;
        fetch(`/api/reader/${readerId}`)
            .then(res => res.json())
            .then(data => {

                pagess = data.pages.map(p => ({
                    title: p.title,
                    image: p.image,
                    text: highlightWords(p.content, data.vocabularies)
                }));

                //glossary = data.vocabularies;
                vocabCards = data.vocabularies.map(p => ({
                    term: p.word,
                    meaning: p.definition,
                    query: p.image ?? ''
                }));
                spellingItems = data.vocabularies.map(p => ({
                    answer: p.word,
                    prompt: p.definition
                }));
                console.log(vocabCards);

                //loadPage();
                //loadGlossary();
            })
            .catch(err => {
                //document.getElementById("pageTitle").innerText = "Error loading reader";
                console.error(err);
            });


        function highlightWords(text, vocabList) {

            vocabList.forEach(v => {

                let regex = new RegExp(`\\b${v.word}\\b`, 'gi');

                text = text.replace(regex,
                    // `<span class="tooltip"  data-meaning="${v.definition}">${v.word}</span>`
                    `<span class="tooltip">${v.word}<span class="tip">${v.definition}</span>`
                );

            });

            return text;
        }


        // function loadPage() {

        //     if (!pages.length) return;

        //     let page = pages[currentPage];
        //     let content = document.getElementById("pageContent");
        //     let image = document.getElementById("pageImage");
        //     let loader = document.getElementById("imageLoader");

        //     content.classList.add("fade-enter");

        //     setTimeout(() => {
        //         document.getElementById("pageTitle").innerHTML = page.title;
        //         content.innerHTML = page.text;

        //         if (page.image) {

        //             image.classList.add("hidden");
        //             loader.classList.remove("hidden");

        //             const img = new Image();
        //             img.src = page.image;

        //             img.onload = () => {
        //                 image.src = page.image;
        //                 image.classList.remove("hidden");
        //                 loader.classList.add("hidden");
        //             };

        //             img.onerror = () => {
        //                 loader.innerText = "Failed to load image";
        //             };

        //         } else {
        //             image.classList.add("hidden");
        //             loader.classList.add("hidden");
        //         }

        //         content.classList.remove("fade-enter");
        //     }, 200);

        //     document.getElementById("progress").innerText =
        //         `Page ${currentPage + 1} / ${pages.length}`;

        //     saveProgress();
        // }

        const pages = Array.from(document.querySelectorAll('.page'));
        const progressText = document.getElementById('progressText');
        const progressBar = document.getElementById('progressBar');
        const glossaryPanel = document.getElementById('glossary');
        const extensionArea = document.getElementById('extensionArea');
        const extensionBody = document.getElementById('extensionBody');
        const toggleExtensionBtn = document.getElementById('toggleExtensionBtn');
        const frontImg = document.getElementById('flashFrontImg');
        const backImg = document.getElementById('flashBackImg');

        let currentUtterance = null;
        const visitedPages = new Set([0]);
        // const vocabCards = [{
        //         term: 'Tuareg',
        //         meaning: 'A nomadic people of the Sahara Desert.',
        //         query: 'tuareg sahara people desert'
        //     },
        //     {
        //         term: 'nomad',
        //         meaning: 'A person who moves from place to place.',
        //         query: 'nomad desert travel'
        //     },
        //     {
        //         term: 'caravan',
        //         meaning: 'A group traveling together across the desert.',
        //         query: 'camel caravan desert'
        //     },
        //     {
        //         term: 'tagelmust',
        //         meaning: 'A traditional Tuareg face veil.',
        //         query: 'tuareg indigo veil clothing'
        //     },
        //     {
        //         term: 'Tamasheq',
        //         meaning: 'A language spoken by the Tuareg.',
        //         query: 'african language writing culture'
        //     },
        //     {
        //         term: 'Tifinagh',
        //         meaning: 'A traditional writing system.',
        //         query: 'tifinagh script writing symbols'
        //     },
        //     {
        //         term: 'resilience',
        //         meaning: 'The ability to remain strong in difficulty.',
        //         query: 'desert survival resilience'
        //     },
        //     {
        //         term: 'trade',
        //         meaning: 'The buying, selling, or exchange of goods.',
        //         query: 'desert trade market sahara'
        //     }
        // ];
        let flashIndex = 0;
        let flashFlipped = false;
        let knownWords = new Set();
        // const spellingItems = [{
        //         prompt: 'A traditional writing system',
        //         answer: 'tifinagh'
        //     },
        //     {
        //         prompt: 'A group traveling together across the desert',
        //         answer: 'caravan'
        //     },
        //     {
        //         prompt: 'A traditional Tuareg face veil',
        //         answer: 'tagelmust'
        //     },
        //     {
        //         prompt: 'A person who moves from place to place',
        //         answer: 'nomad'
        //     }
        // ];
        let spellIndex = 0;
        let spellingCorrect = 0;
        let currentSpellAttempts = 0;
        let spellingSolved = new Array(spellingItems.length).fill(false);
        let likedChoice = '';
        let recommendChoice = '';
        let savedLogs = [];
        let summaryCount = 0;
        let page_read = 1;
        const peerLogsSeed = [{
                name: 'Aisha',
                review: 'I liked the reading because it showed how culture can grow from a difficult environment.',
                learned: 'I learned that clothing can be both practical and symbolic.',
                recommendation: 'Yes, because it helps readers understand identity.',
                vocab: 'tagelmust, resilience'
            },
            {
                name: 'Hamad',
                review: 'The part about caravans was the most interesting to me.',
                learned: 'I learned that travel created trade and communication.',
                recommendation: 'Yes, especially for students studying geography and culture.',
                vocab: 'caravan, trade'
            },
            {
                name: 'Muna',
                review: 'I enjoyed the section on language and oral tradition.',
                learned: 'I learned that Tifinagh is a writing system and Tamasheq is a language.',
                recommendation: 'Yes, because the topic is different and memorable.',
                vocab: 'Tamasheq, Tifinagh'
            },
            {
                name: 'Salim',
                review: 'The reading made the desert feel real and human.',
                learned: 'I learned how survival depends on observation and planning.',
                recommendation: 'Yes, because it connects environment and daily life.',
                vocab: 'desert, nomad'
            }
        ];

        function unsplashUrl(query) {
            return `https://source.unsplash.com/featured/800x520/?${encodeURIComponent(query)}`;
        }

        let seconds = 0;
        let sessionId = null;
        let interval = null;

        function saveProgress(type = '') {

            fetch('/api/reader/progress', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        reader_id: readerId,
                        uid: {{ Auth::user()->uid }},
                        type: type,
                        word: vocabCards.length ?? 0,
                        page: currentPage + 1
                    })
                })
                .then(response => response.json())
                .then(d => {
                    page_read = d.progress.page_read;
                    summaryCount = d.progress.summaries;
                    if (seconds < 30) {
                        console.log(seconds);
                        seconds = d.progress.total_seconds;
                    }
                    console.log(page_read);
                    updateStats();
                })
                .catch(error => {
                    console.error('Error:', error);
                });

        }

        function updateProgress(end_time = '') {
            //if (!sessionId) return;

            fetch('/api/reader/progress', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        reader_id: readerId,
                        uid: {{ Auth::user()->uid }},
                        end_time: end_time,
                        total_seconds: seconds
                    })
                })
                .then(response => response.json())
                .then(d => {
                    console.log(d.progress.total_seconds);
                })
                .catch(error => {
                    console.error('Error:', error);
                });

        }
        saveProgress();
        window.addEventListener("load", () => {
            interval = setInterval(() => {
                seconds++;

                if (seconds % 10 === 0) {
                    updateProgress();
                }
            }, 1000);
        });

        window.addEventListener("beforeunload", () => {
            updateProgress('stop');
        });

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                clearInterval(interval);
            } else {
                interval = setInterval(() => {
                    seconds++;
                }, 1000);
            }
        });

        function saveSummaries(content) {

            fetch('/api/reader/saveSummaries', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        reader_id: readerId,
                        uid: {{ Auth::user()->uid }},
                        content: content
                    })
                })
                .then(response => response.json())
                .then(d => {
                    page_read = d.progress.page_read;
                    summaryCount = d.progress.summaries;
                    console.log(page_read);
                    updateStats();
                })
                .catch(error => {
                    console.error('Error:', error);
                });

        }

        function loadLogs() {

            fetch('/api/reader/loadLogs', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        reader_id: readerId,
                        uid: {{ Auth::user()->uid }}
                    })
                })
                .then(response => response.json())
                .then(d => {
                    savedLogs = d.logs;
                    renderPeerLogs();
                    // page_read = d.progress.page_read;
                    // summaryCount = d.progress.summaries;
                    // console.log(page_read);
                    // updateStats();
                })
                .catch(error => {
                    console.error('Error:', error);
                });

        }
        loadLogs();

        function saveLogs(title, review, learned, recommendation, vocabulary, like, recommend) {

            fetch('/api/reader/saveLogs', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        reader_id: readerId,
                        uid: {{ Auth::user()->uid }},
                        title,
                        review,
                        learned,
                        recommendation,
                        vocabulary,
                        like,
                        recommend
                    })
                })
                .then(response => response.json())
                .then(d => {
                    page_read = d.progress.page_read;
                    summaryCount = d.progress.summaries;
                    console.log(page_read);
                    loadLogs();
                    updateStats();
                })
                .catch(error => {
                    console.error('Error:', error);
                });

        }

        function saveVocabs(word, ans, correct) {
            fetch('/api/reader/saveVocabs', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        reader_id: readerId,
                        vocab: word,
                        answer: ans,
                        correct: correct,
                        uid: {{ Auth::user()->uid }}
                    })
                })
                .then(response => response.json())
                .then(d => {
                    savedLogs = d.logs;
                    renderPeerLogs();
                    // page_read = d.progress.page_read;
                    // summaryCount = d.progress.summaries;
                    // console.log(page_read);
                    // updateStats();
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function showPage(index) {
            pages.forEach(p => p.classList.remove('active'));
            currentPage = Math.max(0, Math.min(index, pages.length - 1));
            pages[currentPage].classList.add('active');
            //visitedPages.add(currentPage);
            const percentage = ((currentPage + 1) / pages.length) * 100;
            progressText.textContent = `Page ${currentPage + 1} / ${pages.length}`;
            progressBar.style.width = `${percentage}%`;
            updateStats();
            saveProgress();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function nextPage() {
            if (currentPage < pages.length - 1) showPage(currentPage + 1);
        }

        function prevPage() {
            if (currentPage > 0) showPage(currentPage - 1);
        }

        function readPage() {
            muteAudio();
            saveProgress('audio_use');
            const text = pages[currentPage].innerText.replace(/\s+/g, ' ').trim();
            currentUtterance = new SpeechSynthesisUtterance(text);
            currentUtterance.lang = 'en-US';
            currentUtterance.rate = 0.95;
            speechSynthesis.speak(currentUtterance);
        }

        function muteAudio() {
            speechSynthesis.cancel();
            currentUtterance = null;
        }

        function toggleGlossary() {
            glossaryPanel.classList.toggle('open');
            saveProgress('glossary_clicks');
        }

        function speakWord(word) {
            muteAudio();
            const u = new SpeechSynthesisUtterance(word);
            u.lang = 'en-US';
            u.rate = 0.92;
            speechSynthesis.speak(u);
        }

        function toggleExtensions() {
            extensionArea.classList.toggle('open');
            const open = extensionArea.classList.contains('open');
            extensionBody.style.display = open ? 'block' : 'none';
            toggleExtensionBtn.textContent = open ? 'Hide activities' : 'Show activities';
        }

        function openActivity(name) {
            document.querySelectorAll('.activity-card').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.activity-panel').forEach(p => p.classList.remove('active'));
            document.getElementById(`card-${name}`).classList.add('active');
            document.getElementById(`panel-${name}`).classList.add('active');
            if (!extensionArea.classList.contains('open')) toggleExtensions();
            extensionArea.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        function setFlashImages(query) {
            const src = unsplashUrl(query);
            frontImg.src = query;
            backImg.src = query;
            frontImg.alt = query;
            backImg.alt = query;
            console.log(src);
        }

        function renderFlashcard() {
            const card = vocabCards[flashIndex];
            console.log(card);
            document.getElementById('flashFrontTerm').textContent = card.term;
            document.getElementById('flashBackTerm').textContent = card.term;
            document.getElementById('flashBackMeaning').textContent = card.meaning;
            setFlashImages(card.query);
            document.getElementById('flashcard3d').classList.toggle('flipped', flashFlipped);
            document.getElementById('flashScore').textContent = `Words known: ${knownWords.size} / ${vocabCards.length}`;
        }

        function flipCard() {
            flashFlipped = !flashFlipped;
            renderFlashcard();
        }

        function nextCard() {
            flashIndex = (flashIndex + 1) % vocabCards.length;
            flashFlipped = false;
            renderFlashcard();
        }

        function markKnown() {
            knownWords.add(vocabCards[flashIndex].term);
            renderFlashcard();
            updateStats();
            saveProgress('word_know');
        }

        function speakCurrentWord() {
            speakWord(vocabCards[flashIndex].term);
        }

        function renderSpelling() {
            const item = spellingItems[spellIndex];
            const prompt = document.getElementById('spellPrompt');
            const input = document.getElementById('spellInput');
            const feedback = document.getElementById('spellFeedback');
            const hint = document.getElementById('spellHint');
            const score = document.getElementById('spellScore');
            const attempts = document.getElementById('spellAttempts');
            const icon = document.getElementById('hintIcon');
            if (prompt) prompt.innerHTML = `<strong>${item.prompt}</strong>`;
            if (input) input.value = '';
            if (feedback) feedback.textContent = '';
            if (hint) hint.textContent = '';
            if (icon) icon.style.display = 'none';
            if (score) score.textContent = `Score: ${spellingCorrect} / ${spellingItems.length}`;
            if (attempts) attempts.textContent = 'Attempts: 0';
            currentSpellAttempts = 0;
        }

        function checkSpelling() {
            const item = spellingItems[spellIndex];
            const input = document.getElementById('spellInput');
            const feedback = document.getElementById('spellFeedback');
            const hint = document.getElementById('spellHint');
            const attempts = document.getElementById('spellAttempts');
            const score = document.getElementById('spellScore');
            const icon = document.getElementById('hintIcon');
            if (!input || !feedback || !hint || !attempts || !score) return;
            const answer = input.value.trim().toLowerCase();
            currentSpellAttempts += 1;
            attempts.textContent = `Attempts: ${currentSpellAttempts}`;
            if (answer === item.answer) {
                if (!spellingSolved[spellIndex]) {
                    spellingSolved[spellIndex] = true;
                    spellingCorrect += 1;
                }
                feedback.textContent = '✅ Correct! Great job.';
                feedback.style.color = 'var(--success)';
                hint.textContent = '';
                if (icon) icon.style.display = 'none';
                score.textContent = `Score: ${spellingCorrect} / ${spellingItems.length}`;
                saveVocabs(item.answer, answer, 1);
            } else {
                //feedback.textContent = `❌ Not correct. Feedback: the correct answer is ${item.answer}.`;
                feedback.textContent = `❌ Not correct.`;
                feedback.style.color = 'var(--roznaCoral)';
                if (currentSpellAttempts >= 2) {
                    const first = item.answer.charAt(0).toUpperCase();
                    const len = item.answer.length;
                    hint.textContent = `Hint: it starts with “${first}” and has ${len} letters.`;
                    hint.style.color = 'var(--roznaOrange)';
                    if (icon) icon.style.display = 'flex';
                } else {
                    hint.textContent = 'Try once more. A hint will appear after another attempt.';
                    hint.style.color = 'var(--muted)';
                    if (icon) icon.style.display = 'none';
                }
                saveVocabs(item.answer, answer, 0);
            }
        }

        function nextSpelling() {
            spellIndex = (spellIndex + 1) % spellingItems.length;
            renderSpelling();
        }

        function saveSummary() {
            const text = document.getElementById('summaryText');
            const feedback = document.getElementById('summaryFeedback');
            if (!text || !feedback) return;
            if (text.value.trim().length < 80) {
                feedback.textContent = 'Please write a longer summary before submitting.';
                feedback.style.color = 'var(--roznaCoral)';
                return;
            }
            summaryCount += 1;
            feedback.textContent = 'Summary submitted successfully.';
            feedback.style.color = 'var(--success)';
            saveSummaries(text.value.trim());
        }

        function setChoice(type, value) {
            if (type === 'liked') likedChoice = value;
            if (type === 'recommend') recommendChoice = value;
            document.getElementById('likeYes').className = 'choice-btn' + (likedChoice === 'yes' ? ' active-like' : '');
            document.getElementById('likeNo').className = 'choice-btn' + (likedChoice === 'no' ? ' active-dislike' : '');
            document.getElementById('recYes').className = 'choice-btn' + (recommendChoice === 'yes' ? ' active-like' : '');
            document.getElementById('recNo').className = 'choice-btn' + (recommendChoice === 'no' ? ' active-dislike' : '');
        }

        function saveLog() {
            const title = document.getElementById('logTitle').value.trim();
            const review = document.getElementById('logReview').value.trim();
            const learned = document.getElementById('logLearned').value.trim();
            const recommendation = document.getElementById('logRecommendation').value.trim();
            const vocab = document.getElementById('logVocab').value.trim();
            const feedback = document.getElementById('logFeedback');
            if (!review || !learned) {
                feedback.textContent = 'Please complete the review and learning sections.';
                feedback.style.color = 'var(--roznaCoral)';
                return;
            }
            // savedLogs.unshift({
            //     name: 'You',
            //     title: title || 'Untitled reading',
            //     review,
            //     learned,
            //     recommendation,
            //     vocab,
            //     liked: likedChoice || 'not selected',
            //     recommend: recommendChoice || 'not selected',
            //     date: new Date().toLocaleDateString()
            // });
            feedback.textContent = 'Log saved successfully.';
            feedback.style.color = 'var(--success)';
            saveLogs(title, review, learned, recommendation, vocab, likedChoice, recommendChoice);
            renderLogs();
            renderPeerLogs();
            updateStats();
        }

        function renderLogs() {
            const logList = document.getElementById('logList');
            const reportList = document.getElementById('reportList');
            if (!logList || !reportList) return;
            if (savedLogs.length === 0) {
                logList.innerHTML = '<p style="color:var(--muted)">No logs saved yet.</p>';
                reportList.innerHTML = '<p style="color:var(--muted)">Complete reading tasks to build your report.</p>';
                return;
            }
            logList.innerHTML = savedLogs.map(log =>
                `<div class="log-item"><div><strong>${escapeHtml(log.title)}</strong><br><small>${escapeHtml(log.date)} · Liked: ${escapeHtml(log.liked)} · Recommend: ${escapeHtml(log.recommend)}</small></div><div><small>${escapeHtml(log.vocab || 'No vocabulary added')}</small></div></div>`
            ).join('');
            reportList.innerHTML =
                `<div class="log-item"><div><strong>Reading pages visited</strong><br><small>${page_read} pages visited</small></div><div>${page_read}</div></div><div class="log-item"><div><strong>Vocabulary game</strong><br><small>Known words recorded</small></div><div>${knownWords.size}</div></div><div class="log-item"><div><strong>Summary submissions</strong><br><small>Total summaries sent</small></div><div>${summaryCount}</div></div><div class="log-item"><div><strong>Saved logs</strong><br><small>Reflection entries completed</small></div><div>${savedLogs.length}</div></div>`;
        }

        function renderPeerLogs() {
            const peerWrap = document.getElementById('peerLogs');
            if (!peerWrap) return;
            //const combined = [...savedLogs.slice(0, 2), ...peerLogsSeed];
            peerWrap.innerHTML = savedLogs.map(log =>
                `<article class="peer-card"><h4>${escapeHtml(log.name || 'Student')}</h4><small>${escapeHtml(log.title || 'Reader log')}</small><p><strong>Review:</strong> ${escapeHtml(log.review)}</p><p><strong>Learned:</strong> ${escapeHtml(log.learned)}</p><p><strong>Recommendation:</strong> ${escapeHtml(log.recommendation || 'Not given')}</p><p><strong>Vocabulary:</strong> ${escapeHtml(log.vocabulary || 'None')}</p></article>`
            ).join('');
        }

        function updateStats() {
            const pagesEl = document.getElementById('statPages');
            const wordsEl = document.getElementById('statWords');
            const summariesEl = document.getElementById('statSummaries');
            const logsEl = document.getElementById('statLogs');
            if (pagesEl) pagesEl.textContent = page_read;
            if (wordsEl) wordsEl.textContent = knownWords.size;
            if (summariesEl) summariesEl.textContent = summaryCount;
            if (logsEl) logsEl.textContent = savedLogs.length;
        }

        function showTab(id, btn) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            btn.classList.add('active');
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>\"]/g, s => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;'
            } [s]));
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') nextPage();
            if (e.key === 'ArrowLeft') prevPage();
            //if (e.key.toLowerCase() === 'g') toggleGlossary();
            //if (e.key.toLowerCase() === 'm') muteAudio();
        });
        showPage(0);
        renderFlashcard();
        renderSpelling();
        renderLogs();
        renderPeerLogs();
        updateStats();

        extensionBody.style.display = 'none';
    </script>
</body>

</html>
