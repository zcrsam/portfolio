<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Student Portfolio - 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0f0f10;
            --secondary: #0b0b0c;
            --accent: #d4af37; /* gold */
            --accent-light: #f0c85a;
            --accent-alt: #b789f2; /* purple accent */
            --text: #e7e6e6;
            --text-dark: #bfbdbd;
            --muted: #8b8890;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            background: radial-gradient(ellipse at 10% 10%, rgba(212,175,55,0.03), transparent), radial-gradient(ellipse at 90% 90%, rgba(183,137,242,0.02), transparent), #070707;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(107, 181, 131, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        /* Header & Navigation */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            gap: 10px;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
        }

        .logo svg { fill: var(--accent); width: 28px; height: 28px; }
        .resume-btn {
            padding: 8px 18px;
            border-radius: 22px;
            border: 1.5px solid rgba(212,175,55,0.85);
            color: var(--text);
            background: transparent;
            font-weight: 600;
        }

        .resume-btn:hover { background: rgba(212,175,55,0.08); color: var(--accent); }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 10px rgba(212, 175, 55, 0.3); }
            50% { text-shadow: 0 0 20px rgba(212, 175, 55, 0.6); }
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
            flex-wrap: wrap;
            font-size: 13px;
        }

        nav a {
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            padding: 5px 0;
        }

        nav a:hover, nav a.active {
            color: var(--accent);
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        nav a:hover::after, nav a.active::after {
            width: 100%;
        }

        /* Sections */
        section {
            padding: 80px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #hero { animation-delay: 0.2s; }
        #about { animation-delay: 0.1s; }
        #skills { animation-delay: 0.1s; }
        #projects { animation-delay: 0.1s; }
        #education { animation-delay: 0.1s; }
        #contact { animation-delay: 0.1s; }

        .section-content {
            width: 100%;
        }

        h1 { margin-bottom: 20px; }

        .hero-title {
            font-family: 'Cinzel', serif;
            font-weight: 900;
            font-size: 5.2rem;
            line-height: 0.9;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .hero-title .gold { background: linear-gradient(90deg, var(--accent), var(--accent-light)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-title .purple { background: linear-gradient(90deg, var(--accent-alt), #e6c76b); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        h2 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: var(--accent);
            position: relative;
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--success));
            animation: slideRight 0.8s ease-out;
        }

        @keyframes slideRight {
            from {
                width: 0;
            }
            to {
                width: 100px;
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h3 {
            font-size: 1.5rem;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .button-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeIn 1.2s ease-out 0.7s both;
        }

        button, .btn {
            padding: 12px 30px;
            border: 2px solid rgba(255,255,255,0.06);
            background: transparent;
            color: var(--text);
            cursor: pointer;
            font-size: 1rem;
            border-radius: 8px;
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        button:hover, .btn:hover {
            background: var(--accent);
            color: var(--primary);
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.4);
            transform: translateY(-3px);
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--accent), var(--accent-light));
            color: #0b0b0c;
            border: none;
            box-shadow: 0 8px 30px rgba(212,175,55,0.18);
        }

        .btn-outline {
            border: 1px solid rgba(255,255,255,0.06);
            background: transparent;
            color: var(--text);
        }

        /* About Section */
        .about-label {
            color: var(--accent);
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 520px 1fr;
            gap: 40px;
            margin-top: 40px;
            align-items: center;
        }

        .about-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02));
            border: 1px solid rgba(255,255,255,0.03);
            padding: 0;
            border-radius: 18px;
            overflow: visible;
            position: relative;
            box-shadow: 0 18px 60px rgba(0,0,0,0.6);
            transform: rotate(-3deg);
        }

        .about-card img { width: 100%; display:block; border-radius:14px; border:4px solid rgba(212,175,55,0.08); }

        .about-card::after {
            content: '';
            position: absolute;
            inset: -10px;
            border-radius: 20px;
            border: 2px solid rgba(212,175,55,0.22);
            pointer-events: none;
            transform: rotate(-3deg);
        }

        .grad-badge {
            position: absolute;
            bottom: -22px;
            right: 18px;
            background: rgba(12,12,12,0.98);
            color: var(--accent);
            border: 2px solid rgba(212,175,55,0.35);
            padding: 14px 16px;
            border-radius: 12px;
            text-align: center;
            font-family: 'Cinzel', serif;
            box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            min-width: 86px;
        }

        .grad-badge .year { font-size: 1.35rem; font-weight: 800; color: var(--accent); }
        .grad-badge .label { font-size: 0.65rem; color: var(--text-dark); letter-spacing: 2px; margin-top: 4px; }

        .about-details {
            padding: 8px 0 0 0;
        }

        .about-right-title {
            font-family: 'Cinzel', serif;
            font-size: 2.4rem;
            line-height: 0.95;
            letter-spacing: -0.6px;
            margin-bottom: 20px;
        }

        .info-row { display:flex; gap:18px; flex-wrap:wrap; margin-top:18px; }

        .info-box { display:flex; gap:12px; align-items:center; background:rgba(255,255,255,0.02); padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.03); min-width:220px; }

        .info-icon { width:44px; height:44px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:1.05rem; color:var(--text); }
        .icon-edu { background: linear-gradient(180deg, rgba(212,175,55,0.12), rgba(212,175,55,0.04)); border:1px solid rgba(212,175,55,0.14); }
        .icon-goal { background: linear-gradient(180deg, rgba(183,137,242,0.12), rgba(183,137,242,0.04)); border:1px solid rgba(183,137,242,0.12); }

        .info-box strong { display:block; color:var(--accent); font-size:0.95rem; }
        .info-box small { display:block; color:var(--muted); font-size:0.9rem; margin-top:4px; }

        .about-card:nth-child(1) { animation-delay: 0.2s; }
        .about-card:nth-child(2) { animation-delay: 0.4s; }
        .about-card:nth-child(3) { animation-delay: 0.6s; }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .about-card:hover {
            border-color: var(--accent);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
            transform: translateY(-5px);
        }

        .about-card h3 {
            margin-bottom: 15px;
        }

        .about-card p {
            color: var(--text-dark);
            line-height: 1.8;
        }

        /* Skills Section */
        .skills-header { text-align:center; margin-bottom: 30px; }
        .skills-sub { color: var(--accent); font-weight:700; letter-spacing:3px; font-size:0.85rem; margin-bottom:8px; }
        .skills-title { font-family: 'Cinzel', serif; font-size:3.6rem; letter-spacing:-1px; }

        .skills-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            margin-top: 20px;
            align-items: stretch;
        }

        .skills-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(0,0,0,0.02));
            border-radius: 18px;
            padding: 30px 28px;
            min-height: 320px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            border: 1px solid rgba(255,255,255,0.04);
            box-shadow: 0 18px 60px rgba(0,0,0,0.6);
            position: relative;
            overflow: visible;
        }

        .skills-card.gold { border-color: rgba(212,175,55,0.3); }
        .skills-card.purple { border-color: rgba(183,137,242,0.22); }
        .skills-card.gray { border-color: rgba(255,255,255,0.06); }

        .skills-card .card-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; color:var(--text); }
        .skills-card.gold .card-icon { background: rgba(212,175,55,0.12); border:1px solid rgba(212,175,55,0.2); color: var(--accent); }
        .skills-card.purple .card-icon { background: rgba(183,137,242,0.12); border:1px solid rgba(183,137,242,0.16); color: #b789f2; }
        .skills-card.gray .card-icon { background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.04); color: var(--text); }

        .skills-card h3 { font-family: 'Cinzel', serif; color: var(--text); font-size:1.35rem; margin: 6px 0 8px 0; }

        .skills-list { list-style: none; padding-left: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
        .skills-list li { color: var(--text-dark); font-size: 1rem; display:flex; gap:12px; align-items:flex-start; }
        .skills-list li .dot { width:8px; height:8px; border-radius:50%; margin-top:8px; flex:0 0 8px; }
        .skills-card.gold .dot { background: var(--accent); }
        .skills-card.purple .dot { background: #b789f2; }
        .skills-card.gray .dot { background: rgba(255,255,255,0.18); }

        .skills-card p.lead { color: var(--muted); margin-top:6px; font-size:0.95rem; }

        @media (max-width: 980px) {
            .skills-cards { grid-template-columns: 1fr; }
            .skills-title { font-size: 2rem; }
        }

        /* Projects Section */
        .projects-header {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 24px;
            align-items: center;
            margin-bottom: 18px;
        }

        .projects-header .label { color: var(--accent); font-weight:700; letter-spacing:3px; font-size:0.85rem; }
        .projects-header h2 { font-family: 'Cinzel', serif; font-size:3.6rem; margin:0; color:var(--text); }
        .projects-header p { color: var(--muted); margin:0; text-align:right; max-width:420px; }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            margin-top: 20px;
            align-items: start;
        }

        .project-card {
            background: linear-gradient(180deg, rgba(12,12,12,0.98), rgba(20,20,20,0.98));
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 14px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
            display:flex;
            flex-direction:column;
            min-height: 460px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.6);
        }

        .project-card:hover {
            transform: translateY(-10px);
            border-color: rgba(212,175,55,0.18);
            box-shadow: 0 30px 80px rgba(0,0,0,0.7);
        }

        .project-image {
            width:100%;
            height:220px;
            background-size:cover;
            background-position:center;
            display:block;
        }

        .project-body { padding: 26px; display:flex; flex-direction:column; gap:12px; flex:1; }

        .project-body h3 { font-family: 'Cinzel', serif; color:var(--text); font-size:1.5rem; margin:0 0 6px 0; }

        .project-description { color: var(--text-dark); font-size:0.98rem; margin:0 0 12px 0; }

        .project-tech { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:6px; }

        .tech-tag { background: rgba(212,175,55,0.06); color: var(--accent); padding:6px 10px; border-radius:10px; font-size:0.85rem; border:1px solid rgba(212,175,55,0.16); }

        .project-footer { padding: 14px 26px; border-top:1px solid rgba(255,255,255,0.02); }
        .project-view-btn { color: var(--accent); text-decoration:none; font-weight:600; }
        .project-view-btn:hover { color: var(--accent-light); }

        @media (max-width: 980px) {
            .projects-header { grid-template-columns: 1fr; }
            .projects-header p { text-align:left; margin-top:10px; }
            .projects-grid { grid-template-columns: 1fr; }
            .project-card { min-height: auto; }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(2,2,2,0.6), rgba(2,2,2,0.8));
            backdrop-filter: blur(4px);
            animation: fadeIn 0.2s ease;
            overflow-y: auto;
            padding: 40px 20px;
            align-items: center;
            justify-content: center;
        }

        .modal.show { display: flex; }

        .modal-content {
            background: linear-gradient(180deg, rgba(12,12,12,0.98), rgba(18,18,18,0.98));
            padding: 0;
            border-radius: 12px;
            max-width: 1100px;
            width: 98%;
            position: relative;
            border: 1px solid rgba(255,255,255,0.03);
            display: grid;
            grid-template-columns: 1fr 480px;
            overflow: hidden;
            box-shadow: 0 40px 120px rgba(0,0,0,0.7);
        }

        .modal-left { background-size: cover; background-position: center; min-height: 520px; }
        .modal-right { padding: 42px 40px; color: var(--text); position: relative; }

        .modal-right h2 { color: var(--accent); margin-bottom: 14px; font-family: 'Cinzel', serif; font-size: 2.2rem; line-height:1.05; }

        .modal-meta { display:flex; gap:10px; margin-bottom:18px; }
        .modal-badge { background: rgba(212,175,55,0.08); color: var(--accent); padding:6px 12px; border-radius: 18px; border:1px solid rgba(212,175,55,0.16); font-weight:600; font-size:0.9rem; }

        .modal-section { margin-bottom: 18px; }
        .modal-section small.section-label { display:block; color:var(--muted); font-size:0.75rem; letter-spacing:1px; text-transform:uppercase; margin-bottom:8px; }
        .modal-section p { color: var(--text-dark); line-height:1.7; }

        .modal-tech { display:flex; gap:8px; flex-wrap:wrap; margin-top:8px; }
        .modal-tech .tech-tag { background: rgba(255,255,255,0.02); color: var(--accent); padding:6px 10px; border-radius:8px; border:1px solid rgba(255,255,255,0.04); }

        .modal-actions { display:flex; gap:12px; margin-top:18px; }
        .modal .btn-outline { background: rgba(0,0,0,0.6); border:1px solid rgba(255,255,255,0.04); color:var(--text); }
        .modal .btn-primary { background: linear-gradient(90deg, var(--accent-light), var(--accent)); color:#0b0b0c; box-shadow: 0 10px 30px rgba(212,175,55,0.18); }

        .close-modal { position:absolute; right:18px; top:16px; width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.35); color:var(--text); font-size:18px; cursor:pointer; border:1px solid rgba(255,255,255,0.03); }
        .close-modal:hover { background: rgba(0,0,0,0.5); color: var(--accent); }

        /* Education Section */
        .education-grid {
            display: grid;
            grid-template-columns: 1fr 460px;
            gap: 40px;
            align-items: start;
            margin-top: 40px;
        }

        .education-title { display:flex; gap:12px; align-items:center; margin-bottom:18px; }
        .education-title .icon { width:36px; height:36px; display:flex; align-items:center; justify-content:center; background: rgba(212,175,55,0.06); border-radius:8px; color:var(--accent); border:1px solid rgba(212,175,55,0.12); }
        .education-title h2 { font-family: 'Cinzel', serif; font-size:2.8rem; margin:0; }

        .education-timeline {
            position: relative;
            padding-left: 48px;
            border-left: 2px solid rgba(212,175,55,0.08);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 40px;
            padding-left: 22px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -36px;
            top: 6px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--accent);
            box-shadow: 0 6px 20px rgba(0,0,0,0.5);
        }

        .timeline-date { color: var(--text); font-weight:700; margin-bottom:8px; }

        .timeline-item h3 { font-family: 'Cinzel', serif; color:var(--text); margin:6px 0 6px 0; font-size:1.45rem; }
        .timeline-sub { color: var(--text-dark); font-size:1.05rem; margin-bottom:10px; }
        .timeline-desc { color: var(--muted); line-height:1.7; }

        .certifications-column h2 { font-family: 'Cinzel', serif; font-size:2.4rem; margin:0 0 18px 0; display:flex; align-items:center; gap:10px; }
        .cert-panel { background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(0,0,0,0.02)); border-radius:14px; padding:22px; border:1px solid rgba(255,255,255,0.03); }
        .cert-panel h3 { margin:0 0 8px 0; font-family: 'Cinzel', serif; }
        .cert-meta { color: var(--text-dark); }
        .cert-panel .actions { margin-top:14px; }
        .cert-panel .actions .btn { width: auto; display: inline-block; padding:10px 16px; border-radius:10px; }

        @media (max-width: 980px) {
            .education-grid { grid-template-columns: 1fr; }
            .certifications-column { margin-top: 30px; }
        }

        /* Certifications */
        .certifications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .cert-item {
            background: rgba(22, 33, 62, 0.5);
            border: 1px solid rgba(107, 181, 131, 0.3);
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            transition: all 0.3s ease;
            animation: scaleIn 0.6s ease-out backwards;
        }

        .cert-item:nth-child(1) { animation-delay: 0.2s; }
        .cert-item:nth-child(2) { animation-delay: 0.4s; }

        .cert-item:hover {
            border-color: var(--accent);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
            transform: translateY(-5px);
        }

        .cert-item h3 {
            color: var(--success);
            margin-bottom: 10px;
        }

        .cert-issuer {
            color: var(--accent);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .cert-year {
            color: var(--text-dark);
            font-size: 0.85rem;
        }

        /* Contact Section */
        #contact {
            min-height: 50vh;
        }

        .contact-content {
            text-align: center;
        }

        .contact-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .contact-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
            animation: fadeIn 0.6s ease-out backwards;
        }

        .contact-link:nth-child(1) { animation-delay: 0.2s; }
        .contact-link:nth-child(2) { animation-delay: 0.4s; }
        .contact-link:nth-child(3) { animation-delay: 0.6s; }

        .contact-link:hover {
            transform: translateY(-5px);
        }

        .contact-link-icon {
            width: 60px;
            height: 60px;
            border: 2px solid var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .contact-link:hover .contact-link-icon {
            background: var(--accent);
            color: var(--primary);
        }

        .contact-link-text {
            color: var(--accent);
            font-weight: 500;
        }

        /* Footer */
        footer {
            background: rgba(26, 26, 46, 0.9);
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            text-align: center;
            padding: 30px 20px;
            color: var(--text-dark);
            margin-top: 40px;
        }

        /* CTA Band */
        .cta-band {
            background: linear-gradient(90deg, var(--accent-light), var(--accent));
            padding: 60px 20px;
            text-align: center;
            border-top: 6px solid rgba(0,0,0,0.05);
        }

        .cta-band h2 { font-family: 'Cinzel', serif; font-size: 3rem; color: #0b0b0c; margin-bottom: 12px; }
        .cta-band p { color: #0b0b0c; margin-bottom: 20px; }

        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                gap: 15px;
                font-size: 0.9rem;
            }

            .hero-title { font-size: 2.4rem; }

            h2 {
                font-size: 1.8rem;
            }

            section {
                padding: 60px 20px;
                min-height: auto;
            }

            .button-group {
                flex-direction: column;
                align-items: center;
            }

            button, .btn {
                width: 100%;
                max-width: 250px;
            }

            .modal-content { grid-template-columns: 1fr; padding: 0; }
            .modal-left { min-height: 260px; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <a href="#hero" class="logo" style="font-family: 'Cinzel', serif ; font-size:22px;">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 2l2.2 4.7L19 8l-3 2.6L16.4 16 12 13.6 7.6 16 8 10.6 5 8l4.8-.9L12 2z"/></svg>
                PORTFOLIO
            </a>
            <nav>
                <ul style = "font-family: 'Montserrat', sans-serif;" >
                    <li><a href="#hero" class="nav-link active">HOME</a></li>
                    <li><a href="#about" class="nav-link">ABOUT</a></li>
                    <li><a href="#skills" class="nav-link">SKILLS</a></li>
                    <li><a href="#projects" class="nav-link">PROJECTS</a></li>
                    <li><a href="#education" class="nav-link">EDUCATION</a></li>
                    <li><a href="#contact" class="nav-link">CONTACT</a></li>
                    <li><a href="/resume.pdf" class="resume-btn">RESUME</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="hero">
        <div class="container">
            <div class="section-content hero-content">
                <div style="margin-bottom:18px;"><span style="background:rgba(255,255,255,0.03); padding:6px 12px; border-radius:8px; color:var(--muted); font-weight:600;">PORTFOLIO 2026</span></div>
                <h1 class="hero-title"><span class="gold">IT Student</span><br><span class="purple">Aspiring Software Developer</span></h1>
                <p class="hero-intro">I'm an IT student graduating in 2026 with experience in web development, systems analysis, and database-driven applications. I build user-centered systems and elegant interfaces.</p>
                <div class="button-group">
                    <a class="btn btn-primary" href="#projects">View My Work ↓</a>
                    <a class="btn btn-outline" href="#contact">Contact Me</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="section-content">
                <div class="about-label">ABOUT ME</div>
                <h2 class="about-right-title">Passionate about <span class="gold">Systems &amp;</span> <span class="gold">Solutions</span></h2>
                <div class="about-grid">
                    <div class="about-card">
                        <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" alt="Students collaborating">
                        <div class="grad-badge">
                            <div class="year">2026</div>
                            <div class="label">Graduation Year</div>
                        </div>
                    </div>
                    <div class="about-details">
                        <h3 style="color:var(--text); font-weight:500; margin-bottom:12px;">I'm currently an IT student with a strong interest in building practical systems that solve real-world problems, especially in web and information systems.</h3>
                        <p style="max-width:720px; font-size:1.05rem; color:var(--text-dark); margin-bottom:20px;">I focus on creating systems that are not just functional but also user-friendly. I prioritize clean architecture, clear data models, and interfaces that people enjoy using.</p>
                        <div class="info-row">
                            <div class="info-box">
                                <div class="info-icon icon-edu">🎓</div>
                                <div>
                                    <strong>Education</strong>
                                    <small>University Name</small>
                                </div>
                            </div>
                            <div class="info-box">
                                <div class="info-icon icon-goal">&gt;_</div>
                                <div>
                                    <strong>Career Goal</strong>
                                    <small>Software Developer / Systems Analyst</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <div class="container">
            <div class="section-content">
                <div class="skills-header">
                    <div class="skills-sub">MY ARSENAL</div>
                    <h2 class="skills-title">Skills &amp; Technologies</h2>
                </div>

                <div class="skills-cards">
                    <div class="skills-card gold">
                        <div class="card-icon">&lt;/&gt;</div>
                        <h3>Programming &amp; Web</h3>
                        <ul class="skills-list">
                            <li><span class="dot"></span>HTML</li>
                            <li><span class="dot"></span>CSS</li>
                            <li><span class="dot"></span>JavaScript</li>
                            <li><span class="dot"></span>PHP / Laravel</li>
                            <li><span class="dot"></span>C# (Windows Forms)</li>
                            <li><span class="dot"></span>SQL / MySQL</li>
                        </ul>
                    </div>

                    <div class="skills-card purple">
                        <div class="card-icon">▦</div>
                        <h3>Tools &amp; Tech</h3>
                        <ul class="skills-list">
                            <li><span class="dot"></span>Visual Studio Code</li>
                            <li><span class="dot"></span>Git &amp; GitHub</li>
                            <li><span class="dot"></span>Cisco Packet Tracer</li>
                            <li><span class="dot"></span>Visual Studio</li>
                        </ul>
                    </div>

                    <div class="skills-card gray">
                        <div class="card-icon">🗄️</div>
                        <h3>Concepts</h3>
                        <ul class="skills-list">
                            <li><span class="dot"></span>Systems Analysis &amp; Design</li>
                            <li><span class="dot"></span>Database Design (ERD)</li>
                            <li><span class="dot"></span>Networking (VLANs, DHCP, OSPF)</li>
                            <li><span class="dot"></span>Decision Support Systems</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <div class="section-content">
                <div class="projects-header">
                    <div>
                        <div class="label">PORTFOLIO</div>
                        <h2>Featured Projects</h2>
                    </div>
                    <p>A collection of academic and personal projects demonstrating my journey in software development.</p>
                </div>

                <div class="projects-grid">
                    <div class="project-card" onclick="openModal(0)">
                        <div class="project-image" style="background-image:url('https://images.unsplash.com/photo-1527689368864-3a821dbccc34?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder');"></div>
                        <div class="project-body">
                            <h3>Camaligtas – Disaster Preparedness DSS</h3>
                            <p class="project-description">Decision Support System for community disaster readiness.</p>
                            <div class="project-tech">
                                <span class="tech-tag">Laravel</span>
                                <span class="tech-tag">PHP</span>
                                <span class="tech-tag">MySQL</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <a href="#" class="project-view-btn">View Details →</a>
                        </div>
                    </div>

                    <div class="project-card" onclick="openModal(1)">
                        <div class="project-image" style="background-image:url('https://images.unsplash.com/photo-1508057198894-247b23fe5ade?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder');"></div>
                        <div class="project-body">
                            <h3>Bus Reservation System</h3>
                            <p class="project-description">Desktop application for booking bus seats, managing schedules, and handling reservations.</p>
                            <div class="project-tech">
                                <span class="tech-tag">C#</span>
                                <span class="tech-tag">Windows Forms</span>
                                <span class="tech-tag">SQL</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <a href="#" class="project-view-btn">View Details →</a>
                        </div>
                    </div>

                    <div class="project-card" onclick="openModal(2)">
                        <div class="project-image" style="background-image:url('https://images.unsplash.com/photo-1545239351-1141bd82e8a6?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder');"></div>
                        <div class="project-body">
                            <h3>Lotto Outlet Program</h3>
                            <p class="project-description">A point-of-sale and outlet management system for lotto retailers, including ticket sales, reporting, and transaction logs.</p>
                            <div class="project-tech">
                                <span class="tech-tag">C#</span>
                                <span class="tech-tag">Windows Forms</span>
                                <span class="tech-tag">SQLite</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <a href="#" class="project-view-btn">View Details →</a>
                        </div>
                    </div>
                </div>
                <div style="margin-top:22px; display:flex; justify-content:center;">
                    <a href="/personal-projects" class="btn btn-outline">View Personal Projects</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education">
        <div class="container">
            <div class="section-content">
                <div class="education-grid">
                    <div>
                        <div class="education-title">
                            <div class="icon">🎓</div>
                            <h2>Academic Journey</h2>
                        </div>

                        <div class="education-timeline">
                            <div class="timeline-item">
                                <div class="timeline-date">2016 - 2022</div>
                                <h3>High School Diploma</h3>
                                <div class="timeline-sub">Oro Site High School - Legazpi, Philippines</div>
                                <div class="timeline-desc">Awarded With High Honors (Senior High School). Awarded With Honors (Junior High School).</div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-date">2022 - Present</div>
                                <h3>Bachelor of Science in Information Technology</h3>
                                <div class="timeline-sub">Bicol University - Legazpi, Philippines</div>
                                <div class="timeline-desc">Dean’s List, 2nd Semester, 2023-2024; Dean’s List, 2nd Semester, 2024-2025.</div>
                            </div>
                        </div>
                    </div>

                    <div class="certifications-column">
                        <h2>Certifications</h2>
                        <div class="cert-panel">
                            <h3>Civil Service Exam – Professional Level Passer</h3>
                            <div class="cert-meta">Issued by: Civil Service Commission, Philippines<br>Date Issued: March 2025</div>
                            
                        </div>
                        <div class="actions"  style="margin-top:20px;">
                                <button class="btn btn-outline" onclick="openMoreModal()">See More</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container">
            <div class="section-content contact-content">
                <h2>Get In Touch</h2>
                <h3 style="margin-bottom:0px;">Ready to Collaborate?</h3>
                <p style="font-size: 1.1rem; margin-bottom: 20px; max-width: 700px; margin-left: auto; margin-right: auto;">I'm always interested in new opportunities and collaborations. Feel free to reach out to me through any of the following channels.</p>
                <div class="contact-links">
                    <a href="https://github.com/zcrsam" target="_blank" class="contact-link">
                        <div class="contact-link-icon">💻</div>
                        <span class="contact-link-text">GitHub</span>
                    </a>
                    <a href="https://www.linkedin.com/in/sarahabane/" target="_blank" class="contact-link">
                        <div class="contact-link-icon">💼</div>
                        <span class="contact-link-text">LinkedIn</span>
                    </a>

                    <a href="https://facebook.com/serza.ab" target="_blank" class="contact-link">
                        <div class="contact-link-icon">📘</div>
                        <span class="contact-link-text">Facebook</span>
                    </a>
                </div>

                <div class="contact-link" style="cursor:default; margin-top:12px;">
                    <span class="contact-link-text"><b> Phone Number: </b> 09917422126</span>
                </div>
                    
                <div style="margin-top:32px; text-align:center;">
                    <div style="display:flex; gap:18px; justify-content:center; margin-top:8px; flex-wrap:wrap;">
                        <a class="btn btn-outline" href="https://mail.google.com/mail/?view=cm&fs=1&to=abanesarah6@gmail.com" target="_blank" rel="noopener">Send an Email</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Modal -->
    <div id="projectModal" class="modal">
        <div class="modal-content">
            <div class="modal-left" id="modalLeft" style="background-image:url('https://images.unsplash.com/photo-1526378723602-0ef3b3c1346f?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder');"></div>
            <div class="modal-right">
                <span class="close-modal" onclick="closeModal()" style="position:absolute; right:18px; top:16px; font-size:26px; cursor:pointer;">&times;</span>
                <h2 id="modalTitle"></h2>
                <div id="modalBody"></div>
                <div class="modal-actions">
                    <a class="btn btn-outline" href="#" id="modalCode">Code</a>
                    <a class="btn btn-primary" href="#" id="modalDemo">Live Demo</a>
                </div>
            </div>
        </div>
    </div>

    <!-- More Info Modal (Webinars / Extracurricular / Work) -->
    <div id="moreModal" class="modal">
        <div class="modal-content" style="max-width:900px; grid-template-columns: 1fr;">
            <div style="padding:28px; color:var(--text);">
                <span class="close-modal" onclick="closeMoreModal()" style="position:absolute; right:18px; top:16px;">&times;</span>
                <h2 style="font-family: 'Cinzel', serif; font-size:1.9rem; margin-top:4px;">More Activities</h2>

                <div class="modal-section">
                    <small class="section-label">Webinars</small>
                    <ul style="color:var(--text-dark); padding-left:20px; margin-top:8px;">
                        <li>Webinar: Modern Web Development — July 2024</li>
                        <li>Webinar: Database Design Best Practices — October 2023</li>
                    </ul>
                </div>

                <div class="modal-section">
                    <small class="section-label">Extracurricular</small>
                    <ul style="color:var(--text-dark); padding-left:20px; margin-top:8px;">
                        <li>Member, University IT Club — 2022 - Present</li>
                        <li>Volunteer Tutor, Programming Basics — 2023</li>
                    </ul>
                </div>

                <div class="modal-section">
                    <small class="section-label">Work Experience (optional)</small>
                    <ul style="color:var(--text-dark); padding-left:20px; margin-top:8px;">
                        <li>Part-time Web Intern — Local Business (2024)</li>
                    </ul>
                </div>

                <div style="margin-top:18px; display:flex; gap:12px;">
                    <button class="btn btn-outline" onclick="closeMoreModal()">Close</button>
                </div>
            </div>
        </div>
    </div>

    

    <footer>
        <div class="container">
            <p>&copy; 2025 Designed & Built with passion. | Graduating 2026</p>
        </div>
    </footer>
 
    <script>   
        // Project Data
        const projects = [
            {
                title: "Camaligtas – Disaster Preparedness DSS",
                description: "A Decision Support System tailored for community disaster readiness. The system helps local authorities make informed decisions based on vulnerability assessments and risk analysis.",
                role: "System design, logic, and database architecture",
                tech: ["Laravel", "PHP", "MySQL"],
                features: [
                    "Vulnerability Survey Module",
                    "Risk Assessment Engine",
                    "Decision Support Interface",
                    "Data Visualization Dashboard"
                ],
                image: 'https://images.unsplash.com/photo-1527689368864-3a821dbccc34?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder',
                code: '#',
                demo: '#'
            },
            {
                title: "Bus Reservation System",
                description: "A desktop application for booking bus seats, managing timetables, and handling passenger reservations with seat maps.",
                role: "Backend & UI implementation",
                tech: ["C#", "Windows Forms", "SQL"],
                features: [
                    "Seat selection and map",
                    "Schedule and route management",
                    "Reservation and ticketing",
                    "Reporting and logs"
                ],
                image: 'https://images.unsplash.com/photo-1508057198894-247b23fe5ade?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder',
                code: '#',
                demo: '#'
            },
            {
                title: "Lotto Outlet Program",
                description: "A lightweight outlet management and POS system for lotto retailers with ticket sales, transaction logging, and simple reporting.",
                role: "Full stack (desktop)",
                tech: ["C#", "Windows Forms", "SQLite"],
                features: [
                    "Ticket sales and validation",
                    "Daily sales reporting",
                    "Transaction history and logs",
                    "User roles and access"
                ],
                image: 'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder',
                code: '#',
                demo: '#'
            }
        ];

        // Navigation Active State
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.nav-link');

            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });

        // Smooth Scroll
        function scrollTo(selector) {
            const element = document.querySelector(selector);
            if (element) {
                element.scrollIntoView({ behavior: 'smooth' });
            }
        }

        // Modal Functions
        function openModal(index) {
            const modal = document.getElementById('projectModal');
            const project = projects[index];

            document.getElementById('modalTitle').textContent = project.title;
            const modalLeft = document.getElementById('modalLeft');
            if (project.image) {
                modalLeft.style.backgroundImage = `url('${project.image}')`;
            }

            const body = `
                <div class="modal-meta">
                    <div class="modal-badge">${project.role}</div>
                </div>
                <div class="modal-section">
                    <small class="section-label">Description</small>
                    <p>${project.description}</p>
                </div>
                <div class="modal-section">
                    <small class="section-label">Technology Stack</small>
                    <div class="modal-tech">
                        ${project.tech.map(t => `<span class="tech-tag">${t}</span>`).join('')}
                    </div>
                </div>
                <div class="modal-section">
                    <small class="section-label">Key Features</small>
                    <ul style="color: var(--text-dark); padding-left: 20px;">
                        ${project.features.map(f => `<li style="margin-bottom: 8px;">${f}</li>`).join('')}
                    </ul>
                </div>
            `;

            document.getElementById('modalBody').innerHTML = body;

            // set action links
            const codeLink = document.getElementById('modalCode');
            const demoLink = document.getElementById('modalDemo');
            if (project.code) {
                codeLink.href = project.code;
                codeLink.style.pointerEvents = 'auto';
            } else {
                codeLink.href = '#';
                codeLink.style.pointerEvents = 'none';
            }

            if (project.demo) {
                demoLink.href = project.demo;
                demoLink.setAttribute('target','_blank');
            } else {
                demoLink.href = '#';
            }

            modal.classList.add('show');
        }

        function closeModal() {
            document.getElementById('projectModal').classList.remove('show');
        }

        function openMoreModal() {
            document.getElementById('moreModal').classList.add('show');
        }

        function closeMoreModal() {
            document.getElementById('moreModal').classList.remove('show');
        }

        // Close modals on outside click
        window.onclick = (event) => {
            const projectModal = document.getElementById('projectModal');
            const moreModal = document.getElementById('moreModal');
            if (event.target === projectModal) {
                closeModal();
            }
            if (event.target === moreModal) {
                closeMoreModal();
            }
        };

        // Close modals on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeMoreModal();
            }
        });
    </script>
</body>
</html>
