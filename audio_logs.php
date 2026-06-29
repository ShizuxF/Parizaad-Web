<?php
require_once "config.php";
// require_login();

 $_SESSION["user_email"] = $_SESSION["user_email"] ?? "admin@scriptify.dev";
 $_SESSION["user_id"] = $_SESSION["user_id"] ?? 77;

 $email = $_SESSION["user_email"];
 $display_id = 10000 + (int)$_SESSION["user_id"];

 $audio_link = app_url("aud-earn.php?q=" . $display_id);
?>
<!doctype html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1, maximum-scale=1, user-scalable=no" />
  <title>Audio Sniff | SPYKit Terminal</title>
  
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            mono: ['JetBrains Mono', 'monospace'],
          },
          colors: {
            cyber: { 
                bg: '#020406', 
                panel: '#0A0E12', 
                border: '#1A2530', 
                primary: '#39FF14', 
                accent: '#00FFFF', 
                dim: 'rgba(57, 255, 20, 0.05)' 
            }
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #020406;
      background-image: 
        radial-gradient(circle at 50% 0%, rgba(57, 255, 20, 0.1) 0%, transparent 60%),
        linear-gradient(rgba(57, 255, 20, 0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(57, 255, 20, 0.04) 1px, transparent 1px);
      background-size: 100% 100%, 30px 30px, 30px 30px;
    }

    .scanlines {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,0) 50%, rgba(0,0,0,0.15) 50%, rgba(0,0,0,0.15));
      background-size: 100% 4px; pointer-events: none; z-index: 50; opacity: 0.15;
    }

    .cyber-card {
      background: linear-gradient(180deg, rgba(10, 14, 18, 0.95) 0%, rgba(2, 4, 6, 0.98) 100%);
      border: 1px solid rgba(57, 255, 20, 0.25);
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.6), inset 0 0 0 1px rgba(57, 255, 20, 0.08);
      transition: all 0.3s ease;
    }

    .cyber-card:hover {
      border-color: #39FF14;
      box-shadow: 0 0 35px rgba(57, 255, 20, 0.2), inset 0 0 0 1px rgba(57, 255, 20, 0.2);
    }

    .glitch-text { position: relative; display: inline-block; }
    .glitch-text::before, .glitch-text::after { content: attr(data-text); position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
    .glitch-text::before { left: 2px; text-shadow: -1px 0 #ff00c8; clip: rect(44px, 450px, 56px, 0); animation: glitch-1 5s infinite linear alternate-reverse; }
    .glitch-text::after { left: -2px; text-shadow: -1px 0 #00fff9; clip: rect(44px, 450px, 56px, 0); animation: glitch-2 5s infinite linear alternate-reverse; }
    @keyframes glitch-1 { 0% { clip: rect(31px, 9999px, 94px, 0) } 5% { clip: rect(70px, 9999px, 71px, 0) } 10% { clip: rect(29px, 9999px, 24px, 0) } 15% { clip: rect(41px, 9999px, 1px, 0) } 20% { clip: rect(19px, 9999px, 31px, 0) } 25% { clip: rect(7px, 9999px, 61px, 0) } 30% { clip: rect(81px, 9999px, 49px, 0) } 35% { clip: rect(95px, 9999px, 67px, 0) } 40% { clip: rect(37px, 9999px, 5px, 0) } 45% { clip: rect(14px, 9999px, 51px, 0) } 50% { clip: rect(49px, 9999px, 89px, 0) } 55% { clip: rect(74px, 9999px, 34px, 0) } 60% { clip: rect(28px, 9999px, 42px, 0) } 65% { clip: rect(93px, 9999px, 54px, 0) } 70% { clip: rect(4px, 9999px, 75px, 0) } 75% { clip: rect(62px, 9999px, 15px, 0) } 80% { clip: rect(55px, 9999px, 83px, 0) } 85% { clip: rect(12px, 9999px, 96px, 0) } 90% { clip: rect(36px, 9999px, 22px, 0) } 95% { clip: rect(84px, 9999px, 8px, 0) } 100% { clip: rect(46px, 9999px, 58px, 0) } }
    @keyframes glitch-2 { 0% { clip: rect(65px, 9999px, 100px, 0) } 5% { clip: rect(52px, 9999px, 74px, 0) } 10% { clip: rect(79px, 9999px, 17px, 0) } 15% { clip: rect(19px, 9999px, 93px, 0) } 20% { clip: rect(62px, 9999px, 29px, 0) } 25% { clip: rect(1px, 9999px, 69px, 0) } 30% { clip: rect(38px, 9999px, 92px, 0) } 35% { clip: rect(84px, 9999px, 9px, 0) } 40% { clip: rect(25px, 9999px, 43px, 0) } 45% { clip: rect(90px, 9999px, 57px, 0) } 50% { clip: rect(16px, 9999px, 86px, 0) } 55% { clip: rect(96px, 9999px, 32px, 0) } 60% { clip: rect(53px, 9999px, 78px, 0) } 65% { clip: rect(7px, 9999px, 60px, 0) } 70% { clip: rect(47px, 9999px, 14px, 0) } 75% { clip: rect(34px, 9999px, 81px, 0) } 80% { clip: rect(88px, 9999px, 3px, 0) } 85% { clip: rect(21px, 9999px, 48px, 0) } 90% { clip: rect(71px, 9999px, 95px, 0) } 95% { clip: rect(40px, 9999px, 22px, 0) } 100% { clip: rect(58px, 9999px, 11px, 0) } }

    .live-dot { animation: livePulse 2s infinite; }
    @keyframes livePulse {
      0% { box-shadow: 0 0 0 0 rgba(57, 255, 20, 0.7); }
      70% { box-shadow: 0 0 0 10px rgba(57, 255, 20, 0); }
      100% { box-shadow: 0 0 0 0 rgba(57, 255, 20, 0); }
    }
    
    .animate-new-entry {
      animation: newEntry 0.5s ease-out;
    }
    @keyframes newEntry {
      0% { opacity: 0; transform: scale(0.8) translateY(20px); }
      100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    
    /* Audio Wave Animation */
    .audio-wave { display: flex; align-items: center; justify-content: center; gap: 3px; height: 30px; }
    .audio-wave span { display: block; width: 3px; background: rgba(57, 255, 20, 0.3); border-radius: 2px; animation: wave 1.2s ease-in-out infinite; }
    .group:hover .audio-wave span { background: rgba(57, 255, 20, 0.8); }
    .audio-wave span:nth-child(1) { height: 10px; animation-delay: 0s; }
    .audio-wave span:nth-child(2) { height: 20px; animation-delay: 0.2s; }
    .audio-wave span:nth-child(3) { height: 15px; animation-delay: 0.4s; }
    .audio-wave span:nth-child(4) { height: 25px; animation-delay: 0.1s; }
    .audio-wave span:nth-child(5) { height: 10px; animation-delay: 0.3s; }
    @keyframes wave {
        0%, 100% { transform: scaleY(1); }
        50% { transform: scaleY(0.4); }
    }

    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="text-slate-300 antialiased min-h-screen selection:bg-cyber-primary selection:text-black font-sans">

  <div class="scanlines"></div>

  <!-- Real-Time Toast Notification -->
  <div id="toast" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 bg-cyber-primary text-black px-4 py-2 rounded font-mono text-xs font-bold shadow-[0_0_20px_rgba(57,255,20,0.5)] transform translate-y-20 opacity-0 transition-all duration-300 z-[999] flex items-center gap-2">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
    NEW AUDIO INTERCEPTED!
  </div>

  <nav class="sticky top-0 z-40 bg-black/70 backdrop-blur-md border-b border-cyber-primary/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex justify-between h-14 items-center">
        <div class="flex items-center gap-4">
          <a href="index.php" class="text-slate-500 hover:text-cyber-primary flex items-center gap-1 font-mono text-xs uppercase transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Return
          </a>
          <div class="h-4 w-px bg-white/10"></div>
          <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-cyber-primary live-dot"></div>
            <span class="font-mono font-bold text-white text-lg tracking-tight glitch-text" data-text="SPYKit.AUD">SPYKit<span class="text-cyber-primary drop-shadow-[0_0_10px_rgba(57,255,20,0.6)]">.AUD</span></span>
          </div>
        </div>
        
        <div class="flex items-center gap-2 sm:gap-4">
          <span class="text-[9px] sm:text-[10px] font-mono text-cyber-primary bg-cyber-primary/10 px-2 py-1 rounded border border-cyber-primary/30 flex items-center gap-1.5">
             <span class="w-1.5 h-1.5 rounded-full bg-cyber-primary animate-pulse"></span> LIVE SYNC
          </span>
          <div class="hidden sm:flex items-center gap-3 border-r border-white/10 pr-4">
            <span class="text-xs font-mono text-slate-400 uppercase"><?= htmlspecialchars($email) ?></span>
          </div>
          <a href="logout.php" class="text-slate-500 hover:text-red-400 transition-colors p-1" title="Disconnect">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <main class="relative z-10 max-w-7xl mx-auto px-4 py-6 sm:py-10">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
      <div>
        <h1 class="text-2xl sm:text-3xl font-black text-white font-mono uppercase tracking-tighter flex items-center gap-3">
          <div class="p-2 bg-cyber-primary/10 border border-cyber-primary/30 rounded-lg shadow-[0_0_15px_rgba(57,255,20,0.1)]">
             <svg class="w-6 h-6 text-cyber-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
          </div>
          Audio_Payload
        </h1>
        <p class="text-xs text-slate-500 mt-2 font-mono uppercase tracking-widest">Real-time interception active. Auto-syncing microphone streams.</p>
      </div>
      
      <div class="w-full md:w-auto grid grid-cols-2 gap-3 sm:gap-4">
        <div class="cyber-card rounded-lg px-4 py-3 flex flex-col justify-center">
          <span class="text-[9px] sm:text-[10px] text-slate-400 font-mono uppercase tracking-wider mb-1">Audio Logs</span>
          <div class="flex items-end gap-1">
            <span id="statAudio" class="text-xl sm:text-2xl font-black text-white font-mono leading-none drop-shadow-[0_0_5px_rgba(255,255,255,0.3)]">00</span>
            <span class="text-[9px] sm:text-[10px] text-cyber-primary font-mono mb-0.5">FILES</span>
          </div>
        </div>
        <div class="cyber-card rounded-lg px-4 py-3 flex flex-col justify-center">
          <span class="text-[9px] sm:text-[10px] text-slate-400 font-mono uppercase tracking-wider mb-1">Storage Used</span>
          <div class="flex items-end gap-1">
            <span id="statStorage" class="text-xl sm:text-2xl font-black text-cyber-primary font-mono leading-none drop-shadow-[0_0_8px_rgba(57,255,20,0.5)]">0</span>
            <span class="text-[9px] sm:text-[10px] text-cyber-primary font-mono mb-0.5">MB</span>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-10">
      <!-- Audio Vector Link -->
      <div class="cyber-card rounded-xl p-4 sm:p-5 relative overflow-hidden md:col-span-2 lg:col-span-1">
        <div class="absolute top-0 right-0 w-20 h-20 bg-cyber-accent/20 blur-[50px] pointer-events-none"></div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-2 h-2 rounded-full bg-cyber-accent animate-pulse shadow-[0_0_5px_#00FFFF]"></div>
          <span class="text-[10px] font-mono text-white font-bold uppercase tracking-widest">Mic Capture Vector</span>
        </div>
        <div class="flex items-center bg-black/50 border border-white/10 rounded-lg overflow-hidden focus-within:border-cyber-accent focus-within:shadow-[0_0_20px_rgba(0,255,255,0.3)] transition-all">
          <span class="pl-3 text-cyber-accent text-xs font-mono font-bold">$</span>
          <input type="text" id="audioLink" readonly value="<?= htmlspecialchars($audio_link) ?>" class="w-full bg-transparent text-slate-300 font-mono text-[10px] sm:text-xs py-3 px-2 outline-none truncate" />
          <button onclick="copyLinkData('audioLink', this, 'bg-cyber-accent')" class="shrink-0 bg-cyber-accent text-black px-4 py-3 text-[10px] sm:text-xs font-bold font-mono uppercase hover:bg-white transition-colors border-l border-white/10 shadow-[0_0_10px_rgba(0,255,255,0.4)]">
            EXEC
          </button>
        </div>
      </div>
    </div>

    <div class="mb-4 flex items-center gap-3">
      <h2 class="text-[10px] sm:text-xs font-mono text-black bg-cyber-primary inline-block px-3 py-1.5 rounded-sm uppercase tracking-widest font-black shrink-0 shadow-[0_0_15px_rgba(57,255,20,0.4)]">Intercepted Audio</h2>
      <div class="h-px bg-cyber-primary/30 flex-grow"></div>
    </div>

    <!-- Audio Grid (AJAX Target) -->
    <div id="audioGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
      <div id="emptyState" class="col-span-full cyber-card rounded-xl border-dashed p-10 flex flex-col items-center justify-center text-center opacity-60">
        <div class="p-3 border border-cyber-primary/30 rounded-full mb-4 animate-pulse">
          <svg class="w-8 h-8 text-cyber-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
        </div>
        <h4 class="text-sm font-mono font-bold text-slate-400 mb-1 uppercase">Awaiting Audio</h4>
        <p class="text-xs text-slate-600 font-mono max-w-sm">No voice logs found. Deploy payload to begin capture.</p>
      </div>
    </div>
  </main>

  <!-- Audio Modal -->
  <div id="audioModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 backdrop-blur-md p-4">
    <div class="absolute inset-0" onclick="closeAudioModal()"></div>
    
    <div class="relative z-10 w-full max-w-lg cyber-card flex flex-col border-cyber-primary/60 shadow-[0_0_50px_rgba(57,255,20,0.2)]">
      <div class="flex justify-between items-center p-3 bg-cyber-primary text-black font-mono shrink-0">
        <div class="flex items-center gap-2 text-[11px] sm:text-xs font-bold uppercase tracking-widest">
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
          <span id="audModalTitle" class="truncate">audio_player.exe</span>
        </div>
        <button onclick="closeAudioModal()" class="text-black hover:text-white transition-colors font-bold text-lg leading-none px-2 py-1 shrink-0">[X]</button>
      </div>
      
      <div class="p-6 sm:p-8 bg-black/60 flex-grow flex flex-col justify-center items-center gap-6 relative">
        <!-- Corner Decorations -->
        <div class="absolute top-2 left-2 w-4 h-4 border-t-2 border-l-2 border-cyber-primary/70 pointer-events-none"></div>
        <div class="absolute top-2 right-2 w-4 h-4 border-t-2 border-r-2 border-cyber-primary/70 pointer-events-none"></div>
        <div class="absolute bottom-2 left-2 w-4 h-4 border-b-2 border-l-2 border-cyber-primary/70 pointer-events-none"></div>
        <div class="absolute bottom-2 right-2 w-4 h-4 border-b-2 border-r-2 border-cyber-primary/70 pointer-events-none"></div>

        <div class="relative w-24 h-24 flex items-center justify-center border border-cyber-primary/30 rounded-full bg-cyber-primary/5 shadow-[0_0_30px_rgba(57,255,20,0.1)]">
          <svg class="w-10 h-10 text-cyber-primary animate-pulse drop-shadow-[0_0_10px_rgba(57,255,20,0.5)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
        </div>
        
        <audio id="modalAudioPlayer" src="" controls class="w-full outline-none shadow-[0_0_15px_rgba(57,255,20,0.1)] rounded"></audio>
      </div>
      
      <div class="p-3 border-t border-white/5 bg-black/40 flex justify-end">
        <a id="audDownloadBtn" href="" download class="bg-cyber-primary text-black px-4 py-2 text-[10px] sm:text-xs font-mono font-bold uppercase transition-colors flex items-center gap-2 hover:bg-white shadow-[0_0_15px_rgba(57,255,20,0.3)]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
          SAVE_AUDIO
        </a>
      </div>
    </div>
  </div>

  <script>
    let existingAudPaths = new Set();
    const audioGrid = document.getElementById('audioGrid');
    const emptyState = document.getElementById('emptyState');
    const toast = document.getElementById('toast');

    // Copy Logic
    function copyLinkData(inputId, btnElement, activeClass) {
      const linkInput = document.getElementById(inputId);
      linkInput.select();
      linkInput.setSelectionRange(0, 99999);
      
      navigator.clipboard.writeText(linkInput.value).then(() => {
        btnElement.classList.add('bg-white', 'text-black');
        btnElement.classList.remove(activeClass);
        btnElement.innerHTML = `COPIED!`;
        
        setTimeout(() => {
          btnElement.classList.remove('bg-white', 'text-black');
          btnElement.classList.add(activeClass);
          btnElement.innerHTML = `EXEC`;
        }, 1500);
      });
    }

    // Audio Modal Logic
    const audModal = document.getElementById('audioModal');
    const audPlayer = document.getElementById('modalAudioPlayer');
    const audTitle = document.getElementById('audModalTitle');
    const audDownloadBtn = document.getElementById('audDownloadBtn');

    function openAudioModal(audioPath, audioName) {
      audPlayer.src = audioPath + "?t=" + new Date().getTime();
      audTitle.textContent = audioName;
      audDownloadBtn.href = audioPath;
      audDownloadBtn.setAttribute('download', audioName);
      
      audModal.classList.remove('hidden');
      audModal.classList.add('flex');
      
      setTimeout(() => { audPlayer.play().catch(e => console.log("Auto-play blocked")); }, 100);
    }

    function closeAudioModal() {
      audPlayer.pause(); 
      audPlayer.src = ''; 
      audModal.classList.add('hidden');
      audModal.classList.remove('flex');
    }

    document.addEventListener('keydown', function(event) {
      if (event.key === "Escape" && !audModal.classList.contains('hidden')) closeAudioModal();
    });

    // Show Toast
    function showToast() {
      toast.classList.remove('translate-y-20', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');
      setTimeout(() => {
        toast.classList.add('translate-y-20', 'opacity-0');
        toast.classList.remove('translate-y-0', 'opacity-100');
      }, 3000);
    }

    // ==========================================
    // REAL-TIME AUTO-FETCH LOGIC (NO PAGE RELOAD)
    // ==========================================
    function fetchLatestAudData() {
      fetch('fetch_aud_data.php')
        .then(response => response.json())
        .then(data => {
          document.getElementById('statAudio').innerText = String(data.count).padStart(2, '0');
          document.getElementById('statStorage').innerText = data.size_mb;

          let hasNewData = false;

          data.audio.forEach(aud => {
            if (!existingAudPaths.has(aud.path)) {
              hasNewData = true;
              existingAudPaths.add(aud.path);
              
              if (emptyState) emptyState.style.display = 'none';

              const div = document.createElement('div');
              div.className = 'cyber-card rounded-xl overflow-hidden group cursor-pointer flex flex-col transform hover:-translate-y-1 animate-new-entry';
              div.onclick = () => openAudioModal(aud.path, aud.name);
              
              div.innerHTML = `
                <div class="w-full aspect-square overflow-hidden bg-black relative flex items-center justify-center border-b border-white/5">
                  <div class="audio-wave">
                     <span></span><span></span><span></span><span></span><span></span>
                  </div>
                  <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/40">
                    <div class="border border-cyber-primary bg-black/80 p-2 text-cyber-primary flex items-center justify-center shadow-[0_0_15px_rgba(57,255,20,0.4)]">
                      <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                  </div>
                </div>
                <div class="p-2 sm:p-3 bg-black/40 mt-auto">
                  <p class="text-[9px] sm:text-[10px] text-cyber-primary truncate font-mono mb-1"> > ${aud.name} </p>
                  <div class="flex justify-between items-center text-[8px] sm:text-[9px] font-mono text-slate-500">
                    <span>${aud.size}</span>
                    <span>${new Date(aud.time).toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit'})}</span>
                  </div>
                </div>
              `;
              
              audioGrid.prepend(div);
            }
          });

          if (hasNewData) showToast();
        })
        .catch(error => console.error('Sync Error:', error));
    }

    // Fetch initially on page load
    fetchLatestAudData();
    // Set interval for auto-sync every 4 seconds
    setInterval(fetchLatestAudData, 4000);
  </script>
</body>
</html>