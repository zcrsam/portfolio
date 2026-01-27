<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sarah Abane - Portfolio</title>
    
    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    
    <!-- Babel for JSX -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Framer Motion -->
    <script src="https://unpkg.com/framer-motion@10.16.4/dist/framer-motion.js"></script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Architects+Daughter&family=DM+Sans:opsz,wght@9..40,400;500;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #fcfcfc;
            color: #333;
            overflow-x: hidden;
        }
        
        .font-hand {
            font-family: 'Architects Daughter', cursive;
        }
        
        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .red-line {
            height: 2px;
            background-color: #d63031;
            width: 100%;
            position: absolute;
            bottom: 25px;
            left: 0;
            z-index: -1;
        }

        /* Custom Carousel Scrollbar hide */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Notebook Paper Effect */
        .notebook-paper {
            background-color: #f4f1ea;
            background-image: radial-gradient(#d1d1d1 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Frame Effect */
        .art-frame {
            padding: 40px;
            background: #fff;
            box-shadow: 
                0 0 0 2px #333,
                0 0 0 10px #fff,
                0 0 0 12px #333,
                0 30px 50px -10px rgba(0,0,0,0.3);
            position: relative;
        }

        .stamp-hover:hover {
            transform: scale(1.1) rotate(0deg) !important;
            opacity: 1 !important;
            z-index: 50;
        }

        .passport-stamp {
            position: absolute;
            border: 2px dashed rgba(214, 48, 49, 0.6);
            color: rgba(214, 48, 49, 0.6);
            border-radius: 9999px;
            font-family: 'DM Sans', sans-serif;
            text-transform: uppercase;
            transform: rotate(-12deg);
            opacity: 0.8;
        }

    </style>
</head>
<body>
    <div id="root"></div>
    @verbatim
    <script type="text/babel">
        const { useState, useEffect, useRef } = React;
        const { motion, AnimatePresence } = window.Motion || window.framerMotion || window.FramerMotion || {};

        const Navbar = () => (
  <motion.nav 
    initial={{ y: -100 }}
    animate={{ y: 0 }}
    className="flex items-center justify-between px-12 py-8 fixed top-0 w-full z-50"
  >
    {/* LEFT LOGO */}
<div className="flex flex-col leading-none select-none">
  <span className="font-hand text-3xl text-[#1e272e] tracking-tight">
    sarah
  </span>
  <span className="text-[10px] tracking-[0.35em] text-gray-500 ml-1">
    ABANE
  </span>
</div>


    {/* CENTER NAV */}
    <div className="flex gap-6 font-hand text-lg bg-white/40 backdrop-blur-md px-10 py-4 rounded-full border border-white/20 shadow-sm overflow-x-auto">
      <a href="#home" className="hover:text-[#d63031] transition-colors whitespace-nowrap">Home</a>
      <a href="#about" className="hover:text-[#d63031] transition-colors whitespace-nowrap">About</a>
      <a href="#projects" className="hover:text-[#d63031] transition-colors whitespace-nowrap">Projects</a>
      <a href="#skills" className="hover:text-[#d63031] transition-colors whitespace-nowrap">Skills</a>
      <a href="#contact" className="hover:text-[#d63031] transition-colors whitespace-nowrap">Contact</a>
    </div>

    {/* RIGHT SPACER (keeps center aligned) */}
    <div className="w-[60px]"></div>
  </motion.nav>
);



const ScatteredHero = () => {
    // Placeholder positions for scattered images to match the screenshot vibe
    const scatteredItems = [
        { id: 1, x: '-30vw', y: '-10vh', rotate: -15, scale: 0.8, bg: 'bg-red-200', image: '/assets/project1.png' },
        { id: 2, x: '35vw', y: '-15vh', rotate: 10, scale: 0.9, bg: 'bg-blue-200', image: '/assets/project2.png' },
        { id: 3, x: '-25vw', y: '25vh', rotate: 5, scale: 1.1, bg: 'bg-yellow-200', image: '/assets/project3.png' },
        { id: 4, x: '30vw', y: '20vh', rotate: -8, scale: 0.85, bg: 'bg-green-200', image: '/assets/project4.png' },
        { id: 5, x: '-15vw', y: '-25vh', rotate: -5, scale: 0.7, bg: 'bg-purple-200', image: '/assets/project5.png' },
        { id: 6, x: '20vw', y: '-25vh', rotate: 12, scale: 0.75, bg: 'bg-pink-200', image: '/assets/project6.png' },
        { id: 7, x: '0vw', y: '35vh', rotate: 0, scale: 0.8, bg: 'bg-orange-200', image: '/assets/project7.png' },
    ];

    return (
        <section id="home2" className="min-h-screen flex flex-col items-center justify-center relative overflow-hidden bg-[#fcfcfc]">
            {/* Central Logo Area */}
            <motion.div 
                initial={{ opacity: 0, scale: 0.8 }}
                animate={{ opacity: 1, scale: 1 }}
                transition={{ duration: 1 }}
                className="relative z-20 flex flex-col items-center"
            >
                <div className="w-48 h-48 md:w-64 md:h-64 rounded-full bg-[#2ecc71] flex items-center justify-center shadow-xl relative mb-4">
                     {/* Placeholder for the green flower sticker logo */}
                     <span className="text-6xl">🌺</span>
                     <div className="absolute inset-0 border-4 border-white/30 rounded-full border-dashed animate-spin-slow" style={{animationDuration: '20s'}}></div>
                </div>
                <h1 className="font-serif text-6xl md:text-8xl text-[#2d3436] tracking-tight"  >
                    My<br/>
                    <span className="ml-12">Portfolio</span>
                </h1>
            </motion.div>

            {/* Scattered Images */}
            {scatteredItems.map((item, index) => (
                <motion.div
                    key={item.id}
                    initial={{ opacity: 0, x: 0, y: 0 }}
                    animate={{ opacity: 1, x: item.x, y: item.y, rotate: item.rotate }}
                    transition={{ delay: 0.5 + index * 0.1, duration: 0.8 }}
                    whileHover={{ scale: 1.2, zIndex: 50, rotate: 0 }}
                    className={`absolute w-32 h-40 md:w-48 md:h-60 border-4 border-white shadow-lg cursor-pointer transform hover:shadow-2xl transition-all duration-300 overflow-hidden bg-cover bg-center`}
                    style={{ backgroundImage: `url('${item.image}')`, filter: 'blur(6px) brightness(0.4)' }}
                >
                    <div className="w-full h-full flex items-center justify-center bg-black/40 text-white font-hand text-xs font-bold">
                        Project {item.id}
                    </div>
                </motion.div>
            ))}

            <motion.div 
                animate={{ y: [20, 0, 20] }}
                transition={{ repeat: Infinity, duration: 2 }}
                className="absolute bottom-12 flex flex-col items-center gap-2 cursor-pointer z-20"
                onClick={() => document.getElementById('projects').scrollIntoView({ behavior: 'smooth' }) }
            >
                <span className="font-hand text-sm uppercase tracking-widest text-gray-400">Scroll Down</span>
                <div className="w-10 h-10 border border-gray-300 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1" strokeLinecap="round" strokeLinejoin="round" className="text-gray-400"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                </div>
            </motion.div>
        </section>
    );
};

const ArtchivesSection = () => {
  const scrollRef = useRef(null);
  const [modal, setModal] = React.useState({ open: false, item: null, type: '' });

  const projects = [
    { id: 1, title: 'CAMALIGTAS - DISASTER PREPAREDNESS DSS', desc: 'Decision Support System for community disaster readiness.', github: '#', live: '#', color: 'bg-blue-50', img: '/assets/camaligtas.png' },
    { id: 2, title: 'BUS RESERVATION SYSTEM', desc: 'For booking bus seats, managing schedules, and handling reservations.', github: '#', live: 'https://drive.google.com/file/d/1Iltse_833-0kuGrblTXo9rJCgIpfD_vv/view?fbclid=IwY2xjawPlie5leHRuA2FlbQIxMABicmlkETF0QmhkWHNQYWVPTXpEVnFwc3J0YwZhcHBfaWQQMjIyMDM5MTc4ODIwMDg5MgABHoWQXaiVFrLNwnb4sVK1n65TSwpGPCQYX_tfUKUaPozVVSEaLlXPWiCsLNaM_aem_ECaWbjvk5GZ4ccXxBlx9mg', color: 'bg-red-50', img: '/assets/bus.png' },
    { id: 3, title: 'LOTTO OUTLET PROGRAM', desc: 'A point-of-sale and outlet management system for lotto retailers, including ticket sales, reporting, and transaction logs.', github: '#', live: '#', color: 'bg-green-50', img: '/assets/lotto.png' },
    { id: 4, title: 'Great Books (Academic Project)', desc: 'A point-of-sale and outlet management system for lotto retailers, including ticket sales, reporting, and transaction logs.', github: '#', live: '#', color: 'bg-green-50', img: '/assets/gbooks.png' },
    { id: 5, title: 'Ongoing', desc: 'For BUCSC Event', github: '#', live: '#', color: 'bg-yellow-50', img: '/assets/ongoing.png' },
  ];

  return (
    <section id="projects" className="py-40 px-4 md:px-12 bg-gradient-to-b from-white to-[#fcfcfc] relative">
      {/* Projects */}
      <motion.h2
        initial={{ opacity: 0, y: 40 }}
        whileInView={{ opacity: 1, y: 0 }}
        className="text-7xl md:text-8xl font-serif text-center mb-16 text-[#1e272e]"
      >
        Projects
      </motion.h2>

      <p className="text-center text-gray-600 font-hand text-xl mb-24 max-w-2xl mx-auto">
        A collection of personal and main projects, documenting my growth as a developer and IT student.
      </p>

      <div className="relative">
        <motion.div
          ref={scrollRef}
          initial={{ opacity: 0 }}
          whileInView={{ opacity: 1 }}
          className="flex gap-8 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-8 px-4"
        >
          {projects.map((project, i) => (
            <motion.div
              key={project.id}
              initial={{ opacity: 0, y: 50 }}
              whileInView={{ opacity: 1, y: 0 }}
              transition={{ delay: i * 0.05 }}
              whileHover={{ y: -15, scale: 1.03 }}
              className="min-w-[300px] md:min-w-[350px] snap-center cursor-pointer group"
              onClick={() =>
                setModal({
                  open: true,
                  item: project,
                  type: 'project'
                })
              }
            >
              <div className={`aspect-[3/4] ${project.color} rounded-2xl overflow-hidden shadow-xl relative mb-6 border border-white flex items-center justify-center`}>
                <div className="text-6xl text-gray-300 font-serif opacity-50">#{project.id}</div>
                <div className="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                  <div className="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl scale-0 group-hover:scale-100 transition-transform duration-300">
                    <div className="w-0 h-0 border-t-[8px] border-t-transparent border-l-[12px] border-l-[#d63031] border-b-[8px] border-b-transparent ml-1"></div>
                  </div>
                </div>
              </div>
              <div className="text-center">
                <h3 className="font-hand text-2xl text-[#1e272e] font-bold mb-2">{project.title}</h3>
                <p className="text-gray-500 font-hand italic text-sm">{project.desc}</p>
              </div>
            </motion.div>
          ))}
        </motion.div>
      </div>


      {/* Modal */}
      {modal.open && (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-2xl shadow-2xl max-w-4xl w-full flex flex-col md:flex-row overflow-hidden relative">
            <button
              className="absolute top-4 right-4 text-gray-600 hover:text-[#d63031] text-2xl font-bold"
              onClick={() => setModal({ open: false, item: null, type: '' })}
            >
              &times;
            </button>

            <div className="md:w-1/2 p-4 flex items-center justify-center bg-gray-50">
              <img
                src={modal.item.img || '/assets/project1.png'}
                alt={modal.item.title}
                className="rounded-xl shadow-lg object-cover w-full h-[80vh]"
              />
            </div>

            <div className="md:w-1/2 p-6 flex flex-col justify-between">
              <div>
                <h3 className="font-serif text-3xl mb-4 text-[#1e272e]">{modal.item.title}</h3>
                <p className="text-gray-600 mb-6">{modal.item.desc}</p>
              </div>
              {modal.type === 'project' && (
                <div className="flex gap-4 mt-4">
                  
                </div>
              )}
            </div>
          </div>
        </div>
      )}
    </section>
  );
};

const AboutSection = () => {
  const [showStamps, setShowStamps] = React.useState(true);

  const stamps = [
    // Edge stamps
    { type: "rect", top: 50, left: 60, rotate: "-15deg", width: 120, height: 80, title: "Bicol University", subtitle: "Philippines", color: "border-pink-400 text-pink-500", opacity: 0.2, icon: "🎓" },
    { type: "circle", top: 20, right: 80, rotate: "10deg", size: 140, title: "Debugging", subtitle: "Mode", smallText: "Active", color: "border-blue-400 text-blue-500", opacity: 0.2, icon: "🐞" },
    { type: "oval", bottom: 88, left: 170, rotate: "6deg", width: 160, height: 90, title: "Frontend", subtitle: "Software Dev", smallText: "UI/UX", color: "border-green-400 text-green-500", opacity: 0.25, icon: "💻" },
    { type: "rect", bottom: 90, right: 140, rotate: "-10deg", width: 100, height: 60, title: "System", subtitle: "Design", smallText: "Web", color: "border-purple-400 text-purple-500", opacity: 0.2, icon: "⚙️" },
    { type: "watermark", top: 220, left: 300, rotate: "-12deg", size: 400, title: "My Portfolio", subtitle: "Passport", smallText: "Learning in Progress", color: "border-gray-300 text-gray-400", opacity: 0.1, icon: "🛂" },

    // Middle stamps
    { type: "circle", top: "40%", left: "50%", rotate: "-20deg", size: 120, title: "React", subtitle: "Library", smallText: "UI", color: "border-cyan-300 text-cyan-500", opacity: 0.2, icon: "⚛️" },
    { type: "rect", top: "35%", left: "47.5%", rotate: "15deg", width: 100, height: 50, title: "APIs", subtitle: "REST", smallText: "Integration", color: "border-orange-300 text-orange-500", opacity: 0.2, icon: "🔗" },
    { type: "oval", top: "52%", left: "45%", rotate: "5deg", width: 140, height: 50, title: "Git", subtitle: "Version Control", smallText: "Collab", color: "border-red-300 text-red-500", opacity: 0.1, icon: "🗂️" },
    { type: "circle", top: "48%", left: "52%", rotate: "-10deg", size: 90, title: "UI/UX", subtitle: "Design", smallText: "Creative", color: "border-purple-300 text-purple-400", opacity: 0.2, icon: "🎨" },
    { type: "rect", top: "53%", left: "51%", rotate: "8deg", width: 80, height: 50, title: "Testing", subtitle: "QA", smallText: "Jest", color: "border-green-300 text-green-500", opacity: 0.18, icon: "🧪" },
  ];

  return (
    <section className="relative min-h-screen py-32 px-12 bg-[#fafafa] flex flex-col md:flex-row items-center gap-24 overflow-hidden">
      {showStamps && (
        <div className="absolute inset-0 pointer-events-none z-0 font-serif">
          {/* Paper grain */}
          <div className="absolute inset-0 opacity-[0.03] bg-[radial-gradient(circle_at_1px_1px,#000_1px,transparent_0)] [background-size:22px_22px]" />

          {/* Render all stamps */}
          {stamps.map((stamp, index) => {
            const width = stamp.width || stamp.size;
            const height = stamp.height || stamp.size;
            const borderRadius = stamp.type === "circle" || stamp.type === "oval" ? "50%" : "8px";
            const isWatermark = stamp.type === "watermark";

            return (
              <motion.div
                key={index}
                initial={{ rotate: 0, scale: 0.95, y: 0 }}
                animate={{ rotate: [0, 2, -2, 0], scale: [0.95, 1, 0.98, 1], y: isWatermark ? 0 : [0, -5, 0] }}
                transition={{ repeat: Infinity, duration: 6, ease: "easeInOut" }}
                whileHover={{ scale: 1.1, rotate: 5 }}
                className={`absolute flex flex-col items-center justify-center border ${stamp.color} text-center uppercase tracking-widest cursor-pointer`}
                style={{
                  top: stamp.top,
                  left: stamp.left,
                  bottom: stamp.bottom,
                  right: stamp.right,
                  width,
                  height,
                  borderRadius,
                  transform: `translate(-50%, -50%) rotate(${stamp.rotate})`,
                  opacity: stamp.opacity,
                  pointerEvents: "none",
                  background: !isWatermark ? "linear-gradient(135deg, rgba(255,255,255,0.3), rgba(255,255,255,0))" : undefined,
                  filter: isWatermark ? "blur(0.6px)" : "none",
                  boxShadow: !isWatermark ? "0 4px 6px rgba(0,0,0,0.05)" : undefined,
                }}
              >
                {!isWatermark && (
                  <div className="text-[10px] flex flex-col items-center">
                    <span className="text-lg">{stamp.icon}</span>
                    <p className="font-medium">{stamp.title}</p>
                    <p className="mt-1">{stamp.subtitle}</p>
                    <p className="mt-1 text-[9px]">{stamp.smallText}</p>
                  </div>
                )}
                {isWatermark && (
                  <div className="text-center uppercase tracking-[0.35em] text-sm">
                    <p className="text-xl font-medium mb-2">{stamp.title}</p>
                    <p className="text-sm">{stamp.subtitle}</p>
                    <p className="text-[10px] mt-2">{stamp.smallText}</p>
                  </div>
                )}
              </motion.div>
            );
          })}
        </div>
      )}

      {/* LEFT INTRO */}
      <div className="md:w-1/2 space-y-10 flex flex-col relative z-10">
        <motion.div initial={{ opacity: 0, x: -50 }} whileInView={{ opacity: 1, x: 0 }} viewport={{ once: true }} className="space-y-2">
        <h2 className="font-sans font-bold text-[#1e272e] leading-[0.9] tracking-tighter">
            <span className="text-6xl md:text-7xl block">Hi, my name is</span>
            <span className="text-8xl md:text-9xl block">Sarah C. Abane</span>
        </h2>
        </motion.div>

        <p className="max-w-xl text-lg text-gray-600 leading-relaxed">
          BSIT student and aspiring software developer focused on building user-centered systems, clean interfaces, and reliable digital solutions.
        </p>

        <div className="mt-8">
          <a
            href="/assets/abane-resume.pdf"
            download="abane-resume.pdf"
            className="inline-block px-8 py-4 border border-gray-500 text-gray-700 rounded-lg font-semibold bg-white hover:bg-gray-100 transition-colors"
          >
            Download Resume
          </a>
        </div>
      </div>

      {/* RIGHT — BIGGER PASSPORT */}
      <motion.div initial={{ opacity: 0, y: 40 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} className="md:w-1/2 flex justify-center relative z-10">
        <div className="relative w-[1200px] h-[520px] flex shadow-2xl rounded-xl overflow-hidden transform rotate-[6deg] hover:scale-110 transition-transform duration-500 cursor-pointer z-20">
          {/* Left Page */}
          <div className="relative w-1/2 bg-[#f6f2e9] p-8 font-mono text-[#2f2f2f]">
            <div className="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_1px_1px,#000_1px,transparent_0)] [background-size:18px_18px]" />
            <h3 className="text-xs tracking-[0.3em] uppercase mb-6">INFORMATION</h3>
            <div className="w-40 h-52 border border-gray-400 bg-white p-1 mb-6">

              <img src="/assets/profile.png" alt="Profile photo" className="w-full h-full object-cover" />
              <p className="text-[9px] text-center mt-1 tracking-widest">PHOTO</p>
            </div>
            <div className="space-y-4 text-[11px] uppercase tracking-widest">
              <div>
                <p className="text-gray-500">Name</p>
                <p className="font-semibold bg-white px-1 rounded-sm">Sarah C. Abane</p>
              </div>
              <div>
                <p className="text-gray-500">University</p>
                <p className="font-semibold bg-white px-1 rounded-sm">Bicol University</p>
              </div>
              <div>
                <p className="text-gray-500">Education</p>
                <p className="font-semibold bg-white px-1 rounded-sm">Bachelor of Science in Information Technology</p>
            </div>
            </div>
          </div>

          {/* Spine */}
          <div className="w-[18px] bg-gradient-to-r from-[#d1c9bd] via-[#bfb7ac] to-[#d1c9bd] shadow-inner" />

          {/* Right Page */}
          <div className="relative w-1/2 bg-[#f6f2e9] p-8 font-mono text-[#2f2f2f]">
            <div className="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_1px_1px,#000_1px,transparent_0)] [background-size:18px_18px]" />
            <h3 className="text-xs tracking-[0.3em] uppercase mb-6">INFORMATION</h3>
            <div className="space-y-4 text-[11px] uppercase tracking-widest">
            <div>
                <p className="text-gray-500">Achievements</p>
                <p className="font-semibold bg-white px-1 rounded-sm">Dean’s Lister · 2nd Semester (2024-2025)</p>
                <p className="mt-2 font-semibold bg-white px-1 rounded-sm">Dean’s Lister · 2nd Semester (2023-2024)</p> 
                <p className="mt-2 font-semibold bg-white px-1 rounded-sm">With High Honors · 2022</p> 
                <p className="mt-2 font-semibold bg-white px-1 rounded-sm">With Honors · 2020</p> 
            </div>
            <div>
                <p className="mt-8 text-gray-500">Certification</p>
                <p className="font-semibold bg-white px-1 rounded-sm">Civil Service Professional Level Passer</p>
            </div>
            <div>
                <p className="mt-8 text-gray-500">Experience</p>
                <p className="font-semibold bg-white px-1 rounded-sm">Temporary Administrative Assistant - 2022</p> 
                <p className="mt-2 font-semibold bg-white px-1 rounded-sm">Temporary Administrative Assistant - 2024</p> 
            </div>

            </div>
            {/* MRZ */}
            <div className="absolute bottom-6 left-8 right-8 text-[10px] tracking-widest opacity-70">
              <p>P&lt;PHLABANE&lt;&lt;SARAH&lt;C&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;</p>
              <p>BSIT&lt;STUDENT&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;</p>
            </div>
          </div>
        </div>
      </motion.div>
    </section>
  );
};

const SkillsCardsSection = () => {
    const skills = [
        { 
            heading: "Programming & Web",
            title: ["HTML", "CSS", "Javascript", "React", "PHP/Laravel"],
            icons: [
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#E34F26" d="M19.64 115.45L7.6 0h112.79l-12.04 115.46-44.6 12.35z"/><path fill="#EF652A" d="M64 118.9l36.1-9.98 10.3-115H64z"/><path fill="#EBEBEB" d="M64 52.91H37.91l1.1 12.27H64v-12.27zm0-15.86h25.63l.27-3.08H64V37.05z"/></svg>,
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#1572B6" d="M19.2 115.4L7.5 0h113l-11.7 115.4-44.8 12.6z"/><path fill="#33A9DC" d="M64 118.9l36.1-9.5 10.4-115.2H64z"/><path fill="#fff" d="M64 52.91H37.91l1.1 12.27H64v-12.27zm0-15.86h25.63l.27-3.08H64V37.05z"/></svg>,
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#F7DF1E" d="M1.4 1.4h125v125H1.4z"/><path d="M101.3 101.4l-7.1-40.8h-14l7.1 40.8zm-48.4 0l-7.1-40.8h-14l7.1 40.8z"/></svg>,
                <svg className="w-5 h-5" viewBox="0 0 128 128"><circle fill="#8993be" cx="64" cy="64" r="64"/><path fill="#fff" d="M64 32l14 64-28-10z"/></svg>,
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#00599C" d="M64 1.4l56 32v64l-56 32-56-32V33.4z"/><path fill="#fff" d="M64 10l48 28v56l-48 28-48-28V38z"/></svg>,
                 ],
            rotation: -5
        },
        { 
            heading: "Tools & Tech",
            title: ["Visual Studio Code", "Git/GitHub", "Cisco Packet Tracer", ",
            icons: [
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#0078D7" d="M0 0h128v128H0z"/><path fill="#fff" d="M32 32l64 32-64 32V32z"/></svg>, // VS Code icon placeholder
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#181717" d="M64 0a64 64 0 0 0-20 124c3 .6 4-1.3 4-2.9v-10.3c-16 3.5-19-7-19-7-2.7-6.9-6.6-8.7-6.6-8.7-5.4-3.7.4-3.6.4-3.6 6 0 9.2 6.1 9.2 6.1 5.3 9 13.9 6.4 17.3 4.9.5-3.8 2.1-6.4 3.8-7.9-12.8-1.4-26.2-6.4-26.2-28.5 0-6.3 2.3-11.4 6-15.5-.6-1.5-2.6-7.6.6-15.8 0 0 4.9-1.6 16 6a55.1 55.1 0 0 1 29 0c11-7.6 16-6 16-6 3.2 8.2 1.2 14.3.6 15.8 3.7 4.1 6 9.2 6 15.5 0 22.1-13.4 27-26.2 28.4 2.2 1.9 4.2 5.6 4.2 11.3v16.7c0 1.6 1.1 3.5 4 2.9A64 64 0 0 0 64 0"/></svg>, // GitHub
                <svg className="w-5 h-5" viewBox="0 0 128 128"><path fill="#1BA0E1" d="M64 0l64 37.1v53.8L64 128 0 90.9V37.1z"/><path fill="#fff" d="M64 8L8 41.6v44.8L64 120l56-33.6V41.6z"/></svg>, // Cisco Packet Tracer placeholder
                ],
            rotation: -2
        },
        { 
            heading: "Concepts",
            title: ["Systems Analysis", "Database Design", "Networking (VLANs, DHCP, OSPF)", "DSS"],
            icons: [], // no icons
            rotation: 0
        },
    ];

    return (
        <section id="skills" className="py-32 flex flex-col items-center bg-[#fcfcfc] overflow-hidden">
            <motion.h2 
                initial={{ opacity: 0, y: 50 }}
                whileInView={{ opacity: 1, y: 0 }}
                className="text-6xl md:text-8xl font-serif text-[#8b6b4a] mb-20 text-center px-4"
            >
                Skills & Technologies
            </motion.h2>
            
            <div className="flex flex-wrap justify-center gap-4 md:gap-10 px-4 max-w-7xl">
                {skills.map((card, index) => (
                    <motion.div 
                        key={index}
                        initial={{ opacity: 0, y: 100, rotate: card.rotation }}
                        whileInView={{ opacity: 1, y: 0 }}
                        transition={{ delay: index * 0.1 }}
                        whileHover={{ y: -20, rotate: 0, scale: 1.05, zIndex: 10 }}
                        className="w-48 h-72 md:w-56 md:h-80 bg-[#fdfdfd] border border-gray-200 rounded-2xl shadow-xl relative p-6 flex flex-col items-center justify-center cursor-pointer hover:shadow-2xl transition-shadow duration-300"
                    >
                        <div className="flex-1 flex flex-col items-center justify-center w-full">
                            <h3 style={{ fontFamily: "Inter, sans-serif", fontSize: "15px", fontWeight: "600", marginBottom: "8px", textAlign: "center" }}>
                                {card.heading}
                            </h3>
                            <ul className="text-gray-700 w-full" style={{ fontFamily: "Inter, sans-serif", fontSize: "15px", listStyleType: "disc", paddingLeft: "20px", textAlign: "left" }}>
                                {card.title.map((item, idx) => (
                                    <li key={idx} className="flex items-center gap-2">
                                        {card.icons[idx] && <span className="text-xl">{card.icons[idx]}</span>}
                                        {item}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </motion.div>
                ))}
            </div>
        </section>
    );
};

        const SocialLinksSection = () => (
            <section className="py-16 px-6 bg-[#f4f1ea] border-t-2 border-gray-300">
                <div className="max-w-6xl mx-auto">
                    <h3 className="font-hand text-2xl text-center text-gray-600 mb-10">
                        Find me here
                    </h3>
                    <div className="flex flex-wrap justify-center gap-6">
                        {[
                            { label: 'GitHub', url: 'https://github.com', icon: 'Github' },
                            { label: 'LinkedIn', url: 'https://linkedin.com', icon: 'LinkedIn' },
                            { label: 'Facebook', url: 'https://facebook.com', icon: 'Facebook' },
                            { label: 'Email', url: 'mailto:abanesarah6.gan@gmail.com', icon: 'Mail' }
                        ].map((link) => (
                            <motion.a
                                key={link.label}
                                href={link.url}
                                target={link.label === 'Email' ? '_self' : '_blank'}
                                rel="noopener noreferrer"
                                whileHover={{ scale: 1.1, rotate: 2 }}
                                className="flex items-center justify-center w-14 h-14 bg-white rounded-full border-2 border-gray-300 font-hand font-bold text-[#d63031] shadow-md hover:shadow-lg transition-all text-xs"
                            >
                                {link.icon}
                            </motion.a>
                        ))}
                    </div>
                </div>
            </section>
        );

        const ContactSection = () => {
            const [formData, setFormData] = useState({ name: '', email: '', message: '' });
            const [sent, setSent] = useState(false);

            const handleSubmit = (e) => {
                e.preventDefault();
                if (formData.name && formData.email && formData.message) {
                    const mailtoLink = `mailto:abanesarah6.gan@gmail.com?subject=Message from ${formData.name}&body=${encodeURIComponent(`Name: ${formData.name}\nEmail: ${formData.email}\n\nMessage:\n${formData.message}`)}`;
                    window.location.href = mailtoLink;
                    setSent(true);
                    setTimeout(() => {
                        setFormData({ name: '', email: '', message: '' });
                        setSent(false);
                    }, 2000);
                }
            };

            return (
                <section id="contact" className="py-20 px-6 bg-white flex items-center justify-center">
                    <motion.div
                        initial={{ y: 40, opacity: 0 }}
                        whileInView={{ y: 0, opacity: 1 }}
                        className="w-full max-w-2xl bg-[#fdfaf4] border-2 border-gray-200 rounded-2xl shadow-2xl p-10"
                    >
                        <motion.h2 
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            className="font-hand text-4xl mb-3 text-[#2d3436]"
                        >
                            Get in Touch
                        </motion.h2>
                        <p className="text-gray-600 font-hand text-lg mb-8">
                            Have a project in mind? Let's chat!
                        </p>

                        <form onSubmit={handleSubmit} className="space-y-6">
                            <div>
                                <input
                                    type="text"
                                    placeholder="Your Name"
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    className="w-full bg-transparent border-b-2 border-gray-300 outline-none py-2 text-base placeholder:italic placeholder:text-gray-400 focus:border-[#d63031] transition-colors"
                                    required
                                />
                            </div>

                            <div>
                                <input
                                    type="email"
                                    placeholder="Your Email"
                                    value={formData.email}
                                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                                    className="w-full bg-transparent border-b-2 border-gray-300 outline-none py-2 text-base placeholder:italic placeholder:text-gray-400 focus:border-[#d63031] transition-colors"
                                    required
                                />
                            </div>

                            <div>
                                <textarea
                                    rows="3"
                                    placeholder="Your Message..."
                                    value={formData.message}
                                    onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                                    className="w-full bg-transparent border-b-2 border-gray-300 outline-none py-2 text-base resize-none placeholder:italic placeholder:text-gray-400 focus:border-[#d63031] transition-colors"
                                    required
                                ></textarea>
                            </div>

                            <div className="pt-4 flex justify-between items-center">
                                <p className="font-hand text-xs text-gray-400">Response within 48 hours</p>
                                <motion.button
                                    type="submit"
                                    whileHover={{ scale: 1.05 }}
                                    whileTap={{ scale: 0.95 }}
                                    className="bg-[#d63031] text-white px-8 py-2 font-serif text-sm shadow-lg rounded-full hover:shadow-xl transition-all"
                                >
                                    {sent ? 'Sent!' : 'Send'}
                                </motion.button>
                            </div>
                        </form>
                    </motion.div>
                </section>
            );
        };

        const App = () => (
            <div className="antialiased scroll-smooth">
                <Navbar />
                <ScatteredHero />
                <AboutSection />
                <ArtchivesSection />
                <SkillsCardsSection />
                <ContactSection />
                <SocialLinksSection />
            </div>
        );

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);
    </script>
    @endverbatim
</body>
</html>
