@extends('layouts.app1')
@section('content')
        <style>
                /* ============================================================
                                                                                                                                           TOKENS — edit these to re-theme the entire site
                                                                                                                                           ============================================================ */
                :root {
                        /* Institutional theme — deep navy + maroon + gold, on white.
                                                                                                                                             Swap these five hex values to match MITS's exact brand kit. */
                        --bg: #FFFFFF;
                        --bg-elevated: #F4F6FB;
                        --surface: #FFFFFF;
                        --surface-hi: #EEF1F8;
                        --border: #E2E6F0;
                        --border-hi: #C7CEE0;

                        --teal: #0B2C6B;
                        /* primary navy — was the "signal" accent */
                        --teal-dim: rgba(11, 44, 107, 0.08);
                        --amber: #A31621;
                        /* maroon — CTA / highlight accent */
                        --amber-dim: rgba(163, 22, 33, 0.08);
                        --gold: #C9971C;
                        /* gold — tertiary trim */
                        --gold-dim: rgba(201, 151, 28, 0.12);

                        --text-1: #12203F;
                        --text-2: #566076;
                        --text-3: #8892A6;

                        --display: 'Space Grotesk', sans-serif;
                        --body: 'Inter', sans-serif;
                        --mono: 'IBM Plex Mono', monospace;

                        --radius: 10px;
                        --wrap: 1200px;
                        --shadow: 0 1px 2px rgba(18, 32, 63, 0.04), 0 8px 24px rgba(18, 32, 63, 0.06);
                }

                * {
                        box-sizing: border-box;
                        margin: 0;
                        padding: 0;
                }

                html {
                        scroll-behavior: smooth;
                }

                body {
                        background: var(--bg);
                        color: var(--text-1);
                        font-family: var(--body);
                        font-size: 16px;
                        line-height: 1.6;
                        -webkit-font-smoothing: antialiased;
                }

                img,
                svg {
                        display: block;
                        max-width: 100%;
                }

                a {
                        color: inherit;
                        text-decoration: none;
                }

                ul {
                        list-style: none;
                }

                button {
                        font-family: inherit;
                        cursor: pointer;
                }

                @media (prefers-reduced-motion: reduce) {
                        * {
                                animation-duration: 0.001ms !important;
                                animation-iteration-count: 1 !important;
                                transition-duration: 0.001ms !important;
                                scroll-behavior: auto !important;
                        }
                }

                :focus-visible {
                        outline: 2px solid var(--teal);
                        outline-offset: 3px;
                }

                .wrap {
                        max-width: var(--wrap);
                        margin: 0 auto;
                        padding: 0 32px;
                }

                @media (max-width:640px) {
                        .wrap {
                                padding: 0 20px;
                        }
                }

                .eyebrow {
                        font-family: var(--mono);
                        font-size: 12px;
                        letter-spacing: 0.12em;
                        text-transform: uppercase;
                        color: var(--teal);
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        margin-bottom: 16px;
                }

                .eyebrow::before {
                        content: "";
                        width: 22px;
                        height: 1px;
                        background: var(--teal);
                        display: inline-block;
                }

                h1,
                h2,
                h3,
                h4 {
                        font-family: var(--display);
                        font-weight: 600;
                        letter-spacing: -0.01em;
                        color: var(--text-1);
                }

                .section {
                        padding: 96px 0;
                        border-top: 1px solid var(--border);
                }

                .section.alt {
                        background: var(--bg-elevated);
                }

                @media (max-width:768px) {
                        .section {
                                padding: 64px 0;
                        }
                }

                .section-head {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-end;
                        gap: 24px;
                        margin-bottom: 48px;
                        flex-wrap: wrap;
                }

                .section-head h2 {
                        font-size: clamp(28px, 3.4vw, 40px);
                }

                .section-head p {
                        color: var(--text-2);
                        max-width: 520px;
                }

                .btn {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        padding: 13px 24px;
                        border-radius: 8px;
                        font-family: var(--body);
                        font-weight: 600;
                        font-size: 14.5px;
                        border: 1px solid transparent;
                        transition: transform .15s ease, background .15s ease, border-color .15s ease;
                        white-space: nowrap;
                }

                .btn-primary {
                        background: var(--amber);
                        color: #FFFFFF;
                }

                .btn-primary:hover {
                        transform: translateY(-2px);
                        background: #8C121C;
                }

                .btn-ghost {
                        border-color: var(--border-hi);
                        color: var(--text-1);
                }

                .btn-ghost:hover {
                        border-color: var(--teal);
                        color: var(--teal);
                }

                /* ============================================================
                                                                                                                                           WAVEFORM RULE — signature divider motif used across sections
                                                                                                                                           ============================================================ */
                .wave-rule {
                        display: flex;
                        align-items: flex-end;
                        gap: 3px;
                        height: 22px;
                        opacity: .55;
                }

                .wave-rule span {
                        width: 3px;
                        background: var(--teal);
                        border-radius: 2px;
                        animation: wv 1.8s ease-in-out infinite;
                }

                .wave-rule span:nth-child(3n+2) {
                        background: var(--amber);
                }

                .wave-rule span:nth-child(3n) {
                        background: var(--gold);
                }

                @keyframes wv {

                        0%,
                        100% {
                                transform: scaleY(.3);
                        }

                        50% {
                                transform: scaleY(1);
                        }
                }

                /* ============================================================
                                                                                                                                           NAV
                                                                                                                                           ============================================================ */
                header {
                        position: sticky;
                        top: 0;
                        z-index: 100;
                        background: rgba(255, 255, 255, 0.9);
                        backdrop-filter: blur(10px);
                        border-bottom: 1px solid var(--border);
                }

                .nav {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        height: 90px;
                }

                .brand {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                }

                .brand-mark {
                        width: 38px;
                        height: 38px;
                        border-radius: 9px;
                        background: linear-gradient(135deg, var(--teal), #163E85);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        flex-shrink: 0;
                }

                .brand-mark svg {
                        width: 20px;
                        height: 20px;
                }

                .brand-text {
                        line-height: 1.25;
                }

                .brand-text .l1 {
                        font-family: var(--display);
                        font-weight: 700;
                        font-size: 15px;
                        letter-spacing: 0.01em;
                }

                .brand-text .l2 {
                        font-family: var(--mono);
                        font-size: 10.5px;
                        color: var(--text-3);
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                }

                .nav-links {
                        display: flex;
                        align-items: center;
                        gap: 34px;
                }

                .nav-links a:not(.btn) {
                        font-size: 14.5px;
                        font-weight: 500;
                        color: var(--text-2);
                        transition: color .2s ease;
                        position: relative;
                        padding-bottom: 4px;
                }

                .nav-links a:not(.btn)::after {
                        content: "";
                        position: absolute;
                        left: 0;
                        bottom: 0;
                        width: 100%;
                        height: 2px;
                        background: linear-gradient(90deg, var(--amber), var(--gold));
                        border-radius: 2px;
                        transform: scaleX(0);
                        transform-origin: right;
                        transition: transform .25s ease;
                }

                .nav-links a:not(.btn):hover {
                        color: var(--text-1);
                }

                .nav-links a:not(.btn):hover::after {
                        transform: scaleX(1);
                        transform-origin: left;
                }

                .nav-links a:not(.btn).active {
                        color: var(--text-1);
                }

                .nav-links a:not(.btn).active::after {
                        transform: scaleX(1);
                        transform-origin: left;
                }

                .nav-cta {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                }

                .nav-toggle {
                        display: none;
                        background: none;
                        border: none;
                        color: var(--text-1);
                }


                @media (max-width:960px) {
                        .nav-links {
                                position: fixed;
                                inset: 76px 0 0 0;
                                background: var(--bg);
                                flex-direction: column;
                                align-items: flex-start;
                                padding: 28px 24px;
                                gap: 22px;
                                transform: translateY(-8px);
                                opacity: 0;
                                pointer-events: none;
                                transition: opacity .2s ease, transform .2s ease;
                        }

                        .nav-links.open {
                                opacity: 1;
                                transform: translateY(0);
                                pointer-events: auto;
                        }

                        .nav-links a {
                                font-size: 18px;
                        }

                        .nav-toggle {
                                display: block;
                        }

                        .nav-cta .btn-ghost {
                                display: none;
                        }
                }

                /* ============================================================
                                                                                                                                           NOTICE TICKER
                                                                                                                                           ============================================================ */
                .ticker {
                        background: var(--surface);
                        border-bottom: 1px solid var(--border);
                        overflow: hidden;
                        white-space: nowrap;
                        position: relative;
                }

                .ticker::before,
                .ticker::after {
                        content: "";
                        position: absolute;
                        top: 0;
                        bottom: 0;
                        width: 60px;
                        z-index: 2;
                }

                .ticker::before {
                        left: 0;
                        background: linear-gradient(90deg, var(--surface), transparent);
                }

                .ticker::after {
                        right: 0;
                        background: linear-gradient(270deg, var(--surface), transparent);
                }

                .ticker-track {
                        display: inline-flex;
                        align-items: center;
                        gap: 48px;
                        padding: 11px 0;
                        animation: ticker 32s linear infinite;
                }

                .ticker-track span {
                        display: inline-flex;
                        align-items: center;
                        gap: 10px;
                        font-family: var(--mono);
                        font-size: 12.5px;
                        color: var(--text-2);
                }

                .ticker-track span b {
                        color: var(--amber);
                        font-weight: 600;
                }

                .ticker-track span::before {
                        content: "●";
                        color: var(--teal);
                        font-size: 8px;
                }

                @keyframes ticker {
                        from {
                                transform: translateX(0);
                        }

                        to {
                                transform: translateX(-50%);
                        }
                }

                /* ============================================================
                                                                                                                                           HERO
                                                                                                                                           ============================================================ */
                .hero {
                        position: relative;
                        padding: 120px 0 90px;
                        overflow: hidden;
                        background: radial-gradient(ellipse 900px 500px at 80% -10%, rgba(11, 44, 107, 0.06), transparent 60%);
                }

                .hero-grid {
                        display: grid;
                        grid-template-columns: 1.1fr 0.9fr;
                        gap: 64px;
                        align-items: center;
                }

                @media (max-width:960px) {
                        .hero-grid {
                                grid-template-columns: 1fr;
                                gap: 56px;
                        }
                }

                .hero h1 {
                        font-size: clamp(38px, 5.4vw, 64px);
                        line-height: 1.06;
                        margin-bottom: 22px;
                }

                .hero h1 .hl {
                        color: var(--teal);
                }

                .hero .lede {
                        font-size: 17.5px;
                        color: var(--text-2);
                        max-width: 520px;
                        margin-bottom: 34px;
                }

                .hero-actions {
                        display: flex;
                        gap: 14px;
                        flex-wrap: wrap;
                        margin-bottom: 44px;
                }

                .hero-stats {
                        display: flex;
                        gap: 36px;
                        flex-wrap: wrap;
                }

                .hero-stats .stat b {
                        font-family: var(--display);
                        font-size: 26px;
                        display: block;
                        color: var(--text-1);
                }

                .hero-stats .stat span {
                        font-family: var(--mono);
                        font-size: 11.5px;
                        color: var(--text-3);
                        text-transform: uppercase;
                        letter-spacing: .06em;
                }

                /* Hero waveform visual — the page's signature element */
                .hero-visual {
                        position: relative;
                        aspect-ratio: 1/1;
                        border-radius: 20px;
                        background: var(--surface);
                        border: 1px solid var(--border);
                        box-shadow: var(--shadow);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        overflow: hidden;
                }

                .hero-visual::before {
                        content: "";
                        position: absolute;
                        inset: 0;
                        background-image: linear-gradient(var(--border) 1px, transparent 1px), linear-gradient(90deg, var(--border) 1px, transparent 1px);
                        background-size: 28px 28px;
                        opacity: .35;
                }

                .eq {
                        display: flex;
                        align-items: center;
                        gap: 6px;
                        height: 56%;
                        z-index: 1;
                }

                .eq span {
                        width: 8px;
                        border-radius: 5px;
                        background: linear-gradient(180deg, var(--teal), rgba(11, 44, 107, 0.12));
                        animation: eqbar 1.4s ease-in-out infinite;
                }

                @keyframes eqbar {

                        0%,
                        100% {
                                transform: scaleY(var(--min));
                        }

                        50% {
                                transform: scaleY(var(--max));
                        }
                }

                .hero-visual-tag {
                        position: absolute;
                        bottom: 18px;
                        left: 18px;
                        right: 18px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        font-family: var(--mono);
                        font-size: 11px;
                        color: var(--text-3);
                }

                .rec-dot {
                        width: 7px;
                        height: 7px;
                        border-radius: 50%;
                        background: var(--amber);
                        animation: blink 1.6s ease-in-out infinite;
                }

                @keyframes blink {

                        0%,
                        100% {
                                opacity: 1;
                        }

                        50% {
                                opacity: .25;
                        }
                }

                /* ============================================================
                                                                                                                                           HIGHLIGHT / MEDIA CARDS
                                                                                                                                           ============================================================ */
                .hcards {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 18px;
                }

                @media (max-width:960px) {
                        .hcards {
                                grid-template-columns: repeat(2, 1fr);
                        }
                }

                @media (max-width:560px) {
                        .hcards {
                                grid-template-columns: 1fr;
                        }
                }

                .hcard {
                        border: 1px solid var(--border);
                        border-radius: var(--radius);
                        overflow: hidden;
                        background: var(--surface);
                        box-shadow: var(--shadow);
                        transition: box-shadow .2s ease, transform .2s ease;
                }

                .hcard:hover {
                        box-shadow: 0 4px 8px rgba(18, 32, 63, 0.06), 0 16px 32px rgba(18, 32, 63, 0.10);
                        transform: translateY(-3px);
                }

                .hcard-media {
                        aspect-ratio: 4/3;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        background: linear-gradient(135deg, var(--surface-hi), var(--bg-elevated));
                        position: relative;
                }

                .hcard-media svg {
                        width: 34px;
                        height: 34px;
                        opacity: .5;
                }

                .hcard-body {
                        padding: 16px 18px 18px;
                }

                .hcard-body .k {
                        font-family: var(--mono);
                        font-size: 11px;
                        color: var(--teal);
                        text-transform: uppercase;
                        letter-spacing: .06em;
                        margin-bottom: 6px;
                        display: block;
                }

                .hcard-body h4 {
                        font-size: 15px;
                        font-weight: 600;
                        line-height: 1.4;
                }

                /* ============================================================
                                                                                                                                           VISION / MISSION
                                                                                                                                           ============================================================ */
                .vm-grid {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 56px;
                }

                @media (max-width:900px) {
                        .vm-grid {
                                grid-template-columns: 1fr;
                                gap: 48px;
                        }
                }

                .vm-block h3 {
                        font-size: 24px;
                        margin-bottom: 14px;
                }

                .vm-block>p {
                        color: var(--text-2);
                        margin-bottom: 22px;
                }

                .vm-list {
                        display: flex;
                        flex-direction: column;
                        gap: 14px;
                }

                .vm-list li {
                        display: flex;
                        gap: 12px;
                        align-items: flex-start;
                        color: var(--text-2);
                        font-size: 14.5px;
                }

                .vm-list li svg {
                        flex-shrink: 0;
                        margin-top: 3px;
                        width: 16px;
                        height: 16px;
                        color: var(--teal);
                }

                /* ============================================================
                                                                                                                                           RESEARCH FOCUS / DELIVERABLES GRID
                                                                                                                                           ============================================================ */
                .focus-grid {
                        display: grid;
                        grid-template-columns: repeat(3, 1fr);
                        gap: 1px;
                        background: var(--border);
                        border: 1px solid var(--border);
                        border-radius: var(--radius);
                        overflow: hidden;
                }

                @media (max-width:900px) {
                        .focus-grid {
                                grid-template-columns: repeat(2, 1fr);
                        }
                }

                @media (max-width:560px) {
                        .focus-grid {
                                grid-template-columns: 1fr;
                        }
                }

                .focus-item {
                        background: var(--surface);
                        padding: 32px 28px;
                        transition: background .2s ease;
                }

                .focus-item:hover {
                        background: var(--teal-dim);
                }

                .focus-item .ic {
                        width: 40px;
                        height: 40px;
                        border-radius: 9px;
                        background: var(--teal-dim);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin-bottom: 18px;
                }

                .focus-item .ic svg {
                        width: 20px;
                        height: 20px;
                        color: var(--teal);
                }

                .focus-item h4 {
                        font-size: 16px;
                        margin-bottom: 8px;
                }

                .focus-item p {
                        font-size: 14px;
                        color: var(--text-2);
                }

                /* ============================================================
                                                                                                                                           ACHIEVEMENTS / PUBLICATIONS FEED
                                                                                                                                           ============================================================ */
                .feed {
                        display: flex;
                        flex-direction: column;
                }

                .feed-item {
                        display: grid;
                        grid-template-columns: 120px 1fr auto;
                        gap: 24px;
                        align-items: center;
                        padding: 22px 0;
                        border-top: 1px solid var(--border);
                }

                .feed-item:last-child {
                        border-bottom: 1px solid var(--border);
                }

                @media (max-width:700px) {
                        .feed-item {
                                grid-template-columns: 1fr;
                                gap: 8px;
                        }
                }

                .feed-tag {
                        font-family: var(--mono);
                        font-size: 11.5px;
                        color: var(--amber);
                        text-transform: uppercase;
                        letter-spacing: .05em;
                }

                .feed-text h4 {
                        font-size: 15.5px;
                        font-weight: 600;
                        margin-bottom: 4px;
                }

                .feed-text p {
                        font-size: 13.5px;
                        color: var(--text-2);
                }

                .feed-date {
                        font-family: var(--mono);
                        font-size: 12px;
                        color: var(--text-3);
                        white-space: nowrap;
                }

                /* ============================================================
                                                                                                                                           EVENTS
                                                                                                                                           ============================================================ */
                .ev-grid {
                        display: grid;
                        grid-template-columns: repeat(3, 1fr);
                        gap: 20px;
                }

                @media (max-width:900px) {
                        .ev-grid {
                                grid-template-columns: repeat(2, 1fr);
                        }
                }

                @media (max-width:560px) {
                        .ev-grid {
                                grid-template-columns: 1fr;
                        }
                }

                .ev-card {
                        border: 1px solid var(--border);
                        border-top: 3px solid var(--gold);
                        border-radius: var(--radius);
                        overflow: hidden;
                        background: var(--surface);
                        box-shadow: var(--shadow);
                }

                .ev-date-strip {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 14px 18px;
                        background: var(--surface-hi);
                        font-family: var(--mono);
                        font-size: 11.5px;
                        color: var(--text-2);
                }

                .ev-body {
                        padding: 20px 18px 24px;
                }

                .ev-body h4 {
                        font-size: 15.5px;
                        margin-bottom: 8px;
                }

                .ev-body p {
                        font-size: 13.5px;
                        color: var(--text-2);
                }

                /* ============================================================
                                                                                                                                           INFRASTRUCTURE STRIP
                                                                                                                                           ============================================================ */
                .infra-grid {
                        display: grid;
                        grid-template-columns: 1.4fr 1fr 1fr;
                        grid-template-rows: 180px 180px;
                        gap: 14px;
                }

                .infra-grid>div:nth-child(1) {
                        grid-row: span 2;
                }

                @media (max-width:800px) {
                        .infra-grid {
                                grid-template-columns: 1fr 1fr;
                                grid-template-rows: 140px 140px 140px;
                        }

                        .infra-grid>div:nth-child(1) {
                                grid-row: span 1;
                        }
                }

                .infra-tile {
                        border-radius: var(--radius);
                        border: 1px solid var(--border);
                        background: linear-gradient(135deg, var(--surface), var(--bg-elevated));
                        display: flex;
                        align-items: flex-end;
                        padding: 16px;
                        position: relative;
                        overflow: hidden;
                }

                .infra-tile span {
                        font-family: var(--mono);
                        font-size: 11.5px;
                        color: var(--text-2);
                        z-index: 1;
                }

                .infra-tile::after {
                        content: "";
                        position: absolute;
                        inset: 0;
                        background-image: linear-gradient(var(--border) 1px, transparent 1px), linear-gradient(90deg, var(--border) 1px, transparent 1px);
                        background-size: 22px 22px;
                        opacity: .3;
                }

                /* ============================================================
                                                                                                                                           PARTNER LOGOS
                                                                                                                                           ============================================================ */
                .partners {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 14px;
                }

                .partner-chip {
                        flex: 1 1 180px;
                        height: 74px;
                        border: 1px solid var(--border);
                        border-radius: var(--radius);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-family: var(--mono);
                        font-size: 12px;
                        color: var(--text-3);
                        background: var(--bg-elevated);
                        letter-spacing: .03em;
                }

                /* ============================================================
                                                                                                                                           TEAM
                                                                                                                                           ============================================================ */
                .team-grid {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 22px;
                }

                @media (max-width:900px) {
                        .team-grid {
                                grid-template-columns: repeat(2, 1fr);
                        }
                }

                @media (max-width:560px) {
                        .team-grid {
                                grid-template-columns: 1fr 1fr;
                                gap: 16px;
                        }
                }

                .team-card {
                        text-align: left;
                }

                .team-photo {
                        aspect-ratio: 1/1;
                        border-radius: var(--radius);
                        margin-bottom: 14px;
                        background: linear-gradient(150deg, var(--surface-hi), var(--bg-elevated));
                        border: 1px solid var(--border);
                        box-shadow: var(--shadow);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                }

                .team-photo svg {
                        width: 34px;
                        height: 34px;
                        color: var(--text-3);
                }

                .team-card h4 {
                        font-size: 15px;
                        margin-bottom: 3px;
                }

                .team-card .role {
                        font-family: var(--mono);
                        font-size: 11.5px;
                        color: var(--gold);
                        text-transform: uppercase;
                        letter-spacing: .04em;
                }

                /* ============================================================
                                                                                                                                           CTA BAND
                                                                                                                                           ============================================================ */
                .cta-band {
                        border-radius: 20px;
                        padding: 64px 48px;
                        text-align: center;
                        background: radial-gradient(ellipse 700px 300px at 50% 0%, var(--gold-dim), transparent 70%), var(--surface);
                        border: 1px solid var(--border);
                        box-shadow: var(--shadow);
                }

                .cta-band h2 {
                        font-size: clamp(26px, 3.2vw, 36px);
                        margin-bottom: 14px;
                }

                .cta-band p {
                        color: var(--text-2);
                        max-width: 520px;
                        margin: 0 auto 30px;
                }

                .cta-actions {
                        display: flex;
                        gap: 14px;
                        justify-content: center;
                        flex-wrap: wrap;
                }

                /* ============================================================
                                                                                                                                           FOOTER
                                                                                                                                           ============================================================ */
                footer {
                        border-top: 1px solid var(--border);
                        background: var(--bg-elevated);
                        padding: 64px 0 28px;
                }

                .foot-grid {
                        display: grid;
                        grid-template-columns: 1.6fr repeat(3, 1fr);
                        gap: 40px;
                        margin-bottom: 52px;
                }

                @media (max-width:800px) {
                        .foot-grid {
                                grid-template-columns: 1fr 1fr;
                        }
                }

                .foot-brand p {
                        color: var(--text-2);
                        font-size: 14px;
                        margin-top: 14px;
                        max-width: 280px;
                }

                .foot-col h5 {
                        font-family: var(--mono);
                        font-size: 11.5px;
                        text-transform: uppercase;
                        letter-spacing: .06em;
                        color: var(--text-3);
                        margin-bottom: 16px;
                }

                .foot-col ul {
                        display: flex;
                        flex-direction: column;
                        gap: 11px;
                }

                .foot-col a {
                        font-size: 14px;
                        color: var(--text-2);
                        transition: color .15s ease;
                }

                .foot-col a:hover {
                        color: var(--teal);
                }

                .foot-bottom {
                        border-top: 1px solid var(--border);
                        padding-top: 24px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 14px;
                }

                .foot-bottom p {
                        font-size: 12.5px;
                        color: var(--text-3);
                }

                .foot-social {
                        display: flex;
                        gap: 14px;
                }

                .foot-social a {
                        width: 34px;
                        height: 34px;
                        border: 1px solid var(--border);
                        border-radius: 8px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: var(--text-2);
                }

                .foot-social a:hover {
                        border-color: var(--teal);
                        color: var(--teal);
                }

                /* reveal-on-scroll */
                .reveal {
                        opacity: 0;
                        transform: translateY(16px);
                        transition: opacity .6s ease, transform .6s ease;
                }

                .reveal.in {
                        opacity: 1;
                        transform: translateY(0);
                }
        </style>
        </head>

        <body>

                <!-- ============================================================
                                                                                                                                             HEADER / NAV
                                                                                                                                             ============================================================ -->
                <header>
                        <div class="wrap nav">
                                <a href="#top" class="brand">
                                        <span class="brand-mark">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"
                                                        stroke-linecap="round">
                                                        <path d="M4 12h2l2-7 3 14 3-10 2 5h4" />
                                                </svg>
                                        </span>
                                        <span class="brand-text">
                                                <span class="l1">MITS</span>
                                                <span class="l2" style="color:#A10000;">
                                                        <b>Centre of Excellence · Speech AI</b>
                                                </span>
                                        </span>
                                </a>

                                <nav class="nav-links" id="navLinks">
                                        <a href="#about">About</a>
                                        <a href="#research">Research Focus</a>
                                        <a href="#achievements">Publications</a>
                                        <a href="#events">Events</a>
                                        <a href="#infrastructure">Infrastructure</a>
                                        <a href="#team">Team</a>
                                        <a href="#contact">Contact Us</a>
                                </nav>

                                <div class="nav-cta">
                                        <!-- <a href="#contact" class="btn btn-ghost">Collaborate With Us</a>
                                                                                                                                                <a href="#contact" class="btn btn-primary">Contact Us</a> -->
                                        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu"
                                                aria-expanded="false">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                        <path d="M3 6h18M3 12h18M3 18h18" />
                                                </svg>
                                        </button>
                                </div>
                        </div>

                        <div class="ticker">
                                <div class="ticker-track" id="tickerTrack">
                                        <span><b>NOTICE&nbsp;</b> Applications open for the Winter Speech-AI Research Internship
                                                2026</span>
                                        <span><b>NOTICE&nbsp;</b> New multilingual ASR dataset for Indian languages
                                                released</span>
                                        <span><b>NOTICE&nbsp;</b> Consultancy project with a regional telecom on IVR voicebots
                                                completed</span>
                                        <span><b>NOTICE&nbsp;</b> 2 patents filed on low-resource text-to-speech
                                                synthesis</span>
                                        <span><b>NOTICE&nbsp;</b> Centre secures seed grant for accessibility-focused voice
                                                technology</span>
                                </div>
                        </div>
                </header>

                <main id="top">

                        <!-- ============================================================
                                                                                                                                             HERO
                                                                                                                                             ============================================================ -->
                        <section class="hero">
                                <div class="wrap hero-grid">
                                        <div>
                                                <div class="eyebrow">Centre of Excellence · Established 2024</div>
                                                <h1>Teaching machines to <span class="hl">listen, understand</span> and speak
                                                        back.</h1>
                                                <p class="lede">The Centre of Excellence in Speech AI at MITS advances research,
                                                        innovation and consultancy in automatic speech recognition,
                                                        text-to-speech, speaker identification and multilingual voice technology
                                                        — with a focus on Indian languages and accessibility.</p>
                                                <div class="hero-actions">
                                                        <a href="#research" class="btn btn-primary">Explore Our Research</a>
                                                        <a href="#contact" class="btn btn-ghost">Partner With Us</a>
                                                </div>
                                                <div class="hero-stats">
                                                        <div class="stat"><b>12+</b><span>Languages Covered</span></div>
                                                        <div class="stat"><b>18</b><span>Publications</span></div>
                                                        <div class="stat"><b>6</b><span>Industry Projects</span></div>
                                                        <div class="stat"><b>3</b><span>Patents Filed</span></div>
                                                </div>
                                        </div>

                                        <div class="hero-visual reveal">
                                                <div class="eq" id="heroEq"></div>
                                                <div class="hero-visual-tag">
                                                        <!-- <span>waveform_sample.wav</span>
                                                                                                                <span style="display:flex; align-items:center; gap:6px;"><span
                                                                                                                                class="rec-dot"></span> LIVE INFERENCE</span> -->
                                                </div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             HIGHLIGHTS
                                                                                                                                             ============================================================ -->
                        <section class="section" id="highlights">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Highlights</div>
                                                        <h2>Recent moments from the centre</h2>
                                                </div>
                                                <a href="#" class="btn btn-ghost">View All</a>
                                        </div>

                                        <div class="hcards reveal">
                                                <div class="hcard">
                                                        <div class="hcard-media"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.6">
                                                                        <path d="M4 12h2l2-7 3 14 3-10 2 5h4" />
                                                                </svg></div>
                                                        <div class="hcard-body"><span class="k">Research</span>
                                                                <h4>Low-resource ASR for regional dialects reaches 94% accuracy
                                                                </h4>
                                                        </div>
                                                </div>
                                                <div class="hcard">
                                                        <div class="hcard-media"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.6">
                                                                        <circle cx="12" cy="12" r="9" />
                                                                        <path d="M8 12a4 4 0 018 0" />
                                                                </svg></div>
                                                        <div class="hcard-body"><span class="k">Workshop</span>
                                                                <h4>Hands-on workshop on neural text-to-speech systems</h4>
                                                        </div>
                                                </div>
                                                <div class="hcard">
                                                        <div class="hcard-media"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.6">
                                                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                                                        <path d="M8 9h8M8 13h5" />
                                                                </svg></div>
                                                        <div class="hcard-body"><span class="k">Consultancy</span>
                                                                <h4>Voicebot deployment for a regional healthcare provider</h4>
                                                        </div>
                                                </div>
                                                <div class="hcard">
                                                        <div class="hcard-media"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.6">
                                                                        <path d="M12 3v6M8 7l4 4 4-4" />
                                                                        <rect x="4" y="13" width="16" height="7" rx="1.5" />
                                                                </svg></div>
                                                        <div class="hcard-body"><span class="k">Grant</span>
                                                                <h4>Centre secures research grant under a national AI mission
                                                                </h4>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             VISION / MISSION
                                                                                                                                             ============================================================ -->
                        <section class="section alt" id="about">
                                <div class="wrap vm-grid">
                                        <div class="vm-block reveal">
                                                <div class="eyebrow">Our Vision</div>
                                                <h3>A regional hub for voice-first AI research</h3>
                                                <p>To establish the Centre of Excellence in Speech AI at MITS as a leading hub
                                                        for research, innovation and consultancy in voice and speech
                                                        technologies — building systems that understand India's linguistic
                                                        diversity and make technology accessible through the human voice.</p>
                                                <ul class="vm-list">
                                                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path d="M20 6L9 17l-5-5" />
                                                                </svg>Position MITS as a leader in speech and voice AI research.
                                                        </li>
                                                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path d="M20 6L9 17l-5-5" />
                                                                </svg>Build inclusive voice technology for India's regional
                                                                languages.</li>
                                                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path d="M20 6L9 17l-5-5" />
                                                                </svg>Bridge academia, industry and government through applied
                                                                research.</li>
                                                </ul>
                                        </div>

                                        <div class="vm-block reveal">
                                                <div class="eyebrow">Our Mission</div>
                                                <h3>Research, capacity-building and real deployment</h3>
                                                <p>We accelerate speech-AI adoption by advancing applied research, enabling
                                                        consultancy, and building capacity among students, faculty and industry
                                                        partners across ASR, TTS, speaker recognition and conversational AI.</p>
                                                <ul class="vm-list">
                                                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path d="M20 6L9 17l-5-5" />
                                                                </svg>Advance applied R&D in low-resource and multilingual
                                                                speech AI.</li>
                                                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path d="M20 6L9 17l-5-5" />
                                                                </svg>Deliver consultancy and deployable voice solutions for
                                                                industry.</li>
                                                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path d="M20 6L9 17l-5-5" />
                                                                </svg>Train students and faculty through hackathons and
                                                                mentorship.</li>
                                                </ul>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             RESEARCH FOCUS AREAS
                                                                                                                                             ============================================================ -->
                        <section class="section" id="research">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Research Focus</div>
                                                        <h2>What we build and study</h2>
                                                </div>
                                                <p>Six core areas anchor our research agenda, from foundational speech modelling
                                                        to deployed voice products.</p>
                                        </div>

                                        <div class="focus-grid reveal">
                                                <div class="focus-item">
                                                        <div class="ic"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8">
                                                                        <path
                                                                                d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z" />
                                                                        <path d="M19 10v2a7 7 0 01-14 0v-2M12 19v4" />
                                                                </svg></div>
                                                        <h4>Automatic Speech Recognition</h4>
                                                        <p>Robust ASR models for noisy, code-mixed and low-resource Indian
                                                                language speech.</p>
                                                </div>
                                                <div class="focus-item">
                                                        <div class="ic"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8">
                                                                        <path d="M4 12h2l2-7 3 14 3-10 2 5h4" />
                                                                </svg></div>
                                                        <h4>Text-to-Speech Synthesis</h4>
                                                        <p>Natural, expressive neural TTS voices across multiple regional
                                                                languages and dialects.</p>
                                                </div>
                                                <div class="focus-item">
                                                        <div class="ic"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8">
                                                                        <circle cx="12" cy="8" r="4" />
                                                                        <path d="M4 21v-1a8 8 0 0116 0v1" />
                                                                </svg></div>
                                                        <h4>Speaker Identification</h4>
                                                        <p>Voice biometrics and speaker verification for secure, low-friction
                                                                authentication.</p>
                                                </div>
                                                <div class="focus-item">
                                                        <div class="ic"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8">
                                                                        <path
                                                                                d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
                                                                </svg></div>
                                                        <h4>Conversational &amp; Dialogue AI</h4>
                                                        <p>Task-oriented voice assistants and IVR systems for healthcare,
                                                                banking and public services.</p>
                                                </div>
                                                <div class="focus-item">
                                                        <div class="ic"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8">
                                                                        <path d="M9 18V5l12-2v13" />
                                                                        <circle cx="6" cy="18" r="3" />
                                                                        <circle cx="18" cy="16" r="3" />
                                                                </svg></div>
                                                        <h4>Voice Cloning &amp; Conversion</h4>
                                                        <p>Few-shot voice cloning research, with attention to consent and
                                                                responsible use.</p>
                                                </div>
                                                <div class="focus-item">
                                                        <div class="ic"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8">
                                                                        <path d="M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                                                        <path
                                                                                d="M2 12h20M12 2a15 15 0 010 20 15 15 0 010-20z" />
                                                                </svg></div>
                                                        <h4>Accessibility &amp; Inclusion</h4>
                                                        <p>Voice interfaces for visually impaired and low-literacy users across
                                                                regional languages.</p>
                                                </div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             ACHIEVEMENTS / PUBLICATIONS
                                                                                                                                             ============================================================ -->
                        <section class="section alt" id="achievements">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Achievements</div>
                                                        <h2>Publications &amp; recognitions</h2>
                                                </div>
                                                <a href="#" class="btn btn-ghost">All Publications</a>
                                        </div>

                                        <div class="feed reveal">
                                                <div class="feed-item">
                                                        <span class="feed-tag">Journal</span>
                                                        <div class="feed-text">
                                                                <h4>Low-Resource ASR for Code-Mixed Telugu-English Speech</h4>
                                                                <p>Published in a peer-reviewed international journal on speech
                                                                        and language processing.</p>
                                                        </div>
                                                        <span class="feed-date">Jul 2026</span>
                                                </div>
                                                <div class="feed-item">
                                                        <span class="feed-tag">Patent</span>
                                                        <div class="feed-text">
                                                                <h4>System for Real-Time Multilingual Voice Transcription</h4>
                                                                <p>Patent filed for an on-device transcription pipeline
                                                                        supporting five Indian languages.</p>
                                                        </div>
                                                        <span class="feed-date">May 2026</span>
                                                </div>
                                                <div class="feed-item">
                                                        <span class="feed-tag">Conference</span>
                                                        <div class="feed-text">
                                                                <h4>Expressive Neural TTS for Regional News Reading</h4>
                                                                <p>Presented at a national conference on speech and audio signal
                                                                        processing.</p>
                                                        </div>
                                                        <span class="feed-date">Mar 2026</span>
                                                </div>
                                                <div class="feed-item">
                                                        <span class="feed-tag">Award</span>
                                                        <div class="feed-text">
                                                                <h4>Best Paper Award — Student Speech Processing Track</h4>
                                                                <p>Recognized for work on speaker diarization in multi-speaker
                                                                        classroom recordings.</p>
                                                        </div>
                                                        <span class="feed-date">Jan 2026</span>
                                                </div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             EVENTS
                                                                                                                                             ============================================================ -->
                        <section class="section" id="events">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Upcoming Events</div>
                                                        <h2>Workshops, talks &amp; programs</h2>
                                                </div>
                                                <a href="#" class="btn btn-ghost">Full Calendar</a>
                                        </div>

                                        <div class="ev-grid reveal">
                                                <div class="ev-card">
                                                        <div class="ev-date-strip"><span>18–20 SEP
                                                                        2026</span><span>OFFLINE</span></div>
                                                        <div class="ev-body">
                                                                <h4>Speech AI Summer School</h4>
                                                                <p>Three-day intensive on ASR, TTS and speaker recognition for
                                                                        students and faculty.</p>
                                                        </div>
                                                </div>
                                                <div class="ev-card">
                                                        <div class="ev-date-strip"><span>04 OCT 2026</span><span>ONLINE</span>
                                                        </div>
                                                        <div class="ev-body">
                                                                <h4>Industry Talk: Voicebots at Scale</h4>
                                                                <p>A practitioner's session on deploying multilingual IVR
                                                                        systems in production.</p>
                                                        </div>
                                                </div>
                                                <div class="ev-card">
                                                        <div class="ev-date-strip"><span>21 NOV 2026</span><span>OFFLINE</span>
                                                        </div>
                                                        <div class="ev-body">
                                                                <h4>Hackathon: Voice for Accessibility</h4>
                                                                <p>A 24-hour build sprint on assistive voice interfaces for
                                                                        underserved communities.</p>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             INFRASTRUCTURE
                                                                                                                                             ============================================================ -->
                        <section class="section alt" id="infrastructure">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Infrastructure</div>
                                                        <h2>Facilities behind the research</h2>
                                                </div>
                                        </div>
                                        <div class="infra-grid reveal">
                                                <div class="infra-tile"><span>GPU Compute Cluster</span></div>
                                                <div class="infra-tile"><span>Acoustic Recording Studio</span></div>
                                                <div class="infra-tile"><span>Speech Corpus Archive</span></div>
                                                <div class="infra-tile"><span>Listening &amp; Evaluation Lab</span></div>
                                                <div class="infra-tile"><span>Edge Device Testbed</span></div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             PARTNERS
                                                                                                                                             ============================================================ -->
                        <section class="section" id="partners">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Collaborations</div>
                                                        <h2>Industry &amp; academic partners</h2>
                                                </div>
                                        </div>
                                        <div class="partners reveal">
                                                <div class="partner-chip">PARTNER LOGO</div>
                                                <div class="partner-chip">PARTNER LOGO</div>
                                                <div class="partner-chip">PARTNER LOGO</div>
                                                <div class="partner-chip">PARTNER LOGO</div>
                                                <div class="partner-chip">PARTNER LOGO</div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             TEAM
                                                                                                                                             ============================================================ -->
                        <section class="section alt" id="team">
                                <div class="wrap">
                                        <div class="section-head reveal">
                                                <div>
                                                        <div class="eyebrow">Our Team</div>
                                                        <h2>People behind the centre</h2>
                                                </div>
                                                <a href="#" class="btn btn-ghost">Meet the Full Team</a>
                                        </div>

                                        <div class="team-grid reveal">
                                                <div class="team-card">
                                                        <div class="team-photo"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.5">
                                                                        <circle cx="12" cy="8" r="4" />
                                                                        <path d="M4 21v-1a8 8 0 0116 0v1" />
                                                                </svg></div>
                                                        <h4>Dr. Faculty Name</h4><span class="role">Centre Coordinator</span>
                                                </div>
                                                <div class="team-card">
                                                        <div class="team-photo"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.5">
                                                                        <circle cx="12" cy="8" r="4" />
                                                                        <path d="M4 21v-1a8 8 0 0116 0v1" />
                                                                </svg></div>
                                                        <h4>Dr. Faculty Name</h4><span class="role">ASR &amp; NLP Lead</span>
                                                </div>
                                                <div class="team-card">
                                                        <div class="team-photo"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.5">
                                                                        <circle cx="12" cy="8" r="4" />
                                                                        <path d="M4 21v-1a8 8 0 0116 0v1" />
                                                                </svg></div>
                                                        <h4>Dr. Faculty Name</h4><span class="role">TTS &amp; Signal
                                                                Processing</span>
                                                </div>
                                                <div class="team-card">
                                                        <div class="team-photo"><svg viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.5">
                                                                        <circle cx="12" cy="8" r="4" />
                                                                        <path d="M4 21v-1a8 8 0 0116 0v1" />
                                                                </svg></div>
                                                        <h4>Mr./Ms. Faculty Name</h4><span class="role">Research
                                                                Associate</span>
                                                </div>
                                        </div>
                                </div>
                        </section>

                        <!-- ============================================================
                                                                                                                                             CTA / CONTACT
                                                                                                                                             ============================================================ -->
                        <section class="section" id="contact">
                                <div class="wrap">
                                        <div class="cta-band reveal">
                                                <div class="wave-rule" style="justify-content:center; margin-bottom:22px;">
                                                        <span style="height:8px; animation-delay:0s;"></span><span
                                                                style="height:16px; animation-delay:.1s;"></span><span
                                                                style="height:22px; animation-delay:.2s;"></span><span
                                                                style="height:14px; animation-delay:.3s;"></span><span
                                                                style="height:20px; animation-delay:.4s;"></span><span
                                                                style="height:10px; animation-delay:.5s;"></span>
                                                </div>
                                                <h2>Want to collaborate with the Centre?</h2>
                                                <p>We partner with industry, government bodies and research institutions on
                                                        applied speech-AI projects, consultancy and joint publications.</p>
                                                <div class="cta-actions">
                                                        <a href="mailto:speechai.coe@mits.ac.in" class="btn btn-primary">Email
                                                                the Centre</a>
                                                        <a href="#" class="btn btn-ghost">Download Brochure</a>
                                                </div>
                                        </div>
                                </div>
                        </section>

                </main>

                <!-- ============================================================
                                                                                                                                             FOOTER
                                                                                                                                             ============================================================ -->
                <footer>
                        <div class="wrap">
                                <div class="foot-grid">
                                        <div class="foot-brand">
                                                <a href="#top" class="brand">
                                                        <span class="brand-mark">
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF"
                                                                        stroke-width="2" stroke-linecap="round">
                                                                        <path d="M4 12h2l2-7 3 14 3-10 2 5h4" />
                                                                </svg>
                                                        </span>
                                                        <span class="brand-text">
                                                                <span class="l1">MITS</span>
                                                                <span class="l2">Centre of Excellence · Speech AI</span>
                                                        </span>
                                                </a>
                                                <p>Advancing research, innovation and consultancy in speech and voice
                                                        technologies for India's linguistic landscape.</p>
                                        </div>
                                        <div class="foot-col">
                                                <h5>Explore</h5>
                                                <ul>
                                                        <li><a href="#about">About the Centre</a></li>
                                                        <li><a href="#research">Research Focus</a></li>
                                                        <li><a href="#events">Events</a></li>
                                                        <li><a href="#team">Our Team</a></li>
                                                </ul>
                                        </div>
                                        <div class="foot-col">
                                                <h5>Resources</h5>
                                                <ul>
                                                        <li><a href="#">Publications</a></li>
                                                        <li><a href="#">Patents</a></li>
                                                        <li><a href="#">Datasets</a></li>
                                                        <li><a href="#">Newsletter</a></li>
                                                </ul>
                                        </div>
                                        <div class="foot-col">
                                                <h5>Contact</h5>
                                                <ul>
                                                        <li><a href="mailto:speechai.coe@mits.ac.in">speechai.coe@mits.ac.in</a>
                                                        </li>
                                                        <li><a href="#">MITS Campus, Madanapalle</a></li>
                                                        <li><a href="#">Collaborate With Us</a></li>
                                                </ul>
                                        </div>
                                </div>
                                <div class="foot-bottom">
                                        <p>&copy; 2026 MITS — Centre of Excellence in Speech AI. All rights reserved.</p>
                                        <div class="foot-social">
                                                <a href="#" aria-label="LinkedIn"><svg width="15" height="15"
                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="2">
                                                                <rect x="2" y="9" width="4" height="12" />
                                                                <circle cx="4" cy="4" r="2" />
                                                                <path d="M10 9v12M10 13a4 4 0 018 0v8" />
                                                        </svg></a>
                                                <a href="#" aria-label="YouTube"><svg width="15" height="15" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2">
                                                                <rect x="2" y="5" width="20" height="14" rx="3" />
                                                                <path d="M10 9l6 3-6 3z" fill="currentColor" stroke="none" />
                                                        </svg></a>
                                                <a href="#" aria-label="Twitter/X"><svg width="15" height="15"
                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path d="M4 4l16 16M20 4L4 20" />
                                                        </svg></a>
                                        </div>
                                </div>
                        </div>
                </footer>

                <script>
                        // Mobile nav toggle
                        const navToggle = document.getElementById('navToggle');
                        const navLinks = document.getElementById('navLinks');
                        navToggle.addEventListener('click', () => {
                                const open = navLinks.classList.toggle('open');
                                navToggle.setAttribute('aria-expanded', open);
                        });
                        navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
                                navLinks.classList.remove('open');
                                navToggle.setAttribute('aria-expanded', false);
                        }));

                        // Duplicate ticker content for seamless loop
                        const track = document.getElementById('tickerTrack');
                        track.innerHTML += track.innerHTML;

                        // Build hero equalizer bars with randomized heights/timing
                        const eq = document.getElementById('heroEq');
                        const bars = 22;
                        for (let i = 0; i < bars; i++) {
                                const bar = document.createElement('span');
                                const h = 20 + Math.random() * 80;
                                const min = 0.25 + Math.random() * 0.25;
                                bar.style.height = h + '%';
                                bar.style.setProperty('--min', min);
                                bar.style.setProperty('--max', 1);
                                bar.style.animationDelay = (Math.random() * 1.4).toFixed(2) + 's';
                                bar.style.animationDuration = (1 + Math.random() * 0.9).toFixed(2) + 's';
                                eq.appendChild(bar);
                        }

                        // Scroll reveal
                        const io = new IntersectionObserver((entries) => {
                                entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
                        }, { threshold: 0.12 });
                        document.querySelectorAll('.reveal').forEach(el => io.observe(el));
                </script>

        </body>

        </html>

@endsection